# Vividdesk

Approval Food at Vividdesk is how a Medellin kitchen opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Vividdesk](docs/screenshots/dashboard.svg)

Approval Food is the restaurant desk Vividdesk runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividdesk
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0148`
- Three roles: owner, lead, and floor
- Sample rows that name Vividdesk and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 248 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividdesk uses Approval Food to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0148`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividdesk only.

## Books

### Approval Food

Table `b0148_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Handler** (`handler_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Approval Food record 1 · Mateo Fernandes Vividdesk · Vividdesk · 2852.00
- Approval Food record 2 · Sofia Ibarra Vividdesk · Vividdesk · 2876.00
- Approval Food record 3 · Camila Fernandes Vividdesk · Vividdesk · 2900.00
- Approval Food record 4 · Andre Ibarra Vividdesk · Vividdesk · 2924.00

### Accounts · Approval Food

Table `b0148_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Approval Food party 1 · Lucia Fernandes Vividdesk · Vividdesk · 2863.00
- Approval Food party 2 · Diego Ibarra Vividdesk · Vividdesk · 2887.00
- Approval Food party 3 · Valentina Fernandes Vividdesk · Vividdesk · 2911.00
- Approval Food party 4 · Noah Ibarra Vividdesk · Vividdesk · 2935.00

### Money · Vividdesk

Table `b0148_cash`.

- **Money record** (`money_title`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Approval Food cash 1 · Isabella Fernandes Vividdesk · Vividdesk · 2874.00
- Approval Food cash 2 · Leo Ibarra Vividdesk · Vividdesk · 2898.00
- Approval Food cash 3 · Maya Fernandes Vividdesk · Vividdesk · 2922.00
- Approval Food cash 4 · Owen Ibarra Vividdesk · Vividdesk · 2946.00

### Crew · Medellin

Table `b0148_crew`.

- **Person** (`crew_name`, string)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Approval Food crew 1 · Mateo Fernandes Vividdesk · Vividdesk · 2885.00
- Approval Food crew 2 · Sofia Ibarra Vividdesk · Vividdesk · 2909.00
- Approval Food crew 3 · Camila Fernandes Vividdesk · Vividdesk · 2933.00
- Approval Food crew 4 · Andre Ibarra Vividdesk · Vividdesk · 2957.00

### Suppliers · Approval Food

Table `b0148_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Approval Food supply 1 · Lucia Fernandes Vividdesk · Vividdesk · 2896.00
- Approval Food supply 2 · Diego Ibarra Vividdesk · Vividdesk · 2920.00
- Approval Food supply 3 · Valentina Fernandes Vividdesk · Vividdesk · 2944.00
- Approval Food supply 4 · Noah Ibarra Vividdesk · Vividdesk · 2968.00

### Diary · Vividdesk

Table `b0148_diary`.

- **Owner** (`owner_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Approval Food diary 1 · Isabella Fernandes Vividdesk · Vividdesk · 2907.00
- Approval Food diary 2 · Leo Ibarra Vividdesk · Vividdesk · 2931.00
- Approval Food diary 3 · Maya Fernandes Vividdesk · Vividdesk · 2955.00
- Approval Food diary 4 · Owen Ibarra Vividdesk · Vividdesk · 2979.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividdesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Fernandes Vividdesk | manager@approval-food.test | password | Money, crew, and suppliers |
| Sofia Ibarra Vividdesk | staff@approval-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Food**. The first sample already there is “Approval Food record 1 · Mateo Fernandes Vividdesk · Vividdesk”.
3. The lead checks **Money · Vividdesk** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Approval Food**.
5. The day closes with a line on **Diary · Vividdesk**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividdesk uses it for the desk assistant: draft a reply, summarize **Diary · Vividdesk**, or turn a restaurant note into a customer message in the language of Colombia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Vividdesk uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `VIVI-0148`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Food stay readable in the local script. A post, a knowledge article, or a record title from **Approval Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividdesk in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

