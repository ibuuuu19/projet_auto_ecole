import json
import sys
from fpdf import FPDF
from datetime import datetime

# Récupération du payload envoyé par Laravel
payload = json.loads(sys.argv[1])

pdf = FPDF()
pdf.set_auto_page_break(auto=True, margin=15)
pdf.add_page()

pdf.set_font("Arial", "B", 14)
pdf.cell(0, 10, "CONTRAT DE LOCATION", ln=True, align="C")

pdf.ln(10)

pdf.set_font("Arial", "", 11)

def row(label, value):
    pdf.cell(60, 8, label, border=1)
    pdf.cell(0, 8, str(value), border=1, ln=True)

row("Client", payload["nom"])
row("Email", payload["email"])
row("Voiture", payload["voiture"])
row("Type contrat", payload["type_contrat"])
row("Date début", payload["date_debut"])
row("Date fin", payload["date_fin"])
row("Durée", f"{payload['jours']} jours")
row("Tarif journalier", f"{payload['tarif_journalier']} FCFA")
row("Montant total", f"{payload['montant_total']} FCFA")

pdf.ln(15)
pdf.cell(0, 10, "Signature Client: ____________________", ln=True)
pdf.cell(0, 10, "Signature Agence: ____________________", ln=True)

# Nom du fichier dynamique
filename = f"contrat_{payload['nom'].replace(' ', '_')}_{datetime.now().strftime('%Y%m%d%H%M')}.pdf"
output_path = f"storage/app/contracts/{filename}"

pdf.output(output_path)

print(output_path)

