"""
FastAPI Endpoints pour Recommandations de Voitures
===================================================
À ajouter à main.py (le fichier API FastAPI existant)

Endpoints:
  POST /recommend/vehicles    — Recommande des voitures pour un client
  POST /feedback/vehicle      — Enregistre du feedback sur une voiture
  GET  /client/{id}/history   — Historique des recommandations
  POST /client/{id}/preferences — Sauvegarde les préférences
  POST /train/recommender     — Entraîne le modèle de recommandation
"""

from fastapi import FastAPI, HTTPException, BackgroundTasks
from pydantic import BaseModel, Field
from typing import Optional, List
from datetime import datetime
import json

# Import du service de recommandation
from vehicle_recommender_service import (
    get_vehicle_recommendations,
    save_vehicle_feedback,
    get_client_history,
    save_client_preferences,
    train_recommender,
    recommender,
    db
)

# ─────────────────────────────────────────────────────────────
# SCHÉMAS PYDANTIC
# ─────────────────────────────────────────────────────────────
class VehiclePreferences(BaseModel):
    """Préférences de véhicule d'un client"""
    fuel: Optional[int] = Field(None, ge=0, le=2)  # 0=Essence, 1=Diesel, 2=Électrique
    transmission: Optional[int] = Field(None, ge=0, le=1)  # 0=Manuel, 1=Auto
    vehicle_type: Optional[str] = None
    max_price_per_day: Optional[float] = Field(None, ge=0)

class VehicleRecommendationRequest(BaseModel):
    """Requête pour recommandations"""
    client_id: int = Field(..., gt=0)
    n_recommendations: int = Field(10, ge=5, le=20)
    preferences: Optional[VehiclePreferences] = None

class VehicleRecommendationResponse(BaseModel):
    """Réponse de recommandations"""
    recommendation_id: int
    client_id: int
    vehicles: List[int]
    scores: List[float]
    reasons: List[str]
    timestamp: str

class VehicleFeedbackRequest(BaseModel):
    """Feedback sur une voiture"""
    client_id: int = Field(..., gt=0)
    vehicle_id: int = Field(..., gt=0)
    rating: int = Field(..., ge=1, le=5)
    comment: Optional[str] = ""
    booked: int = Field(0, ge=0, le=1)  # 1 si le client a réservé cette voiture

class VehicleFeedbackResponse(BaseModel):
    """Confirmation du feedback"""
    status: str
    client_id: int
    vehicle_id: int
    rating: int
    timestamp: str

class ClientHistoryResponse(BaseModel):
    """Historique d'un client"""
    client_id: int
    total_recommendations: int
    total_bookings: int
    favorite_vehicles: List[int]

class RecommenderTrainRequest(BaseModel):
    """Requête d'entraînement"""
    contracts_csv: str = Field(...)
    vehicles_csv: Optional[str] = None

class RecommenderTrainResponse(BaseModel):
    """Réponse d'entraînement"""
    status: str
    message: str
    trained_at: str

# ─────────────────────────────────────────────────────────────
# ENDPOINTS RECOMMANDATIONS
# ─────────────────────────────────────────────────────────────

