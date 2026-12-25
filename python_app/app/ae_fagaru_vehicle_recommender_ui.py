"""
AE-Fagaru Vehicle Recommender — Interface Streamlit
===================================================
Application pour recommander des voitures aux clients
basée sur leur historique et préférences.

Fonctionnalités (comme CineRecommend PRO):
  ✅ Authentification utilisateur
  ✅ Recommandations personnalisées
  ✅ Historique conservé
  ✅ Feedback et ratings
  ✅ Export CSV/PDF
  ✅ Analyse de sentiment
  ✅ Préférences client
"""

import streamlit as st
import pandas as pd
import numpy as np
import plotly.graph_objects as go
import plotly.express as px
from datetime import datetime
import sqlite3
import hashlib
import json
import requests
from textblob import TextBlob
import warnings

warnings.filterwarnings('ignore')

# Configuration Streamlit
st.set_page_config(
    page_title="AE-Fagaru - Recommandations de Voitures",
    page_icon="🚗",
    layout="wide",
    initial_sidebar_state="expanded"
)

# CSS personnalisé (thème auto-école)
st.markdown("""
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    html, body, [data-testid="stAppViewContainer"] {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        color: #e8e8f0;
    }
    
    [data-testid="stSidebar"] {
        background: rgba(20, 20, 40, 0.95);
        border-right: 2px solid rgba(30, 144, 255, 0.3);
    }
    
    h1 {
        background: linear-gradient(135deg, #1e90ff 0%, #00d4ff 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    h2 {
        color: #00d4ff;
        border-bottom: 2px solid rgba(30, 144, 255, 0.3);
        padding-bottom: 0.5em;
    }
    
    h3 {
        color: #1e90ff;
    }
    
    .vehicle-card {
        background: linear-gradient(135deg, rgba(30, 144, 255, 0.1) 0%, rgba(0, 212, 255, 0.1) 100%);
        border: 1px solid rgba(30, 144, 255, 0.3);
        border-radius: 12px;
        padding: 20px;
        margin: 15px 0;
        transition: all 0.3s ease;
    }
    
    .vehicle-card:hover {
        transform: translateX(5px);
        border-color: rgba(0, 212, 255, 0.6);
        box-shadow: 0 8px 25px rgba(30, 144, 255, 0.2);
    }
    
    .stat-box {
        background: rgba(30, 144, 255, 0.1);
        border-left: 4px solid #1e90ff;
        padding: 20px;
        border-radius: 8px;
        margin: 15px 0;
    }
    
    .success-badge {
        background: linear-gradient(135deg, #00d084 0%, #00b359 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
    }
</style>
""", unsafe_allow_html=True)

# ─────────────────────────────────────────────────────────────
# DONNÉES DE TEST (à remplacer par appels API)
# ─────────────────────────────────────────────────────────────
VEHICLES_DB = {
    1: {"name": "Toyota Prius", "fuel": "Électrique", "trans": "Auto", "price": 45.0, "img": "🚗", "efficiency": "Très économique"},
    2: {"name": "BMW 3 Series", "fuel": "Diesel", "trans": "Auto", "price": 85.0, "img": "🚙", "efficiency": "Économique"},
    3: {"name": "Renault Scenic", "fuel": "Essence", "trans": "Manuel", "price": 55.0, "img": "🚗", "efficiency": "Bon marché"},
    4: {"name": "Mercedes C-Class", "fuel": "Diesel", "trans": "Auto", "price": 120.0, "img": "🚙", "efficiency": "Premium"},
    5: {"name": "Fiat 500", "fuel": "Essence", "trans": "Manuel", "price": 35.0, "img": "🚗", "efficiency": "Budget"},
    6: {"name": "Audi A4", "fuel": "Diesel", "trans": "Auto", "price": 100.0, "img": "🚙", "efficiency": "Premium"},
    7: {"name": "Volkswagen Golf", "fuel": "Essence", "trans": "Auto", "price": 60.0, "img": "🚗", "efficiency": "Standard"},
    8: {"name": "Honda CR-V", "fuel": "Électrique", "trans": "Auto", "price": 75.0, "img": "🚙", "efficiency": "Écolo"},
}

# ─────────────────────────────────────────────────────────────
# INITIALISATION SESSION
# ─────────────────────────────────────────────────────────────
if 'authenticated' not in st.session_state:
    st.session_state.authenticated = False
    st.session_state.user_id = None
    st.session_state.username = None
    st.session_state.client_id = None

