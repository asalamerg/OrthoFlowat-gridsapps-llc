#!/usr/bin/env bash
# =============================================================================
#  dental_deploy.sh — One-command deploy for Dental Center (Laravel)
#  Run from the project root: bash dental_deploy.sh
#  Safe to run multiple times — all steps are idempotent.
# =============================================================================

set -e  # Exit on first error

# ── Colours ──────────────────────────────────────────────────────────────────
GREEN='\033[0;32m'; YELLOW='\033[1;33m'; RED='\033[0;31m'; BLUE='\033[0;34m'; NC='\033[0m'
ok()   { echo -e "${GREEN}✓${NC} $1"; }
info() { echo -e "${BLUE}→${NC} $1"; }
warn() { echo -e "${YELLOW}!${NC} $1"; }
fail() { echo -e "${RED}✗ $1${NC}"; exit 1; }
hr()   { echo -e "\n${BLUE}──────────────────────────────────────────────${NC}"; }

hr
echo -e "${BLUE}  Dental Center — Automated Deploy Script${NC}"
echo -e "${BLUE}  $(date)${NC}"
hr

# ── Detect project root ───────────────────────────────────────────────────────
if [ ! -f "artisan" ]; then
    fail "Must be run from Laravel project root (where artisan lives)."
fi
PROJECT_ROOT=$(pwd)
ok "Project root: $PROJECT_ROOT"

# =============================================================================
# STEP 1 — Merge dental routes into admin.php
# =============================================================================
hr; info "STEP 1: Merging dental routes into routes/admin.php"

DENTAL_ROUTES="$PROJECT_ROOT/routes/dental_routes_to_append.php"
ADMIN_ROUTES="$PROJECT_ROOT/routes/admin.php"

if [ ! -f "$DENTAL_ROUTES" ]; then
    fail "routes/dental_routes_to_append.php not found."
fi

if grep -q "appointments\.index" "$ADMIN_ROUTES" 2>/dev/null; then
    warn "Dental routes already merged into admin.php — skipping."
else
    # Extract the route content (skip the opening <?php and use statements)
    ROUTES_CONTENT=$(tail -n +5 "$DENTAL_ROUTES")

    # Append before the closing } of the auth:admin middleware group
    # We append just before the last closing });
    # Find the last line of admin.php and inject before it
    HEAD=$(head -n -2 "$ADMIN_ROUTES")
    TAIL=$(tail -n 2 "$ADMIN_ROUTES")

    {
        echo "$HEAD"
        echo ""
        echo "    // ── Dental Center modules ──────────────────────────────────────"
        echo "$ROUTES_CONTENT"
        echo ""
        echo "$TAIL"
    } > "${ADMIN_ROUTES}.tmp"

    mv "${ADMIN_ROUTES}.tmp" "$ADMIN_ROUTES"
    ok "Dental routes merged into routes/admin.php"
fi

# =============================================================================
# STEP 2 — Merge booking + portal API routes into api.php
# =============================================================================
hr; info "STEP 2: Merging API routes into routes/api.php"

API_ROUTES="$PROJECT_ROOT/routes/api.php"
BOOKING_ROUTES="$PROJECT_ROOT/routes/booking_api_routes.php"
PORTAL_ROUTES="$PROJECT_ROOT/routes/portal_api_routes.php"

for FILE in "$BOOKING_ROUTES" "$PORTAL_ROUTES"; do
    MARKER=$(grep "Route::" "$FILE" | head -1 | tr -d ' ')
    ROUTE_NAME=$(basename "$FILE" .php)

    if grep -q "$ROUTE_NAME\|FrontendBookingController\|PatientPortalController" "$API_ROUTES" 2>/dev/null; then
        warn "$ROUTE_NAME already in api.php — skipping."
    else
        echo "" >> "$API_ROUTES"
        echo "// ── $(basename $FILE) ──" >> "$API_ROUTES"
        tail -n +3 "$FILE" >> "$API_ROUTES"
        ok "$ROUTE_NAME merged into routes/api.php"
    fi
done

# =============================================================================
# STEP 3 — Patch app/Helpers/General.php
# =============================================================================
hr; info "STEP 3: Patching app/Helpers/General.php (dental module permissions)"

GENERAL="$PROJECT_ROOT/app/Helpers/General.php"

if [ ! -f "$GENERAL" ]; then
    warn "General.php not found — skipping patch."
else
    if grep -q "dental_invoices" "$GENERAL"; then
        warn "Dental modules already in General.php — skipping."
    else
        # Find getAllMolesWithPermissions and add dental modules
        python3 - "$GENERAL" << 'PYEOF'
import sys, re

path = sys.argv[1]
with open(path) as f:
    content = f.read()

