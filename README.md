# Brightline

For transport in Bangkok, Brightline uses Shipment Tracker instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Brightline](docs/screenshots/dashboard.svg)

Shipment Tracker is the transport desk Brightline runs in Bangkok, Thailand. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in THB. Tax is seeded as VAT at 7%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightline
- Admin at `/admin` with a dashboard that counts every book in THB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0456`
- Three roles: owner, lead, and floor
- Sample rows that name Brightline and are not the rows of another app
- Chat on the public site
- Thailand profile: THB, VAT 7%, timezone Asia/Bangkok, locale th_TH, address 556 Sukhumvit
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightline uses Shipment Tracker to keep the day's work in Bangkok: the main record, the people who pay, the money in THB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0456`

This copy is seeded for Thailand (THB, VAT 7%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightline only.

## Books

### Shipment Tracker

Table `b0456_record`.

- **Waybill** (`waybill_no`, string)
- **Consignee** (`consignee`, string)
- **Departed** (`departed_at`, datetime)
- **Lane** (`lane_name`, string)
- **Delivered** (`delivered`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Shipment Tracker record 1 · Hana Suzuki Brightline · Brightline · 3904.00
- Shipment Tracker record 2 · Kenji Sato Brightline · Brightline · 3928.00
- Shipment Tracker record 3 · Mei Suzuki Brightline · Brightline · 3952.00
- Shipment Tracker record 4 · Sora Sato Brightline · Brightline · 3976.00

### Accounts · Shipment Tracker

Table `b0456_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Shipment Tracker party 1 · Minh Suzuki Brightline · Brightline · 3915.00
- Shipment Tracker party 2 · Aya Sato Brightline · Brightline · 3939.00
- Shipment Tracker party 3 · Wei Suzuki Brightline · Brightline · 3963.00
- Shipment Tracker party 4 · Haruto Sato Brightline · Brightline · 3987.00

### Money · Brightline

Table `b0456_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Shipment Tracker cash 1 · Linh Suzuki Brightline · Brightline · 3926.00
- Shipment Tracker cash 2 · Jiwoo Sato Brightline · Brightline · 3950.00
- Shipment Tracker cash 3 · An Suzuki Brightline · Brightline · 3974.00
- Shipment Tracker cash 4 · Riku Sato Brightline · Brightline · 3998.00

### Crew · Bangkok

Table `b0456_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Shipment Tracker crew 1 · Hana Suzuki Brightline · Brightline · 3937.00
- Shipment Tracker crew 2 · Kenji Sato Brightline · Brightline · 3961.00
- Shipment Tracker crew 3 · Mei Suzuki Brightline · Brightline · 3985.00
- Shipment Tracker crew 4 · Sora Sato Brightline · Brightline · 4009.00

### Suppliers · Shipment Tracker

Table `b0456_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Shipment Tracker supply 1 · Minh Suzuki Brightline · Brightline · 3948.00
- Shipment Tracker supply 2 · Aya Sato Brightline · Brightline · 3972.00
- Shipment Tracker supply 3 · Wei Suzuki Brightline · Brightline · 3996.00
- Shipment Tracker supply 4 · Haruto Sato Brightline · Brightline · 4020.00

### Diary · Brightline

Table `b0456_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Shipment Tracker diary 1 · Linh Suzuki Brightline · Brightline · 3959.00
- Shipment Tracker diary 2 · Jiwoo Sato Brightline · Brightline · 3983.00
- Shipment Tracker diary 3 · An Suzuki Brightline · Brightline · 4007.00
- Shipment Tracker diary 4 · Riku Sato Brightline · Brightline · 4031.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightline Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Brightline | manager@shipment-tracker.test | password | Money, crew, and suppliers |
| Kenji Sato Brightline | staff@shipment-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Shipment Tracker**. The first sample already there is “Shipment Tracker record 1 · Hana Suzuki Brightline · Brightline”.
3. The lead checks **Money · Brightline** and marks what was paid.
4. Crew changes go on **Crew · Bangkok**. Supplier changes go on **Suppliers · Shipment Tracker**.
5. The day closes with a line on **Diary · Brightline**.
6. Settings is where the owner changes the logo, the Thailand tax, or the THB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightline uses it for the desk assistant: draft a reply, summarize **Diary · Brightline**, or turn a transport note into a customer message in the language of Thailand.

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

Brightline uses it when a THB document has to print in the script Bangkok actually uses. An invoice prefix `BRIG-0456`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Shipment Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Shipment Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightline in Bangkok
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in THB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Thailand and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

