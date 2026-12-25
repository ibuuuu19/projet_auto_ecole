"""
AE-Fagaru ML Service — FastAPI Complet
========================================
Endpoints ML (Prédictions) + Recommandations de Voitures

Features:
  ✅ Prédictions montant contrat (RandomForest + XGBoost)
  ✅ Classification renouvellement client
  ✅ Recommandations de voitures (TensorFlow Embedding)
  ✅ Feedback & Historique
  ✅ Préférences clients
  ✅ BD SQLite persistente
  ✅ Analyse sentiment TextBlob

Usage:
  pip install fastapi uvicorn scikit-learn xgboost pandas joblib tensorflow textblob streamlit plotly
  uvicorn main:app --host 0.0.0.0 --port 8001 --reload
"""

from __future__ import annotations

import json
import os
import warnings
from datetime import datetime
from pathlib import Path
from typing import Optional, List, Dict

import joblib
import numpy as np
import pandas as pd
import uvicorn
from fastapi import FastAPI, HTTPException, BackgroundTasks
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field
from sklearn.ensemble import RandomForestRegressor, GradientBoostingClassifier
from sklearn.linear_model import Ridge
from sklearn.metrics import mean_absolute_error, r2_score
from sklearn.model_selection import cross_val_score, train_test_split
from sklearn.pipeline import Pipeline
from sklearn.preprocessing import StandardScaler
from scipy.spatial.distance import cosine
from textblob import TextBlob
import tensorflow as tf

try:
    from xgboost import XGBRegressor
    HAS_XGB = True
except ImportError:
    HAS_XGB = False
    warnings.warn("XGBoost non installé — utilisation de GradientBoosting uniquement.")

warnings.filterwarnings("ignore")

# ─────────────────────────────────────────────────────────────
# CONFIG
# ─────────────────────────────────────────────────────────────
BASE_DIR = Path(__file__).parent
DATA_DIR = BASE_DIR / "data"
MODEL_DIR = BASE_DIR / "models"
CSV_PATH = DATA_DIR / "contrats_features.csv"
MODEL_PATH = MODEL_DIR / "rf_regressor.pkl"
META_PATH = MODEL_DIR / "model_meta.json"
RENEW_PATH = MODEL_DIR / "renew_classifier.pkl"

# Vehicle Recommender
VEHICLE_MODEL_PATH = MODEL_DIR / "vehicle_embedding_model.h5"
VEHICLE_META_PATH = MODEL_DIR / "vehicle_model_meta.json"
SIMILARITY_MATRIX_PATH = MODEL_DIR / "vehicle_similarity.pkl"
VEHICLE_DB_PATH = BASE_DIR / "vehicle_recommendations.db"

DATA_DIR.mkdir(exist_ok=True)
MODEL_DIR.mkdir(exist_ok=True)

# Features
FEATURE_COLS = [
    "mois", "jour_semaine", "trimestre", "saison", "est_weekend", "est_fin_mois",
    "nb_jours", "type_contrat_enc",
    "client_nb_contrats_avant", "client_montant_moyen_avant",
    "client_duree_moyenne_avant", "client_jours_depuis_dernier",
    "voiture_age", "voiture_tarif_journalier", "voiture_km",
    "voiture_carburant_enc", "voiture_transmission_enc",
]
TARGET_COL = "montant_total"

MODEL_CACHE = None
RENEW_CACHE = None
VEHICLE_MODEL = None
CLIENT_EMBEDDINGS = None
VEHICLE_EMBEDDINGS = None

# ─────────────────────────────────────────────────────────────
# FASTAPI APP
# ─────────────────────────────────────────────────────────────
app = FastAPI(
    title="AE-Fagaru ML API Complète",
    description="Prédictions + Recommandations de voitures — AE-Fagaru",
    version="2.0.0",
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["GET", "POST"],
    allow_headers=["*"],
)

# ─────────────────────────────────────────────────────────────
# SCHÉMAS PYDANTIC
# ─────────────────────────────────────────────────────────────