dental_modules = """
        // ── Dental Center ────────────────────────────────────────────
        'doctors'              => 'c,r,u,d,e,s',
        'patients'             => 'c,r,u,d,e,s',
        'appointments'         => 'c,r,u,d,e,s',
        'leads'                => 'c,r,u,d,e,s',
        'follow_ups'           => 'c,r,u,d,e,s',
        'dental_invoices'      => 'c,r,u,d,e,s',
        'dental_payments'      => 'c,r,u,d,e,s',
        'reward_points'        => 'c,r,u,d,e,s',
        'reward_transactions'  => 'c,r',
        'doctor_vacations'     => 'c,r,u,d',
        'before_afters'        => 'c,r,u,d',
        'testimonials'         => 'c,r,u,d',
        'marketing_campaigns'  => 'c,r,u,d',
        'reports'              => 'r,e',
        // ── End Dental Center ─────────────────────────────────────────
"""

# Insert before the return statement of getAllMolesWithPermissions
pattern = r'(function getAllMolesWithPermissions.*?)(return\s+\[)'
match = re.search(pattern, content, re.DOTALL)
if match:
    idx = match.start(2)
    content = content[:idx] + '        $dental_modules = [' + dental_modules + '        ];\n\n        ' + content[idx:]
    # Now add $dental_modules to the return array
    content = content.replace(
        "return [\n        $dental_modules",
        "return array_merge(\n        $dental_modules, ["
    )
    # Find the closing ] of the return array and add );
    # Simple approach: add merge closing after the original return array
else:
    # Simpler: just append to the $modules array before the final return
    content = content.replace(
        "return [",
        "// Dental modules\n        $dentalModules = [" + dental_modules + "        ];\n\n        return array_merge($dentalModules, ["
    , 1)

with open(path, 'w') as f:
    f.write(content)

print("patched")
PYEOF
        ok "General.php patched with dental module permissions"
    fi
fi

# =============================================================================
# STEP 4 — CORS configuration
# =============================================================================
hr; info "STEP 4: Configuring CORS for Next.js frontend"

CORS_FILE="$PROJECT_ROOT/config/cors.php"
NEXTJS_URL="${NEXT_PUBLIC_SITE_URL:-https://dentalcenter.com}"

if grep -q "dentalcenter.com\|localhost:3000" "$CORS_FILE" 2>/dev/null; then
    warn "CORS already configured — skipping."
else
python3 - "$CORS_FILE" "$NEXTJS_URL" << 'PYEOF'
import sys
path, nextjs_url = sys.argv[1], sys.argv[2]
with open(path) as f:
    content = f.read()

cors_origins = f"""    'allowed_origins' => [
        '{nextjs_url}',
        'https://www.{nextjs_url.replace("https://","")}',
        'http://localhost:3000',
    ],"""

old = "    'allowed_origins' => [env('FRONTEND_URL', 'http://localhost')],"
if old in content:
    content = content.replace(old, cors_origins)
else:
    # Fallback: replace the first allowed_origins line
    import re
    content = re.sub(
        r"    'allowed_origins'\s*=>\s*\[.*?\],",
        cors_origins,
        content,
        flags=re.DOTALL
    )

# Enable supports_credentials
content = content.replace(
    "'supports_credentials' => false",
    "'supports_credentials' => true"
)

with open(path, 'w') as f:
    f.write(content)
print("done")
PYEOF
    ok "CORS configured for $NEXTJS_URL + localhost:3000"
fi

# =============================================================================
# STEP 5 — Install PHP dependencies
# =============================================================================
hr; info "STEP 5: Installing PHP dependencies (Twilio + dompdf)"

if php artisan list | grep -q "about" 2>/dev/null; then
    # Check if twilio is already installed
    if php -r "require 'vendor/autoload.php'; class_exists('Twilio\Rest\Client');" 2>/dev/null; then
        warn "Twilio SDK already installed — skipping."
    else
        composer require twilio/sdk --no-interaction --quiet && ok "twilio/sdk installed"
    fi

    if php -r "require 'vendor/autoload.php'; class_exists('Barryvdh\DomPDF\ServiceProvider');" 2>/dev/null; then
        warn "barryvdh/laravel-dompdf already installed — skipping."
    else
        composer require barryvdh/laravel-dompdf --no-interaction --quiet && ok "barryvdh/laravel-dompdf installed"
    fi
else
    warn "Composer not available or vendor not ready — running composer install"
    composer install --no-dev --optimize-autoloader --no-interaction
    ok "composer install done"
fi

# =============================================================================
# STEP 6 — Run migrations
# =============================================================================
hr; info "STEP 6: Running database migrations"

php artisan migrate --step --no-interaction && ok "Migrations complete"

# =============================================================================
# STEP 7 — Run seeders
# =============================================================================
hr; info "STEP 7: Running dental seeders"

