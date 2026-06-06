# OrthoFlowat-gridsapps-llc

Dental Center platform — OrthoFlow patient portal integrated with the main website.

## Structure

- `front/DentalCenter` — Next.js frontend (Dental Center + OrthoFlow)
- `bake/DentalCenter-dental` — Laravel backend API

## Setup

### Frontend

```bash
cd front/DentalCenter
npm install
npm run dev
```

### Backend

```bash
cd bake/DentalCenter-dental
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