# ── ML Prédictions ──
class PredictInput(BaseModel):
    client_id: int
    nombre_contrats: int = Field(0, ge=0)
    montant_moyen: float = Field(0.0, ge=0)
    duree_moyenne_jours: float = Field(7.0, ge=0)
    dernier_contrat_il_y_a_jours: int = Field(999, ge=0)
    mois_cible: int = Field(..., ge=1, le=12)
    voiture_id: Optional[int] = None
    nb_jours_prevu: int = Field(7, ge=1)
    type_contrat_enc: int = Field(0, ge=0, le=2)
    voiture_age: int = Field(3, ge=0)
    voiture_tarif_journalier: float = Field(0.0, ge=0)
    voiture_km: int = Field(0, ge=0)
    voiture_carburant_enc: int = Field(0, ge=0, le=3)
    voiture_transmission_enc: int = Field(0, ge=0, le=1)

class TrainResponse(BaseModel):
    status: str
    mae: float
    r2: float
    cv_mae: float
    nb_samples: int
    trained_at: str

class PredictResponse(BaseModel):
    client_id: int
    montant_predit: float
    intervalle_bas: float
    intervalle_haut: float
    probabilite_renouveler: float
    recommandation: str
    features_used: dict

# ── Recommandations Voitures ──
class VehiclePreferences(BaseModel):
    fuel: Optional[int] = Field(None, ge=0, le=2)
    transmission: Optional[int] = Field(None, ge=0, le=1)
    vehicle_type: Optional[str] = None
    max_price_per_day: Optional[float] = Field(None, ge=0)

class VehicleRecommendationRequest(BaseModel):
    client_id: int = Field(..., gt=0)
    n_recommendations: int = Field(10, ge=5, le=20)
    preferences: Optional[VehiclePreferences] = None

class VehicleRecommendationResponse(BaseModel):
    recommendation_id: int
    client_id: int
    vehicles: List[int]
    scores: List[float]
    reasons: List[str]
    timestamp: str

class VehicleFeedbackRequest(BaseModel):
    client_id: int = Field(..., gt=0)
    vehicle_id: int = Field(..., gt=0)
    rating: int = Field(..., ge=1, le=5)
    comment: Optional[str] = ""
    booked: int = Field(0, ge=0, le=1)

class VehicleFeedbackResponse(BaseModel):
    status: str
    client_id: int
    vehicle_id: int
    rating: int
    timestamp: str

# ─────────────────────────────────────────────────────────────
# DATABASE - VEHICLE RECOMMENDATIONS
# ─────────────────────────────────────────────────────────────
import sqlite3

class VehicleRecommenderDB:
    """Gère la BD de recommandations"""
    
    def __init__(self, db_path: Path = VEHICLE_DB_PATH):
        self.db_path = db_path
        self.init_db()
    
    def init_db(self):
        """Initialise les tables"""
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        
        c.execute('''CREATE TABLE IF NOT EXISTS vehicle_recommendations (
            id INTEGER PRIMARY KEY,
            client_id INTEGER NOT NULL,
            recommended_vehicles TEXT NOT NULL,
            scores TEXT NOT NULL,
            reasons TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )''')
        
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
    
    def save_feedback(self, client_id: int, vehicle_id: int, rating: int, 
                     comment: str = "", booked: int = 0):
        """Sauvegarde le feedback"""
        sentiment = TextBlob(comment).sentiment.polarity if comment else 0.0
        
        conn = sqlite3.connect(self.db_path)
        c = conn.cursor()
        c.execute("""INSERT INTO vehicle_feedback 
                    (client_id, vehicle_id, rating, comment, sentiment, booked) 
                    VALUES (?, ?, ?, ?, ?, ?)""",
                 (client_id, vehicle_id, rating, comment, sentiment, booked))
        conn.commit()
        conn.close()
    
    def save_preferences(self, client_id: int, preferences: Dict):
        """Sauvegarde les préférences"""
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
    
    def get_recommendations_history(self, client_id: int, limit: int = 10):
        """Récupère l'historique"""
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

