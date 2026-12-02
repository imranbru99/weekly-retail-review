# Civicworks

Weekly Retail Review at Civicworks is how a Oslo shop opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Civicworks](docs/screenshots/dashboard.svg)

Weekly Retail Review is the retail desk Civicworks runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicworks
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0068`
- Three roles: owner, lead, and floor
- Sample rows that name Civicworks and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 168 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicworks uses Weekly Retail Review to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0068`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicworks only.

## Books

### Weekly Retail Review

Table `b0068_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Balance** (`balance_due`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Weekly Retail Review record 1 · Elena Lind Civicworks · Civicworks · 1332.00
- Weekly Retail Review record 2 · Jonas Keller Civicworks · Civicworks · 1356.00
- Weekly Retail Review record 3 · Ines Lind Civicworks · Civicworks · 1380.00
- Weekly Retail Review record 4 · Hugo Keller Civicworks · Civicworks · 1404.00

### Accounts · Weekly Retail Review

Table `b0068_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Weekly Retail Review party 1 · Greta Lind Civicworks · Civicworks · 1343.00
- Weekly Retail Review party 2 · Luca Keller Civicworks · Civicworks · 1367.00
- Weekly Retail Review party 3 · Freya Lind Civicworks · Civicworks · 1391.00
- Weekly Retail Review party 4 · Mateo Keller Civicworks · Civicworks · 1415.00

### Money · Civicworks

Table `b0068_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Weekly Retail Review cash 1 · Clara Lind Civicworks · Civicworks · 1354.00
- Weekly Retail Review cash 2 · Soren Keller Civicworks · Civicworks · 1378.00
- Weekly Retail Review cash 3 · Petra Lind Civicworks · Civicworks · 1402.00
- Weekly Retail Review cash 4 · Nolan Keller Civicworks · Civicworks · 1426.00

### Crew · Oslo

Table `b0068_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Weekly Retail Review crew 1 · Elena Lind Civicworks · Civicworks · 1365.00
- Weekly Retail Review crew 2 · Jonas Keller Civicworks · Civicworks · 1389.00
- Weekly Retail Review crew 3 · Ines Lind Civicworks · Civicworks · 1413.00
- Weekly Retail Review crew 4 · Hugo Keller Civicworks · Civicworks · 1437.00

### Suppliers · Weekly Retail Review

Table `b0068_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Weekly Retail Review supply 1 · Greta Lind Civicworks · Civicworks · 1376.00
- Weekly Retail Review supply 2 · Luca Keller Civicworks · Civicworks · 1400.00
- Weekly Retail Review supply 3 · Freya Lind Civicworks · Civicworks · 1424.00
- Weekly Retail Review supply 4 · Mateo Keller Civicworks · Civicworks · 1448.00

### Diary · Civicworks

Table `b0068_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Weekly Retail Review diary 1 · Clara Lind Civicworks · Civicworks · 1387.00
- Weekly Retail Review diary 2 · Soren Keller Civicworks · Civicworks · 1411.00
- Weekly Retail Review diary 3 · Petra Lind Civicworks · Civicworks · 1435.00
- Weekly Retail Review diary 4 · Nolan Keller Civicworks · Civicworks · 1459.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Civicworks | manager@weekly-retail-review.test | password | Money, crew, and suppliers |
| Jonas Keller Civicworks | staff@weekly-retail-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Retail Review**. The first sample already there is “Weekly Retail Review record 1 · Elena Lind Civicworks · Civicworks”.
3. The lead checks **Money · Civicworks** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Weekly Retail Review**.
5. The day closes with a line on **Diary · Civicworks**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicworks uses it for the desk assistant: draft a reply, summarize **Diary · Civicworks**, or turn a retail note into a customer message in the language of Norway.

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

Civicworks uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `CIVI-0068`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Retail Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Retail Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicworks in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