def add_recommendation_endpoints(app: FastAPI):
    """Ajoute les endpoints de recommandation à l'app FastAPI"""
    
    @app.post("/recommend/vehicles", response_model=VehicleRecommendationResponse)
    def recommend_vehicles(req: VehicleRecommendationRequest):
        """
        Recommande des voitures pour un client.
        
        Utilise le modèle d'Embedding (Collaborative Filtering)
        entraîné sur l'historique des locations.
        
        Args:
            client_id: ID du client
            n_recommendations: Nombre de voitures à recommander (5-20)
            preferences: Préférences optionnelles (carburant, transmission, prix max)
        
        Returns:
            Liste de voitures recommandées avec scores de pertinence
        
        Exemple:
            POST /recommend/vehicles
            {
                "client_id": 123,
                "n_recommendations": 10,
                "preferences": {
                    "fuel": 0,  # Essence
                    "transmission": 1,  # Automatique
                    "max_price_per_day": 80.0
                }
            }
        """
        try:
            if recommender.client_embeddings is None:
                raise HTTPException(503, "Modèle de recommandation non entraîné. Appelez /train/recommender")
            
            prefs = req.preferences.dict(exclude_none=True) if req.preferences else {}
            result = get_vehicle_recommendations(req.client_id, req.n_recommendations, prefs)
            
            if 'error' in result:
                raise HTTPException(400, result['error'])
            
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
        """
        Enregistre le feedback d'un client sur une voiture.
        
        Le feedback inclut:
        - Note 1-5 étoiles
        - Commentaire optionnel
        - Indication si la voiture a été réservée
        
        Args:
            client_id: ID du client
            vehicle_id: ID de la voiture
            rating: Note 1-5
            comment: Commentaire optionnel
            booked: 1 si réservée, 0 sinon
        
        Exemple:
            POST /feedback/vehicle
            {
                "client_id": 123,
                "vehicle_id": 5,
                "rating": 5,
                "comment": "Super voiture, confortable et économique!",
                "booked": 1
            }
        """
        try:
            save_vehicle_feedback(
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
    def get_client_recommendations_history(client_id: int):
        """
        Récupère l'historique des recommandations pour un client.
        
        Inclut:
        - Toutes les recommandations générées
        - Dates et scores
        - Feedback associé
        
        Args:
            client_id: ID du client
        
        Returns:
            Historique complet des recommandations et feedback
        
        Exemple:
            GET /client/123/recommendations/history
        """
        try:
            history = get_client_history(client_id)
            
            # Calculer statistiques
            total_recs = len(history['recommendations'])
            total_bookings = sum(1 for fb in history['feedback'] if fb['booked'] == 1)
            
            # Véhicules préférés (les plus bien notés et réservés)
            favorite_vehicles = []
            vehicle_ratings = {}
            for fb in history['feedback']:
                v_id = fb['vehicle_id']
                if v_id not in vehicle_ratings:
                    vehicle_ratings[v_id] = []
                vehicle_ratings[v_id].append(fb['rating'])
            
            favorite_vehicles = sorted(
                [(v_id, sum(ratings) / len(ratings)) for v_id, ratings in vehicle_ratings.items()],
                key=lambda x: x[1],
                reverse=True
            )[:5]
            
            return ClientHistoryResponse(
                client_id=client_id,
                total_recommendations=total_recs,
                total_bookings=total_bookings,
                favorite_vehicles=[v[0] for v in favorite_vehicles]
            ).dict()
        except Exception as e:
            raise HTTPException(500, f"Erreur historique: {str(e)}")
    
    @app.post("/client/{client_id}/preferences")
    def set_client_preferences(client_id: int, prefs: VehiclePreferences):
        """
        Sauvegarde les préférences de véhicule du client.
        
        Ces préférences sont utilisées pour filtrer et personnaliser
        les recommandations futures.
        
        Args:
            client_id: ID du client
            preferences: Préférences (fuel, transmission, type, prix max)
        
        Exemple:
            POST /client/123/preferences
            {
                "fuel": 1,  # Diesel
                "transmission": 1,  # Automatique
                "vehicle_type": "SUV",
                "max_price_per_day": 100.0
            }
        """
        try:
            pref_dict = prefs.dict(exclude_none=True)
            save_client_preferences(client_id, pref_dict)
            
            return {
                "status": "success",
                "client_id": client_id,
                "preferences": pref_dict,
                "timestamp": datetime.now().isoformat()
            }
        except Exception as e:
            raise HTTPException(500, f"Erreur préférences: {str(e)}")
    
    @app.post("/train/recommender", response_model=RecommenderTrainResponse)
    def train_recommender_model(req: RecommenderTrainRequest, background_tasks: BackgroundTasks):
        """
        Entraîne le modèle de recommandation de voitures.
        
        Charge les contrats depuis un CSV et entraîne un modèle
        Embedding (Collaborative Filtering) pour recommander
        des véhicules basé sur l'historique des locations.
        
        Args:
            contracts_csv: Chemin vers le fichier de contrats
            vehicles_csv: Chemin optionnel vers les infos de véhicules
        
        Entraînement effectué en arrière-plan.
        
        Exemple:
            POST /train/recommender
            {
                "contracts_csv": "data/contrats_features.csv",
                "vehicles_csv": "data/vehicles.csv"
            }
        """
        try:
            # Entraînement en arrière-plan (ne bloque pas la réponse)
            background_tasks.add_task(
                train_recommender,
                req.contracts_csv,
                req.vehicles_csv
            )
            
            return RecommenderTrainResponse(
                status="training_started",
                message="Le modèle de recommandation est en cours d'entraînement...",
                trained_at=datetime.now().isoformat()
            )
        except Exception as e:
            raise HTTPException(500, f"Erreur entraînement: {str(e)}")
    
    @app.get("/recommender/status")
    def recommender_status():
        """
        Vérifie l'état du modèle de recommandation.
        
        Returns:
            État du modèle (ready, training, not_trained)
        
        Exemple:
            GET /recommender/status
            
        Response:
            {
                "status": "ready",
                "model_trained": true,
                "embedding_dim": 32,
                "last_training": "2024-01-15T12:34:56"
            }
        """
        return {
            "status": "ready" if recommender.client_embeddings is not None else "not_trained",
            "model_trained": recommender.client_embeddings is not None,
            "embedding_dim": 32 if recommender.client_embeddings is not None else None,
            "timestamp": datetime.now().isoformat()
        }
    
    @app.get("/vehicles/similar/{vehicle_id}")
    def get_similar_vehicles(vehicle_id: int, n: int = 5):
        """
        Trouve des voitures similaires à une voiture donnée.
        
        Basé sur les embeddings du modèle (véhicules souvent loués
        par les mêmes clients).
        
        Args:
            vehicle_id: ID de la voiture
            n: Nombre de voitures similaires (défaut: 5)
        
        Exemple:
            GET /vehicles/similar/5?n=10
        """
        try:
            if recommender.vehicle_embeddings is None:
                raise HTTPException(503, "Modèle non entraîné")
            
            from scipy.spatial.distance import cosine
            
            if vehicle_id >= len(recommender.vehicle_embeddings):
                raise HTTPException(404, f"Voiture {vehicle_id} non trouvée")
            
            vehicle_emb = recommender.vehicle_embeddings[vehicle_id]
            
            # Similarité avec toutes les autres
            similarities = []
            for i, other_emb in enumerate(recommender.vehicle_embeddings):
                if i != vehicle_id:
                    sim = 1 - cosine(vehicle_emb, other_emb)
                    similarities.append((i, sim))
            
            # Top N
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
# À AJOUTER À main.py
# ─────────────────────────────────────────────────────────────
"""
Dans votre fichier main.py existant, ajoutez ceci:

from vehicle_recommender_endpoints import add_recommendation_endpoints

# Après création de l'app FastAPI:
app = FastAPI(...)

# Ajouter les endpoints de recommandation:
add_recommendation_endpoints(app)

# Puis lancer normalement:
if __name__ == "__main__":
    uvicorn.run("main:app", host="0.0.0.0", port=8001, reload=True)
"""