vehicle_db = VehicleRecommenderDB()

# ─────────────────────────────────────────────────────────────
# ENTRAÎNEMENT MODÈLES ML
# ─────────────────────────────────────────────────────────────
def train_models() -> dict:
    """Entraîne les modèles de prédiction"""
    if not CSV_PATH.exists():
        raise FileNotFoundError(f"CSV introuvable : {CSV_PATH}")

    df = pd.read_csv(CSV_PATH)
    print(f"[Train] {len(df)} lignes chargées.")

    df = df.dropna(subset=FEATURE_COLS + [TARGET_COL])
    df = df[df[TARGET_COL] > 0]
    df = df[df[TARGET_COL] < df[TARGET_COL].quantile(0.99)]

    X = df[FEATURE_COLS].astype(float)
    y = df[TARGET_COL].astype(float)

    print(f"[Train] Après nettoyage : {len(X)} lignes, target mean={y.mean():.0f} FCFA")

    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

    # ── Modèle 1 : RandomForest ──
    rf = RandomForestRegressor(
        n_estimators=300,
        max_depth=12,
        min_samples_leaf=3,
        n_jobs=-1,
        random_state=42,
    )
    rf.fit(X_train, y_train)

    # ── Modèle 2 : XGBoost ou GradientBoosting ──
    if HAS_XGB:
        gb = XGBRegressor(
            n_estimators=300,
            learning_rate=0.05,
            max_depth=6,
            subsample=0.8,
            colsample_bytree=0.8,
            random_state=42,
            verbosity=0,
        )
    else:
        from sklearn.ensemble import GradientBoostingRegressor
        gb = GradientBoostingRegressor(
            n_estimators=200,
            learning_rate=0.05,
            max_depth=5,
            random_state=42,
        )
    gb.fit(X_train, y_train)

    # ── Ensemble ──
    y_pred_rf = rf.predict(X_test)
    y_pred_gb = gb.predict(X_test)
    y_pred = 0.6 * y_pred_rf + 0.4 * y_pred_gb

    mae = float(mean_absolute_error(y_test, y_pred))
    r2 = float(r2_score(y_test, y_pred))

    cv_scores = cross_val_score(rf, X, y, cv=5, scoring="neg_mean_absolute_error")
    cv_mae = float(-cv_scores.mean())

    joblib.dump({"rf": rf, "gb": gb, "feature_cols": FEATURE_COLS}, MODEL_PATH)

    # ── Classificateur renouvellement ──
    if "client_nb_contrats_avant" in df.columns:
        df["renouvele"] = (df["client_nb_contrats_avant"] > 0).astype(int)
        X_ren = df[FEATURE_COLS].astype(float)
        y_ren = df["renouvele"]

        if y_ren.sum() > 10:
            renew_clf = Pipeline([
                ("scaler", StandardScaler()),
                ("clf", GradientBoostingClassifier(n_estimators=100, random_state=42)),
            ])
            renew_clf.fit(X_ren, y_ren)
            joblib.dump(renew_clf, RENEW_PATH)

    importances = dict(zip(FEATURE_COLS, rf.feature_importances_.round(4)))
    top_features = dict(sorted(importances.items(), key=lambda x: x[1], reverse=True)[:5])

    meta = {
        "mae": mae,
        "r2": r2,
        "cv_mae": cv_mae,
        "nb_samples": len(X),
        "trained_at": datetime.now().isoformat(),
        "top_features": top_features,
        "target_mean": float(y.mean()),
        "target_std": float(y.std()),
    }
    with open(META_PATH, "w") as f:
        json.dump(meta, f, indent=2)

    print(f"[Train] MAE={mae:.0f} FCFA | R²={r2:.3f} | CV-MAE={cv_mae:.0f} FCFA")
    return meta

