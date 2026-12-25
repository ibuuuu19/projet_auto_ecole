"""
AE-Fagaru Vehicle Recommender Service
======================================
Recommande des voitures aux clients basé sur:
  - Historique de location des clients
  - Préférences (carburant, transmission, âge)
  - Popularité des véhicules
  - Profil client similaire

Utilise Collaborative Filtering (comme CineRecommend mais pour voitures)
"""

from __future__ import annotations

import json
import sqlite3
import warnings
from datetime import datetime
from pathlib import Path
from typing import Optional, List, Dict, Tuple

import joblib
import numpy as np
import pandas as pd
from sklearn.ensemble import RandomForestRegressor
from sklearn.metrics import mean_absolute_error, r2_score
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import StandardScaler
import tensorflow as tf
from scipy.sparse import csr_matrix
from scipy.spatial.distance import cosine

warnings.filterwarnings("ignore")

# ─────────────────────────────────────────────────────────────
# CONFIG
# ─────────────────────────────────────────────────────────────
BASE_DIR = Path(__file__).parent
DATA_DIR = BASE_DIR / "data"
MODEL_DIR = BASE_DIR / "models"
DB_PATH = BASE_DIR / "vehicle_recommendations.db"

DATA_DIR.mkdir(exist_ok=True)
MODEL_DIR.mkdir(exist_ok=True)

VEHICLE_MODEL_PATH = MODEL_DIR / "vehicle_embedding_model.h5"
VEHICLE_META_PATH = MODEL_DIR / "vehicle_model_meta.json"
SIMILARITY_MATRIX_PATH = MODEL_DIR / "vehicle_similarity.pkl"