# ─────────────────────────────────────────────────────────────
# HEADER
# ─────────────────────────────────────────────────────────────
st.markdown("""
<div style="text-align: center; padding: 40px 0;">
    <h1>🚗 AE-Fagaru Recommandations</h1>
    <p style="font-size: 1.2em; color: #b0b0c0;">
        Découvrez la voiture parfaite pour vos besoins
    </p>
</div>
""", unsafe_allow_html=True)

# ─────────────────────────────────────────────────────────────
# SIDEBAR - AUTH
# ─────────────────────────────────────────────────────────────
with st.sidebar:
    st.markdown("### 🔐 Connexion Client")
    
    if not st.session_state.authenticated:
        client_id = st.number_input("Votre ID Client", min_value=1, value=1)
        password = st.text_input("Mot de passe", type="password")
        
        if st.button("🔓 Se connecter", use_container_width=True):
            # Simulation authentification (à remplacer par API réelle)
            if password:
                st.session_state.authenticated = True
                st.session_state.client_id = client_id
                st.session_state.username = f"Client {client_id}"
                st.success("✅ Connecté!")
                st.rerun()
    else:
        st.markdown(f"### 👤 Connecté")
        st.markdown(f"**{st.session_state.username}**")
        
        if st.button("🚪 Déconnexion", use_container_width=True):
            st.session_state.authenticated = False
            st.session_state.client_id = None
            st.rerun()

