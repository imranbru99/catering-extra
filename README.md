# Grovehall

Grovehall keeps Catering Extra on one screen so a local business team in Sao Paulo can see jobs, stock, and cash together.

![Dashboard of Grovehall](docs/screenshots/dashboard.svg)

Catering Extra is the local business desk Grovehall runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovehall
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0883`
- Three roles: owner, lead, and floor
- Sample rows that name Grovehall and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 983 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovehall uses Catering Extra to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0883`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovehall only.

## Books

### Catering Extra

Table `b0883_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Catering Extra record 1 · Mateo Ibarra Grovehall · Grovehall · 2417.00
- Catering Extra record 2 · Sofia Fernandes Grovehall · Grovehall · 2441.00
- Catering Extra record 3 · Camila Ibarra Grovehall · Grovehall · 2465.00
- Catering Extra record 4 · Andre Fernandes Grovehall · Grovehall · 2489.00

### Accounts · Catering Extra

Table `b0883_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)

Sample rows already loaded:

- Catering Extra party 1 · Lucia Ibarra Grovehall · Grovehall · 2428.00
- Catering Extra party 2 · Diego Fernandes Grovehall · Grovehall · 2452.00
- Catering Extra party 3 · Valentina Ibarra Grovehall · Grovehall · 2476.00
- Catering Extra party 4 · Noah Fernandes Grovehall · Grovehall · 2500.00

### Money · Grovehall

Table `b0883_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Catering Extra cash 1 · Isabella Ibarra Grovehall · Grovehall · 2439.00
- Catering Extra cash 2 · Leo Fernandes Grovehall · Grovehall · 2463.00
- Catering Extra cash 3 · Maya Ibarra Grovehall · Grovehall · 2487.00
- Catering Extra cash 4 · Owen Fernandes Grovehall · Grovehall · 2511.00

### Crew · Sao Paulo

Table `b0883_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Catering Extra crew 1 · Mateo Ibarra Grovehall · Grovehall · 2450.00
- Catering Extra crew 2 · Sofia Fernandes Grovehall · Grovehall · 2474.00
- Catering Extra crew 3 · Camila Ibarra Grovehall · Grovehall · 2498.00
- Catering Extra crew 4 · Andre Fernandes Grovehall · Grovehall · 2522.00

### Suppliers · Catering Extra

Table `b0883_supply`.

- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Last cost** (`last_cost`, decimal)

Sample rows already loaded:

- Catering Extra supply 1 · Lucia Ibarra Grovehall · Grovehall · 2461.00
- Catering Extra supply 2 · Diego Fernandes Grovehall · Grovehall · 2485.00
- Catering Extra supply 3 · Valentina Ibarra Grovehall · Grovehall · 2509.00
- Catering Extra supply 4 · Noah Fernandes Grovehall · Grovehall · 2533.00

### Diary · Grovehall

Table `b0883_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Catering Extra diary 1 · Isabella Ibarra Grovehall · Grovehall · 2472.00
- Catering Extra diary 2 · Leo Fernandes Grovehall · Grovehall · 2496.00
- Catering Extra diary 3 · Maya Ibarra Grovehall · Grovehall · 2520.00
- Catering Extra diary 4 · Owen Fernandes Grovehall · Grovehall · 2544.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovehall Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Ibarra Grovehall | manager@catering-extra.test | password | Money, crew, and suppliers |
| Sofia Fernandes Grovehall | staff@catering-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Catering Extra**. The first sample already there is “Catering Extra record 1 · Mateo Ibarra Grovehall · Grovehall”.
3. The lead checks **Money · Grovehall** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Catering Extra**.
5. The day closes with a line on **Diary · Grovehall**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovehall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovehall uses it for the desk assistant: draft a reply, summarize **Diary · Grovehall**, or turn a local business note into a customer message in the language of Brazil.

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

Grovehall uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `GROV-0883`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Catering Extra stay readable in the local script. A post, a knowledge article, or a record title from **Catering Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovehall in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