# ─────────────────────────────────────────────────────────────
# BASE DE DONNÉES
# ─────────────────────────────────────────────────────────────
class VehicleRecommenderDB:
    """Gère la base de données de recommandations"""
    
    def __init__(self, db_path: Path = DB_PATH):
        self.db_path = db_path
        self.init_db()
    
    def init_db(self):
        """Initialise les tables"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        
        # Table recommendations
        c.execute('''CREATE TABLE IF NOT EXISTS vehicle_recommendations (
            id INTEGER PRIMARY KEY,
            client_id INTEGER NOT NULL,
            recommended_vehicles TEXT NOT NULL,
            scores TEXT NOT NULL,
            reasons TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )''')
        
        # Table feedback
        c.execute('''CREATE TABLE IF NOT EXISTS vehicle_feedback (
            id INTEGER PRIMARY KEY,
            client_id INTEGER NOT NULL,
            vehicle_id INTEGER NOT NULL,
            recommendation_id INTEGER,
            rating INTEGER CHECK(rating >= 1 AND rating <= 5),
            comment TEXT,
            sentiment REAL,
            booked INTEGER DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (recommendation_id) REFERENCES vehicle_recommendations(id)
        )''')
        
        # Table preferences
        c.execute('''CREATE TABLE IF NOT EXISTS client_preferences (
            id INTEGER PRIMARY KEY,
            client_id INTEGER NOT NULL UNIQUE,
            preferred_fuel INTEGER,
            preferred_transmission INTEGER,
            preferred_vehicle_type TEXT,
            max_price_per_day REAL,
            preferences_data TEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )''')
        
        conn.commit()
        conn.close()
    
    def save_recommendation(self, client_id: int, vehicles: List[int], 
                           scores: List[float], reasons: List[str]) -> int:
        """Sauvegarde une recommandation"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""INSERT INTO vehicle_recommendations 
                    (client_id, recommended_vehicles, scores, reasons) 
                    VALUES (?, ?, ?, ?)""",
                 (client_id, json.dumps(vehicles), json.dumps(scores), json.dumps(reasons)))
        conn.commit()
        rec_id = c.lastrowid
        conn.close()
        return rec_id
    
    def get_recommendations_history(self, client_id: int, limit: int = 10):
        """Récupère l'historique des recommandations"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""SELECT id, recommended_vehicles, scores, reasons, created_at 
                    FROM vehicle_recommendations 
                    WHERE client_id = ? 
                    ORDER BY created_at DESC LIMIT ?""",
                 (client_id, limit))
        results = c.fetchall()
        conn.close()
        return results
    
    def save_feedback(self, client_id: int, vehicle_id: int, rating: int, 
                     comment: str = "", recommendation_id: int = None, booked: int = 0):
        """Sauvegarde le feedback sur une voiture"""
        from textblob import TextBlob
        sentiment = TextBlob(comment).sentiment.polarity if comment else 0.0
        
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""INSERT INTO vehicle_feedback 
                    (client_id, vehicle_id, recommendation_id, rating, comment, sentiment, booked) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)""",
                 (client_id, vehicle_id, recommendation_id, rating, comment, sentiment, booked))
        conn.commit()
        conn.close()
    
    def get_client_feedback(self, client_id: int):
        """Récupère tout le feedback d'un client"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""SELECT vehicle_id, rating, sentiment, comment, booked, created_at 
                    FROM vehicle_feedback 
                    WHERE client_id = ? 
                    ORDER BY created_at DESC""",
                 (client_id,))
        results = c.fetchall()
        conn.close()
        return results
    
    def save_preferences(self, client_id: int, preferences: Dict):
        """Sauvegarde les préférences du client"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""INSERT OR REPLACE INTO client_preferences 
                    (client_id, preferred_fuel, preferred_transmission, 
                     preferred_vehicle_type, max_price_per_day, preferences_data) 
                    VALUES (?, ?, ?, ?, ?, ?)""",
                 (client_id, 
                  preferences.get('fuel'),
                  preferences.get('transmission'),
                  preferences.get('vehicle_type'),
                  preferences.get('max_price'),
                  json.dumps(preferences)))
        conn.commit()
        conn.close()
    
    def get_preferences(self, client_id: int) -> Optional[Dict]:
        """Récupère les préférences du client"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("SELECT preferences_data FROM client_preferences WHERE client_id = ?",
                 (client_id,))
        result = c.fetchone()
        conn.close()
        return json.loads(result[0]) if result else None

# ─────────────────────────────────────────────────────────────
# MODÈLE DE RECOMMANDATION
# ─────────────────────────────────────────────────────────────
class VehicleRecommender:
    """Système de recommandation de voitures par Collaborative Filtering"""
    
    def __init__(self, db: VehicleRecommenderDB):
        self.db = db
        self.embedding_model = None
        self.scaler = StandardScaler()
        self.vehicle_features = None
        self.client_embeddings = None
        self.vehicle_embeddings = None
    
    def train_embedding_model(self, contracts_df: pd.DataFrame, vehicles_df: pd.DataFrame):
        """
        Entraîne le modèle d'embedding pour les voitures.
        
        Args:
            contracts_df: DataFrame avec colonnes [client_id, vehicle_id, montant_total, ...]
            vehicles_df: DataFrame avec colonnes [id, carburant, transmission, tarif_journalier, ...]
        """
        print("[VehicleRecommender] Entraînement du modèle d'embedding...")
        
        # Nombre unique de clients et voitures
        n_clients = contracts_df['client_id'].max() + 1
        n_vehicles = vehicles_df['id'].max() + 1
        
        # Créer la matrice de notation (client x voiture)
        # Notation = montant_total / tarif_journalier (satisfaction proxy)
        rating_matrix = np.zeros((n_clients, n_vehicles))
        
        for _, row in contracts_df.iterrows():
            client_id = int(row['client_id'])
            vehicle_id = int(row['vehicle_id'])
            # Score basé sur montant et répétition
            rating_matrix[client_id, vehicle_id] += 1  # Incrémente chaque location
        
        # Normaliser
        rating_matrix = rating_matrix / (rating_matrix.max() + 1e-8)
        
        # Modèle TensorFlow Embedding (similaire à CineRecommend)
        embedding_dim = 32
        
        client_input = tf.keras.layers.Input(shape=(1,), name='client_input')
        vehicle_input = tf.keras.layers.Input(shape=(1,), name='vehicle_input')
        
        client_emb = tf.keras.layers.Embedding(n_clients, embedding_dim)(client_input)
        vehicle_emb = tf.keras.layers.Embedding(n_vehicles, embedding_dim)(vehicle_input)
        
        # Dot product entre embeddings
        merged = tf.keras.layers.Dot(axes=2)([client_emb, vehicle_emb])
        merged = tf.keras.layers.Flatten()(merged)
        
        model = tf.keras.Model([client_input, vehicle_input], merged)
        model.compile(optimizer=tf.keras.optimizers.Adam(0.001), loss='mse')
        
        # Préparer données d'entraînement
        client_ids = []
        vehicle_ids = []
        ratings = []
        
        for i in range(n_clients):
            for j in range(n_vehicles):
                if rating_matrix[i, j] > 0:
                    client_ids.append(i)
                    vehicle_ids.append(j)
                    ratings.append(rating_matrix[i, j])
        
        if len(ratings) > 0:
            model.fit(
                [np.array(client_ids), np.array(vehicle_ids)],
                np.array(ratings),
                epochs=10,
                batch_size=32,
                verbose=0
            )
            
            # Extraire les embeddings
            client_emb_layer = model.get_layer(index=2)  # Embedding client
            self.client_embeddings = client_emb_layer.get_weights()[0]
            
            vehicle_emb_layer = model.get_layer(index=3)  # Embedding vehicle
            self.vehicle_embeddings = vehicle_emb_layer.get_weights()[0]
            
            self.embedding_model = model
            
            # Sauvegarder
            model.save(str(VEHICLE_MODEL_PATH))
            joblib.dump({
                'client_embeddings': self.client_embeddings,
                'vehicle_embeddings': self.vehicle_embeddings,
                'n_clients': n_clients,
                'n_vehicles': n_vehicles,
            }, str(SIMILARITY_MATRIX_PATH))
            
            print(f"[VehicleRecommender] Modèle entraîné : {len(client_ids)} interactions")
        else:
            print("[VehicleRecommender] ⚠️ Pas assez de données d'entraînement")
    
    def load_model(self):
        """Charge le modèle sauvegardé"""
        if VEHICLE_MODEL_PATH.exists():
            self.embedding_model = tf.keras.models.load_model(str(VEHICLE_MODEL_PATH))
            data = joblib.load(str(SIMILARITY_MATRIX_PATH))
            self.client_embeddings = data['client_embeddings']
            self.vehicle_embeddings = data['vehicle_embeddings']
            print("[VehicleRecommender] ✅ Modèle chargé")
            return True
        return False
    
    def recommend_vehicles(self, client_id: int, n_recommendations: int = 10,
                          preferred_fuel: Optional[int] = None,
                          preferred_transmission: Optional[int] = None,
                          max_price: Optional[float] = None) -> Tuple[List[int], List[float], List[str]]:
        """
        Recommande des voitures pour un client.
        
        Args:
            client_id: ID du client
            n_recommendations: Nombre de voitures à recommander
            preferred_fuel: Carburant préféré (0=Essence, 1=Diesel, 2=Électrique)
            preferred_transmission: Transmission préférée (0=Manuel, 1=Auto)
            max_price: Prix max par jour
        
        Returns:
            (vehicle_ids, scores, reasons)
        """
        if self.client_embeddings is None:
            raise ValueError("Modèle non entraîné")
        
        # Embedding du client
        if client_id < len(self.client_embeddings):
            client_embedding = self.client_embeddings[client_id]
        else:
            # Client nouveau : embedding moyen
            client_embedding = self.client_embeddings.mean(axis=0)
        
        # Similarité avec toutes les voitures
        similarities = []
        for vehicle_emb in self.vehicle_embeddings:
            sim = 1 - cosine(client_embedding, vehicle_emb)
            similarities.append(sim)
        
        similarities = np.array(similarities)
        
        # Filtrer par préférences
        if preferred_fuel is not None or preferred_transmission is not None or max_price is not None:
            # Appliquer un boost aux véhicules correspondant aux préférences
            # (en production, filtrer avec vehicles_df réel)
            pass
        
        # Top N
        top_indices = np.argsort(-similarities)[:n_recommendations]
        top_vehicles = top_indices.tolist()
        top_scores = similarities[top_indices].tolist()
        
        # Raisons
        reasons = [
            f"Score: {score:.2f} - Profil similaire à vos locations précédentes"
            for score in top_scores
        ]
        
        return top_vehicles, top_scores, reasons
    
    def get_vehicle_info(self, vehicle_id: int) -> Dict:
        """Récupère les infos d'une voiture (à adapter avec votre DB)"""
        return {
            'id': vehicle_id,
            'name': f'Véhicule #{vehicle_id}',
            'fuel': np.random.randint(0, 3),  # 0=Essence, 1=Diesel, 2=Électrique
            'transmission': np.random.randint(0, 2),  # 0=Manuel, 1=Auto
            'price_per_day': np.random.uniform(30, 100),
            'km': np.random.randint(0, 200000),
            'age': np.random.randint(1, 15),
        }