# ─────────────────────────────────────────────────────────────
# RECOMMANDATIONS VOITURES
# ─────────────────────────────────────────────────────────────
def train_vehicle_recommender(contracts_csv: str, vehicles_csv: str = None):
    """Entraîne le modèle de recommandation de voitures"""
    global CLIENT_EMBEDDINGS, VEHICLE_EMBEDDINGS, VEHICLE_MODEL
    
    print("[VehicleRecommender] Entraînement...")
    
    contracts_df = pd.read_csv(contracts_csv)
    
    n_clients = int(contracts_df['client_id'].max()) + 1
    n_vehicles = int(contracts_df['vehicle_id'].max()) + 1
    
    # Rating matrix
    rating_matrix = np.zeros((n_clients, n_vehicles))
    
    for _, row in contracts_df.iterrows():
        client_id = int(row['client_id'])
        vehicle_id = int(row['vehicle_id'])
        rating_matrix[client_id, vehicle_id] += 1
    
    rating_matrix = rating_matrix / (rating_matrix.max() + 1e-8)
    
    # TensorFlow model
    embedding_dim = 32
    
    client_input = tf.keras.layers.Input(shape=(1,), name='client_input')
    vehicle_input = tf.keras.layers.Input(shape=(1,), name='vehicle_input')
    
    client_emb = tf.keras.layers.Embedding(n_clients, embedding_dim)(client_input)
    vehicle_emb = tf.keras.layers.Embedding(n_vehicles, embedding_dim)(vehicle_input)
    
    merged = tf.keras.layers.Dot(axes=2)([client_emb, vehicle_emb])
    merged = tf.keras.layers.Flatten()(merged)
    
    model = tf.keras.Model([client_input, vehicle_input], merged)
    model.compile(optimizer=tf.keras.optimizers.Adam(0.001), loss='mse')
    
    # Préparer données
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
        
        client_emb_layer = model.get_layer(index=2)
        CLIENT_EMBEDDINGS = client_emb_layer.get_weights()[0]
        
        vehicle_emb_layer = model.get_layer(index=3)
        VEHICLE_EMBEDDINGS = vehicle_emb_layer.get_weights()[0]
        
        VEHICLE_MODEL = model
        
        model.save(str(VEHICLE_MODEL_PATH))
        joblib.dump({
            'client_embeddings': CLIENT_EMBEDDINGS,
            'vehicle_embeddings': VEHICLE_EMBEDDINGS,
            'n_clients': n_clients,
            'n_vehicles': n_vehicles,
        }, str(SIMILARITY_MATRIX_PATH))
        
        print(f"[VehicleRecommender] ✅ Modèle entraîné")
    else:
        print("[VehicleRecommender] ⚠️ Pas assez de données")

def load_model_cached():
    """Charge le modèle ML"""
    global MODEL_CACHE
    if MODEL_CACHE is None:
        if not MODEL_PATH.exists():
            raise HTTPException(503, "Modèle non entraîné. Appelez /train.")
        MODEL_CACHE = joblib.load(MODEL_PATH)
    return MODEL_CACHE

def load_renew_model():
    """Charge le classificateur renouvellement"""
    global RENEW_CACHE
    if RENEW_CACHE is None and RENEW_PATH.exists():
        RENEW_CACHE = joblib.load(RENEW_PATH)
    return RENEW_CACHE

def load_vehicle_model():
    """Charge le modèle de recommandation"""
    global CLIENT_EMBEDDINGS, VEHICLE_EMBEDDINGS, VEHICLE_MODEL
    
    if VEHICLE_MODEL is None and VEHICLE_MODEL_PATH.exists():
        VEHICLE_MODEL = tf.keras.models.load_model(str(VEHICLE_MODEL_PATH))
        data = joblib.load(str(SIMILARITY_MATRIX_PATH))
        CLIENT_EMBEDDINGS = data['client_embeddings']
        VEHICLE_EMBEDDINGS = data['vehicle_embeddings']
        print("[VehicleRecommender] ✅ Modèle chargé")
        return True
    return CLIENT_EMBEDDINGS is not None

