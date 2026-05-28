# Nuvek Social AI

Nuvek Social AI is a Laravel 13 application for Nuvek's AI-powered social media operations. It combines brand management, campaign planning, AI post generation, lead tracking, analytics, a FullCalendar content calendar, and Restream.io-style live broadcast destination management.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8+
- Node.js and npm
- Laravel queue worker support

## Installation

```bash
git clone <repository-url> nuvek-social-ai
cd nuvek-social-ai
composer install
cp .env.example .env
php artisan key:generate
npm install
php artisan migrate
npm run build
php artisan serve
```

Run workers and the scheduler in production:

```bash
php artisan queue:work --tries=3
php artisan schedule:work
```

## Environment Variables

```env
APP_NAME="Nuvek Social AI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nuvek_social_ai
DB_USERNAME=
DB_PASSWORD=

OPENAI_API_KEY=
QUEUE_CONNECTION=database
SESSION_SECURE_COOKIE=true
LOG_CHANNEL=daily
```

## Feature List

- Brand CRM with tone, service, audience, color, website, and social profiles
- Campaign planning with lifecycle statuses
- Social post workflow with draft, review, approval, scheduling, publishing, and analytics fields
- AI Generator using Laravel HTTP Client and OpenAI `gpt-4o`
- AI response validation before saving generated posts
- Lead tracking by source platform, interest, budget, timeline, and status
- Analytics dashboard powered by Chart.js
- FullCalendar content calendar for scheduled posts and upcoming streams
- Stream destinations for YouTube, Facebook, Twitch, LinkedIn, Twitter/X, and custom RTMP
- Encrypted RTMP URLs and stream keys via Laravel encrypted casts
- Live stream sessions with multiple destinations, Go Live, End Stream, per-destination status badges, and OBS setup instructions

## Security Notes

- All application routes are grouped behind `auth` and `verified` middleware.
- Forms include CSRF tokens.
- AI generation is rate limited to 10 requests per minute per user.
- Login is rate limited to 5 attempts per minute.
- Policies enforce per-user ownership of brands and brand-owned resources.
- Form Request classes validate every store/update/generate operation.
- Stream destination secrets are encrypted at rest.
- The OpenAI key is read from `config('services.openai.api_key')` and must stay in `.env`.
- User input is sanitized before being placed into OpenAI prompts.
- OpenAI JSON is decoded and validated before use.
- AI attempts and stream start/stop events are written to the daily log channel.
- CSP and other security headers are applied through `SecurityHeaders` middleware.
- Uploaded logos are restricted by MIME type and size.

## Operational Checks

```bash
php artisan migrate
php artisan route:list
php artisan queue:table
php artisan migrate
```

Use HTTPS in production and keep `SESSION_SECURE_COOKIE=true`.