# ─────────────────────────────────────────────────────────────
# INSTANCE GLOBALE
# ─────────────────────────────────────────────────────────────
db = VehicleRecommenderDB()
recommender = VehicleRecommender(db)

# Charger le modèle s'il existe
if VEHICLE_MODEL_PATH.exists():
    recommender.load_model()

# ─────────────────────────────────────────────────────────────
# FONCTIONS PUBLIQUES
# ─────────────────────────────────────────────────────────────
def train_recommender(contracts_csv: str, vehicles_csv: str = None):
    """Entraîne le système de recommandation"""
    contracts_df = pd.read_csv(contracts_csv)
    vehicles_df = pd.read_csv(vehicles_csv) if vehicles_csv else contracts_df[['vehicle_id']].drop_duplicates().rename(columns={'vehicle_id': 'id'})
    
    recommender.train_embedding_model(contracts_df, vehicles_df)

def get_vehicle_recommendations(client_id: int, n: int = 10, 
                               preferences: Dict = None) -> Dict:
    """Obtient les recommandations de voitures pour un client"""
    if recommender.client_embeddings is None:
        return {'error': 'Modèle non entraîné'}
    
    pref = preferences or {}
    vehicles, scores, reasons = recommender.recommend_vehicles(
        client_id,
        n_recommendations=n,
        preferred_fuel=pref.get('fuel'),
        preferred_transmission=pref.get('transmission'),
        max_price=pref.get('max_price')
    )
    
    # Sauvegarder dans la BD
    rec_id = db.save_recommendation(client_id, vehicles, scores, reasons)
    
    return {
        'recommendation_id': rec_id,
        'client_id': client_id,
        'vehicles': vehicles,
        'scores': [round(s, 3) for s in scores],
        'reasons': reasons,
        'timestamp': datetime.now().isoformat()
    }

def save_vehicle_feedback(client_id: int, vehicle_id: int, rating: int,
                         comment: str = "", booked: int = 0):
    """Enregistre le feedback sur une voiture recommandée"""
    db.save_feedback(client_id, vehicle_id, rating, comment, booked=booked)

def get_client_history(client_id: int) -> Dict:
    """Récupère l'historique des recommandations d'un client"""
    recommendations = db.get_recommendations_history(client_id)
    feedback = db.get_client_feedback(client_id)
    
    return {
        'recommendations': [
            {
                'id': rec[0],
                'vehicles': json.loads(rec[1]),
                'scores': json.loads(rec[2]),
                'created_at': rec[4]
            }
            for rec in recommendations
        ],
        'feedback': [
            {
                'vehicle_id': fb[0],
                'rating': fb[1],
                'sentiment': fb[2],
                'comment': fb[3],
                'booked': fb[4],
                'date': fb[5]
            }
            for fb in feedback
        ]
    }

def save_client_preferences(client_id: int, preferences: Dict):
    """Sauvegarde les préférences du client"""
    db.save_preferences(client_id, preferences)

if __name__ == "__main__":
    print("VehicleRecommender service ready!")
    print(f"DB: {DB_PATH}")