def load_meta() -> dict:
    """Charge les métadonnées du modèle ML"""
    if not META_PATH.exists():
        return {}
    with open(META_PATH) as f:
        return json.load(f)

def build_features(inp: PredictInput) -> np.ndarray:
    """Construit le vecteur de features"""
    mois = inp.mois_cible
    saison = {12: 0, 1: 0, 2: 0, 3: 1, 4: 1, 5: 1, 6: 2, 7: 2, 8: 2}.get(mois, 3)

    vec = [
        mois,
        3,
        int(np.ceil(mois / 3)),
        saison,
        0,
        0,
        inp.nb_jours_prevu,
        inp.type_contrat_enc,
        inp.nombre_contrats,
        inp.montant_moyen,
        inp.duree_moyenne_jours,
        inp.dernier_contrat_il_y_a_jours,
        inp.voiture_age,
        inp.voiture_tarif_journalier,
        inp.voiture_km,
        inp.voiture_carburant_enc,
        inp.voiture_transmission_enc,
    ]
    return np.array([vec], dtype=float)

def recommend_vehicles(client_id: int, n_recommendations: int = 10,
                      preferences: Dict = None) -> Dict:
    """Recommande des voitures"""
    if CLIENT_EMBEDDINGS is None:
        raise HTTPException(503, "Modèle non entraîné. Appelez /train/recommender")
    
    if client_id < len(CLIENT_EMBEDDINGS):
        client_embedding = CLIENT_EMBEDDINGS[client_id]
    else:
        client_embedding = CLIENT_EMBEDDINGS.mean(axis=0)
    
    similarities = []
    for vehicle_emb in VEHICLE_EMBEDDINGS:
        sim = 1 - cosine(client_embedding, vehicle_emb)
        similarities.append(sim)
    
    similarities = np.array(similarities)
    top_indices = np.argsort(-similarities)[:n_recommendations]
    top_vehicles = top_indices.tolist()
    top_scores = similarities[top_indices].tolist()
    
    reasons = [
        f"Score: {score:.2f} - Profil similaire à vos locations précédentes"
        for score in top_scores
    ]
    
    rec_id = vehicle_db.save_recommendation(client_id, top_vehicles, top_scores, reasons)
    
    return {
        'recommendation_id': rec_id,
        'client_id': client_id,
        'vehicles': top_vehicles,
        'scores': [round(s, 3) for s in top_scores],
        'reasons': reasons,
        'timestamp': datetime.now().isoformat()
    }

# ─────────────────────────────────────────────────────────────
# ENDPOINTS ML - PRÉDICTIONS
# ─────────────────────────────────────────────────────────────
@app.get("/")
def root():
    """Root endpoint"""
    meta = load_meta()
    return {
        "service": "AE-Fagaru ML API Complète",
        "version": "2.0.0",
        "model_ready": MODEL_PATH.exists(),
        "recommender_ready": CLIENT_EMBEDDINGS is not None,
        "last_trained": meta.get("trained_at"),
        "mae_fcfa": meta.get("mae"),
        "r2": meta.get("r2"),
    }

@app.post("/train", response_model=TrainResponse)
def train_endpoint(background_tasks: BackgroundTasks):
    """Entraîne les modèles ML"""
    try:
        meta = train_models()
        return TrainResponse(
            status="success",
            mae=meta["mae"],
            r2=meta["r2"],
            cv_mae=meta["cv_mae"],
            nb_samples=meta["nb_samples"],
            trained_at=meta["trained_at"],
        )
    except FileNotFoundError as e:
        raise HTTPException(404, str(e))
    except Exception as e:
        raise HTTPException(500, f"Erreur entraînement : {e}")