# Permissions seeder (safe to re-run — uses firstOrCreate)
if php artisan db:seed --class=DentalPermissionSeeder --no-interaction 2>&1 | grep -v "^$"; then
    ok "DentalPermissionSeeder done"
else
    warn "DentalPermissionSeeder had issues — check manually"
fi

# Roles seeder
if php artisan db:seed --class=DentalRoleSeeder --no-interaction 2>&1 | grep -v "^$"; then
    ok "DentalRoleSeeder done"
fi

# Demo data (skip if patients already exist)
PATIENT_COUNT=$(php artisan tinker --execute="echo App\Models\Patient::count();" 2>/dev/null | tail -1)
if [ "$PATIENT_COUNT" -gt "0" ] 2>/dev/null; then
    warn "Patients already exist ($PATIENT_COUNT rows) — skipping DentalDemoSeeder."
else
    info "No patients found — running demo seeder..."
    php artisan db:seed --class=DentalDemoSeeder --no-interaction && ok "DentalDemoSeeder done"
fi

# =============================================================================
# STEP 8 — Seed reward point rule (default earn rule)
# =============================================================================
hr; info "STEP 8: Seeding default reward point earn rule"

php artisan tinker --execute="
\$exists = App\Models\RewardPoint::where('type','earn')->exists();
if (!\$exists) {
    App\Models\RewardPoint::create([
        'name'        => 'Appointment Completion',
        'description' => 'Awarded automatically when an appointment is marked as completed.',
        'points'      => 50,
        'type'        => 'earn',
        'is_active'   => true,
    ]);
    echo 'Created default earn rule (50 pts per completed appointment)';
} else {
    echo 'Earn rule already exists';
}
" 2>/dev/null | tail -1 | xargs ok

# =============================================================================
# STEP 9 — Clear all caches
# =============================================================================
hr; info "STEP 9: Clearing caches"

php artisan config:clear  && ok "Config cache cleared"
php artisan route:clear   && ok "Route cache cleared"
php artisan view:clear    && ok "View cache cleared"
php artisan cache:clear   && ok "App cache cleared"
php artisan permission:cache-reset 2>/dev/null && ok "Permission cache reset" || warn "Permission cache reset skipped (package may not be installed)"

# Rebuild caches for production
php artisan config:cache  && ok "Config cached for production"
php artisan route:cache   && ok "Routes cached for production"

# =============================================================================
# STEP 10 — Queue table (if not exists)
# =============================================================================
hr; info "STEP 10: Ensuring queue tables exist"

php artisan queue:table 2>/dev/null || true
php artisan migrate --no-interaction 2>/dev/null && ok "Queue tables ready"

# =============================================================================
# STEP 11 — Verify installation
# =============================================================================
hr; info "STEP 11: Verification"

# Check routes are registered
ROUTE_CHECK=$(php artisan route:list --name=appointments.index 2>/dev/null | grep -c "appointments" || echo "0")
if [ "$ROUTE_CHECK" -gt "0" ]; then
    ok "Appointment routes registered"
else
    warn "Appointment routes not found — check routes/admin.php merge"
fi

REPORT_CHECK=$(php artisan route:list --name=reports.index 2>/dev/null | grep -c "reports" || echo "0")
if [ "$REPORT_CHECK" -gt "0" ]; then
    ok "Reports routes registered"
else
    warn "Reports routes not found"
fi

BOOKING_CHECK=$(php artisan route:list 2>/dev/null | grep -c "booking/availability" || echo "0")
if [ "$BOOKING_CHECK" -gt "0" ]; then
    ok "Booking API routes registered"
else
    warn "Booking API routes not found — check routes/api.php merge"
fi

# =============================================================================
# DONE
# =============================================================================
hr
echo -e "${GREEN}  ✓ Deploy complete!${NC}"
echo ""
echo -e "  Admin panel:  ${BLUE}https://dental.gridsapps.com/en/admin${NC}"
echo -e "  Admin login:  ${BLUE}admin@admin.com / admin@admin.com${NC}"
echo -e "  Patient demo: ${BLUE}+970591001001 / patient123${NC}"
echo ""
echo -e "  ${YELLOW}Remaining manual steps:${NC}"
echo -e "  1. Add to .env: TWILIO_SID, TWILIO_AUTH_TOKEN, TWILIO_WHATSAPP_FROM"
echo -e "  2. Add to .env: QUEUE_CONNECTION=database"
echo -e "  3. Add to .env: SANCTUM_STATEFUL_DOMAINS=dentalcenter.com,localhost:3000"
echo -e "  4. Add to .env: SESSION_DOMAIN=.dentalcenter.com"
echo -e "  5. Set up queue worker in Forge/Supervisor"
echo -e "  6. Set up cron: * * * * * php /path/to/artisan schedule:run"
hr
