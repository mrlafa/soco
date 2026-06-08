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
- AI Receptionist MVP module for 24/7 phone answering, call summaries, notifications, scheduling, chat, billing, and admin operations
- AakashTel-inspired cloud telephony module with IVR, extensions, voicemail, 3-way calling, transfers, voice/SMS/WhatsApp campaigns, smart dialer, click-to-call foundations, customer details, call notes, call tags, notifications, personalized message templates, and call analytics pages

## Cloud Telephony Module

The cloud telephony module adds AakashTel-style product coverage while keeping the implementation inside Nuvek's SaaS architecture:

- Product catalog: IVR Solution, Bulk Voice Calling, On-Premises Office IVR, Bulk SMS/API, WhatsApp Business API Gateway, Call Reporting and Analytics
- Solution categories: company-wide, customer support, IT/operations, sales, education, financial services, professional services, software/tech, remote teams, business phone systems, and business sizes
- Backend tables: workspaces, phone numbers, IVR menus/options, extensions, voicemail boxes, campaigns, contacts, campaign contacts, call notes, call tags, message templates, and notification rules
- API routes: `/api/telephony/catalog`, `/api/telephony/dashboard`, `/api/telephony/workspaces`, `/api/telephony/ivr-menus`, `/api/telephony/extensions`, `/api/telephony/campaigns`, `/api/telephony/contacts`, `/api/telephony/call-notes`, `/api/telephony/message-templates`, `/api/telephony/notification-rules`
- Frontend pages: `/cloud-telephony`, `/ivr`, `/campaigns`, `/contacts`, `/call-analytics`, `/telephony-settings`

## AI Receptionist Architecture

The AI Receptionist feature is split into:

- Laravel API: persistence, auth-protected API routes, Twilio/Stripe webhooks, OpenAI call analysis, notification dispatch, RBAC admin endpoints
- Next.js App Router frontend in `ai-receptionist-frontend/`: landing page, auth screens, onboarding, dashboard, call history, receptionist settings, scheduling, website chat, billing, privacy, and admin UI
- Twilio Voice: incoming call, call status, recording, and transcript webhooks
- OpenAI: receptionist prompt generation and post-call call analysis
- Resend: email call summaries
- Stripe: trial checkout, portal, and webhook entry points

### AI Receptionist API Routes

Laravel routes are defined in `routes/api.php`:

- `POST /api/business/create`
- `POST /api/business/update`
- `GET /api/business/{id}`
- `POST /api/receptionist/create`
- `POST /api/receptionist/update`
- `POST /api/receptionist/test`
- `GET /api/calls`
- `GET /api/calls/{id}`
- `POST /api/twilio/incoming-call`
- `POST /api/twilio/call-status`
- `POST /api/twilio/recording`
- `POST /api/twilio/transcript`
- `POST /api/notifications/send-email-summary`
- `POST /api/notifications/send-sms`
- `POST /api/appointments/create`
- `POST /api/appointments/update`
- `POST /api/calendar/connect`
- `GET /api/chat/widget`
- `POST /api/chat/message`
- `POST /api/stripe/checkout`
- `POST /api/stripe/webhook`
- `POST /api/stripe/portal`
- `GET /api/admin/users`
- `GET /api/admin/calls`
- `GET /api/admin/subscriptions`
- `GET /api/admin/system-health`

The Next.js frontend also exposes matching `app/api/**/route.ts` proxy handlers.

### AI Phone Flow

1. Incoming call reaches `POST /api/twilio/incoming-call`.
2. Twilio signature middleware verifies the webhook outside local development.
3. Laravel finds the business by Twilio phone number and creates an `ai_call_logs` record.
4. TwiML greets the caller and gathers speech.
5. Transcript webhook appends caller speech.
6. OpenAI summarizes the call, detects intent, scores the lead, extracts action items, and suggests follow-up.
7. Email/SMS notifications are sent.
8. Appointment data can be created through `/api/appointments/create`.

### AI Receptionist Frontend

```bash
cd ai-receptionist-frontend
npm install
npm run dev
```

Set `NEXT_PUBLIC_API_URL` to your Laravel API base URL, for example:

```env
NEXT_PUBLIC_API_URL=https://api.example.com/api
NEXT_PUBLIC_APP_URL=https://app.example.com
```

### Deployment Notes

- Deploy Laravel behind HTTPS with queue workers and scheduler enabled.
- Deploy Next.js separately on Vercel, Node hosting, or a container platform.
- Point Twilio webhooks to the Laravel `/api/twilio/*` endpoints.
- Point Stripe webhook to `/api/stripe/webhook`.
- Configure Resend and Twilio credentials only in environment variables.
- Set `SESSION_SECURE_COOKIE=true` in production.
- Assign admin users by setting `users.role = admin`.

### Testing Checklist

- Sign up, verify email, and complete onboarding.
- Create a business and receptionist profile.
- Add FAQs, services, pricing, hours, and escalation rules.
- Confirm `/api/receptionist/test` returns a business-specific prompt.
- Configure a Twilio number and call forwarding.
- Place a test inbound call.
- Verify call log, transcript, summary, intent, lead score, and notification status.
- Test SMS and email summary delivery.
- Create, reschedule, and cancel an appointment.
- Embed `public/widget.js` and submit a website chat message.
- Start Stripe checkout and confirm 30-day trial metadata.
- Confirm admin APIs reject non-admin users.
- Confirm Twilio and Stripe signatures reject invalid production webhooks.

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