@app.post("/predict", response_model=PredictResponse)
def predict_endpoint(inp: PredictInput):
    """Prédit le montant d'un contrat"""
    models = load_model_cached()
    rf, gb = models["rf"], models["gb"]

    features = build_features(inp)

    pred_rf = rf.predict(features)[0]
    pred_gb = gb.predict(features)[0]
    montant = max(0.0, 0.6 * pred_rf + 0.4 * pred_gb)

    preds_trees = np.array([tree.predict(features)[0] for tree in rf.estimators_])
    std = preds_trees.std()
    low = max(0.0, montant - 1.64 * std)
    high = montant + 1.64 * std

    prob_renouveler = 0.5
    renew_clf = load_renew_model()
    if renew_clf:
        prob_renouveler = float(renew_clf.predict_proba(features)[0][1])

    meta = load_meta()
    target_mean = meta.get("target_mean", montant)
    if prob_renouveler >= 0.75:
        reco = "🟢 Client très fidèle — proposer un contrat long terme avec remise."
    elif prob_renouveler >= 0.5:
        reco = "🟡 Client régulier — relance recommandée ce mois-ci."
    elif montant > target_mean * 1.5:
        reco = "💰 Contrat à fort potentiel — cibler les véhicules premium."
    else:
        reco = "⚪ Client occasionnel — envoyer une offre promotionnelle."

    return PredictResponse(
        client_id=inp.client_id,
        montant_predit=round(montant, 2),
        intervalle_bas=round(low, 2),
        intervalle_haut=round(high, 2),
        probabilite_renouveler=round(prob_renouveler, 4),
        recommandation=reco,
        features_used={f: round(float(v), 4) for f, v in zip(FEATURE_COLS, features[0])},
    )

@app.get("/model/info")
def model_info():
    """Infos du modèle ML"""
    meta = load_meta()
    if not meta:
        return {"status": "no_model"}
    return {"status": "ready", **meta}

@app.get("/health")
def health():
    """Health check"""
    return {"status": "ok", "timestamp": datetime.now().isoformat()}

# ─────────────────────────────────────────────────────────────
# ENDPOINTS RECOMMANDATIONS - VOITURES
# ─────────────────────────────────────────────────────────────
@app.post("/recommend/vehicles", response_model=VehicleRecommendationResponse)
def recommend_vehicles_endpoint(req: VehicleRecommendationRequest):
    """Recommande des voitures pour un client"""
    try:
        if CLIENT_EMBEDDINGS is None:
            raise HTTPException(503, "Modèle de recommandation non entraîné. Appelez /train/recommender")
        
        result = recommend_vehicles(req.client_id, req.n_recommendations)
        
        return VehicleRecommendationResponse(
            recommendation_id=result['recommendation_id'],
            client_id=result['client_id'],
            vehicles=result['vehicles'],
            scores=result['scores'],
            reasons=result['reasons'],
            timestamp=result['timestamp']
        )
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(500, f"Erreur recommandation: {str(e)}")

@app.post("/feedback/vehicle", response_model=VehicleFeedbackResponse)
def submit_vehicle_feedback(req: VehicleFeedbackRequest):
    """Enregistre le feedback sur une voiture"""
    try:
        vehicle_db.save_feedback(
            req.client_id,
            req.vehicle_id,
            req.rating,
            req.comment,
            booked=req.booked
        )
        
        return VehicleFeedbackResponse(
            status="success",
            client_id=req.client_id,
            vehicle_id=req.vehicle_id,
            rating=req.rating,
            timestamp=datetime.now().isoformat()
        )
    except Exception as e:
        raise HTTPException(500, f"Erreur feedback: {str(e)}")

@app.get("/client/{client_id}/recommendations/history")
def get_client_history(client_id: int):
    """Historique des recommandations"""
    try:
        history = vehicle_db.get_recommendations_history(client_id)
        
        return {
            "client_id": client_id,
            "recommendations": [
                {
                    "id": rec[0],
                    "vehicles": json.loads(rec[1]),
                    "scores": json.loads(rec[2]),
                    "created_at": rec[4]
                }
                for rec in history
            ]
        }
    except Exception as e:
        raise HTTPException(500, f"Erreur historique: {str(e)}")

