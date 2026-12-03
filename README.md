# Driftgate

Accra is where Driftgate put Professional Control Panel. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Driftgate](docs/screenshots/dashboard.svg)

Professional Control Panel is the professional services desk Driftgate runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftgate
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0630`
- Three roles: owner, lead, and floor
- Sample rows that name Driftgate and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 730 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftgate uses Professional Control Panel to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0630`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftgate only.

## Books

### Professional Control Panel

Table `b0630_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Professional Control Panel record 1 · Amara Boateng Driftgate · Driftgate · 2410.00
- Professional Control Panel record 2 · Chika Osei Driftgate · Driftgate · 2434.00
- Professional Control Panel record 3 · Kwame Boateng Driftgate · Driftgate · 2458.00
- Professional Control Panel record 4 · Amina Osei Driftgate · Driftgate · 2482.00

### Accounts · Professional Control Panel

Table `b0630_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Professional Control Panel party 1 · Jelani Boateng Driftgate · Driftgate · 2421.00
- Professional Control Panel party 2 · Zuri Osei Driftgate · Driftgate · 2445.00
- Professional Control Panel party 3 · Kofi Boateng Driftgate · Driftgate · 2469.00
- Professional Control Panel party 4 · Ayo Osei Driftgate · Driftgate · 2493.00

### Money · Driftgate

Table `b0630_cash`.

- **Money record** (`money_title`, string)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Control Panel cash 1 · Imani Boateng Driftgate · Driftgate · 2432.00
- Professional Control Panel cash 2 · Thabo Osei Driftgate · Driftgate · 2456.00
- Professional Control Panel cash 3 · Nia Boateng Driftgate · Driftgate · 2480.00
- Professional Control Panel cash 4 · Sefu Osei Driftgate · Driftgate · 2504.00

### Crew · Accra

Table `b0630_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Professional Control Panel crew 1 · Amara Boateng Driftgate · Driftgate · 2443.00
- Professional Control Panel crew 2 · Chika Osei Driftgate · Driftgate · 2467.00
- Professional Control Panel crew 3 · Kwame Boateng Driftgate · Driftgate · 2491.00
- Professional Control Panel crew 4 · Amina Osei Driftgate · Driftgate · 2515.00

### Suppliers · Professional Control Panel

Table `b0630_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Professional Control Panel supply 1 · Jelani Boateng Driftgate · Driftgate · 2454.00
- Professional Control Panel supply 2 · Zuri Osei Driftgate · Driftgate · 2478.00
- Professional Control Panel supply 3 · Kofi Boateng Driftgate · Driftgate · 2502.00
- Professional Control Panel supply 4 · Ayo Osei Driftgate · Driftgate · 2526.00

### Diary · Driftgate

Table `b0630_diary`.

- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Control Panel diary 1 · Imani Boateng Driftgate · Driftgate · 2465.00
- Professional Control Panel diary 2 · Thabo Osei Driftgate · Driftgate · 2489.00
- Professional Control Panel diary 3 · Nia Boateng Driftgate · Driftgate · 2513.00
- Professional Control Panel diary 4 · Sefu Osei Driftgate · Driftgate · 2537.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftgate Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Driftgate | manager@professional-control-panel.test | password | Money, crew, and suppliers |
| Chika Osei Driftgate | staff@professional-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Control Panel**. The first sample already there is “Professional Control Panel record 1 · Amara Boateng Driftgate · Driftgate”.
3. The lead checks **Money · Driftgate** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Professional Control Panel**.
5. The day closes with a line on **Diary · Driftgate**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftgate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftgate uses it for the desk assistant: draft a reply, summarize **Diary · Driftgate**, or turn a professional services note into a customer message in the language of Ghana.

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

Driftgate uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `DRIF-0630`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Professional Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftgate in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

