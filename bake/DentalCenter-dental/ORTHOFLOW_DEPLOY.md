# OrthoFlow API — Production deploy

The Doctor dashboard calls:

```
GET /api/v1/orthoflow/clinical
GET /api/v1/orthoflow/bootstrap
```

If you see **404**, the production Laravel app does not include the OrthoFlow routes yet.

## Quick test

```bash
curl -s -o /dev/null -w "%{http_code}\n" https://dental.gridsapps.com/api/v1/orthoflow/clinical
# Expected after deploy: 200
```

## Files to deploy

Copy from this repo (or `git pull` on the server):

| File | Purpose |
|------|---------|
| `routes/orthoflow_routes.php` | Route definitions |
| `routes/api.php` | Must contain `require __DIR__ . '/orthoflow_routes.php';` inside the `v1` group |
| `app/Http/Controllers/API/OrthoFlowClinicalController.php` | Clinical overview |
| `app/Http/Controllers/API/OrthoFlowController.php` | Bootstrap payload |

## Server commands

```bash
cd /path/to/DentalCenter-dental

git pull origin main   # or upload files manually

composer install --no-dev --optimize-autoloader

php artisan route:clear
php artisan config:clear
php artisan cache:clear

# Optional demo data for booking / appointments
php artisan db:seed --class=OrthoFlowDemoSeeder
```

## CORS (frontend on another domain)

In `.env` on the server:

```env
CORS_ALLOWED_ORIGINS=http://localhost:3000,https://your-frontend-domain.com
```

Then:

```bash
php artisan config:clear
```

## Verify

```bash
curl https://dental.gridsapps.com/api/v1/orthoflow/clinical | jq .
```

You should receive JSON with `kpis`, `bars`, `today_schedule`, etc.