@app.post("/client/{client_id}/preferences")
def set_client_preferences(client_id: int, prefs: VehiclePreferences):
    """Sauvegarde les préférences client"""
    try:
        pref_dict = prefs.dict(exclude_none=True)
        vehicle_db.save_preferences(client_id, pref_dict)
        
        return {
            "status": "success",
            "client_id": client_id,
            "preferences": pref_dict,
            "timestamp": datetime.now().isoformat()
        }
    except Exception as e:
        raise HTTPException(500, f"Erreur préférences: {str(e)}")

@app.post("/train/recommender")
def train_recommender_endpoint(background_tasks: BackgroundTasks):
    """Entraîne le modèle de recommandation"""
    try:
        csv_path = str(CSV_PATH) if CSV_PATH.exists() else "data/contrats_features.csv"
        
        background_tasks.add_task(
            train_vehicle_recommender,
            csv_path,
            None
        )
        
        return {
            "status": "training_started",
            "message": "Le modèle de recommandation est en cours d'entraînement...",
            "trained_at": datetime.now().isoformat()
        }
    except Exception as e:
        raise HTTPException(500, f"Erreur entraînement: {str(e)}")

@app.get("/recommender/status")
def recommender_status():
    """État du modèle de recommandation"""
    return {
        "status": "ready" if CLIENT_EMBEDDINGS is not None else "not_trained",
        "model_trained": CLIENT_EMBEDDINGS is not None,
        "embedding_dim": 32 if CLIENT_EMBEDDINGS is not None else None,
        "timestamp": datetime.now().isoformat()
    }

@app.get("/vehicles/similar/{vehicle_id}")
def get_similar_vehicles(vehicle_id: int, n: int = 5):
    """Trouve des voitures similaires"""
    try:
        if VEHICLE_EMBEDDINGS is None:
            raise HTTPException(503, "Modèle non entraîné")
        
        if vehicle_id >= len(VEHICLE_EMBEDDINGS):
            raise HTTPException(404, f"Voiture {vehicle_id} non trouvée")
        
        vehicle_emb = VEHICLE_EMBEDDINGS[vehicle_id]
        
        similarities = []
        for i, other_emb in enumerate(VEHICLE_EMBEDDINGS):
            if i != vehicle_id:
                sim = 1 - cosine(vehicle_emb, other_emb)
                similarities.append((i, sim))
        
        top_similar = sorted(similarities, key=lambda x: x[1], reverse=True)[:n]
        
        return {
            "vehicle_id": vehicle_id,
            "similar_vehicles": [
                {"id": v_id, "similarity": round(sim, 3)}
                for v_id, sim in top_similar
            ]
        }
    except HTTPException:
        raise
    except Exception as e:
        raise HTTPException(500, f"Erreur: {str(e)}")

# ─────────────────────────────────────────────────────────────
# STARTUP EVENT
# ─────────────────────────────────────────────────────────────
@app.on_event("startup")
def startup_event():
    """Charge les modèles au démarrage"""
    print("🚀 Démarrage AE-Fagaru ML API...")
    
    if MODEL_PATH.exists():
        print("✅ Chargement modèle ML...")
        load_model_cached()
    else:
        print("⚠️  Modèle ML non entraîné")
    
    if RENEW_PATH.exists():
        print("✅ Chargement modèle renouvellement...")
        load_renew_model()
    
    if VEHICLE_MODEL_PATH.exists():
        print("✅ Chargement modèle recommandation...")
        load_vehicle_model()
    else:
        print("⚠️  Modèle recommandation non entraîné")
    
    print("✅ AE-Fagaru ML API prêt!")

# ─────────────────────────────────────────────────────────────
# MAIN
# ─────────────────────────────────────────────────────────────
if __name__ == "__main__":
    uvicorn.run("main:app", host="0.0.0.0", port=8001, reload=True)