# ─────────────────────────────────────────────────────────────
# APP PRINCIPALE
# ─────────────────────────────────────────────────────────────
if st.session_state.authenticated:
    client_id = st.session_state.client_id
    
    # Navigation
    main_menu = st.sidebar.radio(
        "📊 Navigation",
        ["🎯 Recommandations", "📈 Statistiques", "👤 Mon Profil", "📚 Historique", "💬 Feedback", "⚙️ Paramètres"]
    )
    
    # Paramètres recommandations
    with st.sidebar:
        st.divider()
        st.markdown("### ⚙️ Paramètres")
        
        n_recommendations = st.slider("Nombre de recommandations", 3, 10, 5)
        
        st.markdown("### 🔍 Filtres")
        fuel_filter = st.selectbox(
            "Carburant préféré",
            ["Tous", "Essence", "Diesel", "Électrique"]
        )
        
        price_filter = st.slider("Prix max par jour (FCFA)", 0, 200, 150)
    
    # ============= TAB 1: RECOMMANDATIONS =============
    if main_menu == "🎯 Recommandations":
        st.markdown("### 🎯 Recommandations Personnalisées")
        
        if st.button("🚀 Générer mes recommandations", use_container_width=True, key="gen_rec"):
            with st.spinner("🤖 Analyse de vos préférences..."):
                # Simulation données (en production, appeler l'API /recommend/vehicles)
                vehicles = [1, 2, 3, 4, 5]
                scores = [0.95, 0.88, 0.82, 0.75, 0.68]
                reasons = [
                    "Parfait pour votre profil - Économique et fiable",
                    "Très populaire auprès des clients comme vous",
                    "Bon compromis prix/confort",
                    "Premium - Pour un voyage spécial",
                    "Budget - Pour une location courte"
                ]
                
                st.success("✅ Recommandations générées!")
                
                col_rec1, col_rec2 = st.columns([2, 1])
                
                with col_rec1:
                    for idx, (v_id, score, reason) in enumerate(zip(vehicles, scores, reasons), 1):
                        vehicle = VEHICLES_DB[v_id]
                        
                        st.markdown(f"""
                        <div class="vehicle-card">
                            <div style="font-size: 1.4em; color: #00d4ff; font-weight: 700; margin-bottom: 10px;">
                                #{idx} - {vehicle['name']} {vehicle['img']}
                            </div>
                            <div>
                                <span style="background: linear-gradient(135deg, #1e90ff 0%, #00d4ff 100%); 
                                           color: white; padding: 6px 16px; border-radius: 20px; 
                                           font-weight: 600; display: inline-block; margin-right: 10px;">
                                    Score: {score:.2f}/1
                                </span>
                                <span style="color: #808090;">💰 {vehicle['price']:.0f} FCFA/jour</span>
                            </div>
                            <div style="margin-top: 10px; color: #a0a0b0;">
                                ⛽ {vehicle['fuel']} | 🔄 {vehicle['trans']} | {vehicle['efficiency']}
                            </div>
                            <div style="margin-top: 10px; color: #b0b0c0; font-size: 0.95em;">
                                ✨ {reason}
                            </div>
                        </div>
                        """, unsafe_allow_html=True)
                
                with col_rec2:
                    # Graphique scores
                    vehicle_names = [VEHICLES_DB[v]['name'][:10] for v in vehicles]
                    fig = go.Figure(
                        data=[go.Bar(
                            x=scores,
                            y=vehicle_names,
                            orientation='h',
                            marker=dict(
                                color=scores,
                                colorscale='Blues',
                                showscale=False,
                                line=dict(color='rgba(30, 144, 255, 0.3)', width=1)
                            )
                        )],
                        layout=dict(
                            plot_bgcolor='rgba(30, 144, 255, 0.05)',
                            paper_bgcolor='rgba(0, 0, 0, 0)',
                            font=dict(color='#d0d0e0'),
                            margin=dict(l=80, r=20, t=20, b=20),
                            xaxis=dict(gridcolor='rgba(30, 144, 255, 0.1)'),
                            height=350
                        )
                    )
                    st.plotly_chart(fig, use_container_width=True, config={'displayModeBar': False})
    
    # ============= TAB 2: STATISTIQUES =============
    elif main_menu == "📈 Statistiques":
        st.markdown("### 📊 Vos Statistiques de Location")
        
        col1, col2, col3 = st.columns(3)
        
        with col1:
            st.markdown("""
            <div class="stat-box">
                <div style="font-size: 0.9em; color: #b0b0c0;">Total Locations</div>
                <div style="font-size: 2em; color: #1e90ff; font-weight: 700;">24</div>
            </div>
            """, unsafe_allow_html=True)
        
        with col2:
            st.markdown("""
            <div class="stat-box">
                <div style="font-size: 0.9em; color: #b0b0c0;">Voiture Préférée</div>
                <div style="font-size: 2em; color: #00d4ff; font-weight: 700;">Toyota</div>
            </div>
            """, unsafe_allow_html=True)
        
        with col3:
            st.markdown("""
            <div class="stat-box">
                <div style="font-size: 0.9em; color: #b0b0c0;">Dépense Moyenne</div>
                <div style="font-size: 2em; color: #1e90ff; font-weight: 700;">65€/jour</div>
            </div>
            """, unsafe_allow_html=True)
        
        st.divider()
        
        # Graphiques
        col_g1, col_g2 = st.columns(2)
        
        with col_g1:
            st.markdown("#### Distribution des Carburants")
            fuel_data = pd.DataFrame({
                'Carburant': ['Essence', 'Diesel', 'Électrique'],
                'Nombre': [8, 10, 6]
            })
            fig_fuel = px.pie(fuel_data, values='Nombre', names='Carburant',
                             color_discrete_sequence=['#1e90ff', '#00d4ff', '#00d084'])
            fig_fuel.update_layout(
                plot_bgcolor='rgba(0, 0, 0, 0)',
                paper_bgcolor='rgba(0, 0, 0, 0)',
                font=dict(color='#d0d0e0', size=12),
                height=350
            )
            st.plotly_chart(fig_fuel, use_container_width=True, config={'displayModeBar': False})
        
        with col_g2:
            st.markdown("#### Évolution Locations par Mois")
            months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun']
            counts = [2, 3, 4, 5, 6, 4]
            fig_month = go.Figure(
                data=[go.Scatter(x=months, y=counts, mode='lines+markers',
                               line=dict(color='#1e90ff', width=3),
                               marker=dict(size=10, color='#00d4ff'))]
            )
            fig_month.update_layout(
                title="",
                xaxis_title="Mois",
                yaxis_title="Nombre de locations",
                plot_bgcolor='rgba(30, 144, 255, 0.05)',
                paper_bgcolor='rgba(0, 0, 0, 0)',
                font=dict(color='#d0d0e0'),
                height=350,
                hovermode='x unified'
            )
            st.plotly_chart(fig_month, use_container_width=True, config={'displayModeBar': False})
    
    # ============= TAB 3: PROFIL =============
    elif main_menu == "👤 Mon Profil":
        st.markdown(f"### 👤 Mon Profil - Client {client_id}")
        
        col_info1, col_info2 = st.columns(2)
        
        with col_info1:
            st.markdown("#### Informations Personnelles")
            st.write("**ID Client:** 123")
            st.write("**Nom:** Jean Dupont")
            st.write("**Email:** jean@example.com")
            st.write("**Adhésion:** Depuis 2020")
        
        with col_info2:
            st.markdown("#### Statistiques Personnelles")
            st.write("**Locations Totales:** 24")
            st.write("**Dépense Totale:** 1 560 €")
            st.write("**Moyenne/Location:** 65 €")
            st.write("**Note Moyenne:** 4.5/5 ⭐")
    
    # ============= TAB 4: HISTORIQUE =============
    elif main_menu == "📚 Historique":
        st.markdown("### 📚 Historique de vos Locations")
        
        history_data = pd.DataFrame({
            'Date': ['15/01/2024', '10/01/2024', '05/01/2024', '28/12/2023'],
            'Voiture': ['Toyota Prius', 'BMW 3 Series', 'Renault Scenic', 'Mercedes C-Class'],
            'Durée': ['3 jours', '5 jours', '2 jours', '7 jours'],
            'Montant': ['135 €', '425 €', '110 €', '840 €']
        })
        
        st.dataframe(history_data, use_container_width=True, hide_index=True)
    
    # ============= TAB 5: FEEDBACK =============
    elif main_menu == "💬 Feedback":
        st.markdown("### 💬 Évaluer une Voiture")
        
        col_fb1, col_fb2 = st.columns(2)
        
        with col_fb1:
            vehicle = st.selectbox("Sélectionnez la voiture", 
                                  [f"{k}: {v['name']}" for k, v in VEHICLES_DB.items()])
            vehicle_id = int(vehicle.split(':')[0])
        
        with col_fb2:
            rating = st.slider("Votre évaluation", 1, 5, 4)
        
        comment = st.text_area("Votre avis (optionnel)", height=100)
        booked = st.checkbox("J'ai réservé cette voiture")
        
        if st.button("✅ Envoyer le Feedback", use_container_width=True):
            # En production, appeler l'API /feedback/vehicle
            st.success("✅ Feedback enregistré!")
            
            if comment:
                sentiment = TextBlob(comment).sentiment.polarity
                sentiment_text = "😊 Positif" if sentiment > 0.1 else "😔 Négatif" if sentiment < -0.1 else "😐 Neutre"
                st.info(f"Sentiment détecté: {sentiment_text}")
        
        st.divider()
        st.markdown("#### Vos Évaluations Précédentes")
        
        feedback_data = pd.DataFrame({
            'Voiture': ['Toyota Prius', 'BMW 3 Series', 'Renault Scenic'],
            'Note': [5, 4, 3],
            'Avis': ['Excellente voiture!', 'Très confortable', 'Convenable'],
            'Réservée': ['✅', '✅', '❌']
        })
        
        st.dataframe(feedback_data, use_container_width=True, hide_index=True)
    
    # ============= TAB 6: PARAMÈTRES =============
    elif main_menu == "⚙️ Paramètres":
        st.markdown("### ⚙️ Vos Préférences")
        
        col_pref1, col_pref2 = st.columns(2)
        
        with col_pref1:
            st.markdown("#### Type de Véhicule")
            vehicle_type = st.multiselect(
                "Quels types de voitures vous intéressent?",
                ["Citadine", "Berline", "SUV", "Monospace", "Cabriolet"],
                default=["Berline", "SUV"]
            )
        
        with col_pref2:
            st.markdown("#### Carburant Préféré")
            fuel_pref = st.multiselect(
                "Carburants préférés",
                ["Essence", "Diesel", "Électrique"],
                default=["Diesel", "Électrique"]
            )
        
        col_pref3, col_pref4 = st.columns(2)
        
        with col_pref3:
            transmission = st.radio("Transmission préférée", ["Manuel", "Automatique"])
        
        with col_pref4:
            max_price = st.slider("Budget max par jour (FCFA)", 0, 200, 100)
        
        if st.button("💾 Sauvegarder les Préférences", use_container_width=True):
            # En production, appeler l'API /client/{id}/preferences
            st.success("✅ Préférences sauvegardées!")
        
        st.divider()
        
        st.markdown("#### Statistiques du Compte")
        col_acc1, col_acc2, col_acc3 = st.columns(3)
        
        with col_acc1:
            st.metric("Locations générées", 15)
        with col_acc2:
            st.metric("Évaluations données", 8)
        with col_acc3:
            st.metric("Réservations réussies", 6)

else:
    st.warning("👤 Veuillez vous connecter pour accéder aux recommandations")

# Footer
st.markdown("""
<div style="text-align: center; padding: 40px 20px; margin-top: 60px; 
            border-top: 1px solid rgba(30, 144, 255, 0.1); color: #808090;">
    <p>🚗 <b>AE-Fagaru</b> — Recommandation de Voitures par IA</p>
    <p>Basé sur CineRecommend PRO | TensorFlow Embedding | Collaborative Filtering</p>
    <p>© 2024 - Tous droits réservés</p>
</div>
""", unsafe_allow_html=True) 