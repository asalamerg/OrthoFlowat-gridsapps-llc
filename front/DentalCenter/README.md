# Dental Center — Next.js Frontend

Phase 2 frontend for the Dental Center management system.
Connects to the Laravel backend API at `dental.gridsapps.com`.

## Tech Stack

- **Framework**: Next.js 14 (App Router)
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **i18n**: next-intl (English default, Arabic at `/ar/*`)
- **State**: React Query (server state) + Context (auth)
- **Animation**: Framer Motion
- **Auth**: Laravel Sanctum tokens stored in cookies

## Quick Start

```bash
# 1. Install dependencies
npm install

# 2. Configure environment
cp .env.example .env.local
# Edit NEXT_PUBLIC_API_URL to point to your Laravel API

# 3. Run development server
npm run dev
# → http://localhost:3000
```

## Pages

| Route | Description |
|---|---|
| `/` | Home page |
| `/services` | Services listing with category filter |
| `/services/[slug]` | Service detail |
| `/doctors` | Doctors listing |
| `/doctors/[slug]` | Doctor profile |
| `/blog` | Blog listing |
| `/blog/[id]` | Blog article |
| `/about` | About the clinic |
| `/contact` | Contact form |
| `/before-after` | Before & After gallery |
| `/booking` | 5-step booking wizard |
| `/patient-portal` | Login / Register |
| `/patient-portal/dashboard` | Patient dashboard |
| `/patient-portal/appointments` | My appointments |
| `/patient-portal/invoices` | My invoices + PDF download |
| `/patient-portal/rewards` | Reward points |

All pages available in Arabic at `/ar/*`.

## Environment Variables

```env
NEXT_PUBLIC_API_URL=https://dental.gridsapps.com/api/v1
NEXT_PUBLIC_STORAGE_URL=https://dental.gridsapps.com/storage
NEXT_PUBLIC_SITE_URL=https://dentalcenter.com
```

## Deployment

### Vercel (recommended)
```bash
npm i -g vercel
vercel --prod
```

### Self-hosted (PM2)
```bash
npm run build
pm2 start npm --name "dental-center-web" -- start
```

### Docker
```dockerfile
FROM node:20-alpine
WORKDIR /app
COPY package*.json ./
RUN npm ci --only=production
COPY . .
RUN npm run build
EXPOSE 3000
CMD ["npm", "start"]
```

## CORS Setup (Laravel)

In `config/cors.php` on the Laravel side:
```php
'allowed_origins' => ['https://dentalcenter.com', 'http://localhost:3000'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
'supports_credentials' => true,
```

## Project Structure

```
src/
  app/
    [locale]/          ← All pages (EN default, AR at /ar/)
      page.tsx         ← Home
      booking/         ← Booking wizard
      services/        ← Services + detail
      doctors/         ← Doctors + profile
      blog/            ← Blog + article
      about/
      contact/
      before-after/
      patient-portal/  ← Auth + dashboard + appointments + invoices + rewards
    layout.tsx
    sitemap.ts
    robots.ts
  components/
    layout/            ← Header, Footer, FloatingWidgets, PublicLayout
    sections/          ← Hero, Services, Doctors, Testimonials, BeforeAfter, Blog, CTA
    booking/           ← BookingWizard
    portal/            ← PortalLayout, PatientAuthPage
  lib/
    api.ts             ← All Laravel API endpoints
    auth-context.tsx   ← Patient auth (Sanctum)
    utils.ts           ← cn, formatCurrency, formatDate, imageUrl, etc.
  types/
    index.ts           ← All TypeScript interfaces
  styles/
    globals.css
  i18n.ts
  middleware.ts
messages/
  en.json              ← English translations
  ar.json              ← Arabic translations
```
