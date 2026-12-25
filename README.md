# projet_auto_ecole

Application de gestion d'auto-école (Laravel + Python/Django/ML).

## Structure
- `backend/` — API et interface Laravel (PHP)
- `python_app/` — services Python (Django, FastAPI, modèles ML)
- `cours_code_AE_fagaru/`, `exercice_code_ae_fagaru/`, `reponses_series/` — contenus pédagogiques

## Installation
### Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run dev
php artisan serve
