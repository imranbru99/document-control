# Fablehouse

Manila is where Fablehouse put Document Control. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Fablehouse](docs/screenshots/dashboard.svg)

Document Control is the manufacturing desk Fablehouse runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fablehouse
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0182`
- Three roles: owner, lead, and floor
- Sample rows that name Fablehouse and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 282 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fablehouse uses Document Control to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0182`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fablehouse only.

## Books

### Document Control

Table `b0182_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Plant note** (`plant_note`, text)
- **Priority** (`priority_band`, select)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Document Control record 1 · Hana Nguyen Fablehouse · Fablehouse · 3498.00
- Document Control record 2 · Kenji Tran Fablehouse · Fablehouse · 3522.00
- Document Control record 3 · Mei Nguyen Fablehouse · Fablehouse · 3546.00
- Document Control record 4 · Sora Tran Fablehouse · Fablehouse · 3570.00

### Accounts · Document Control

Table `b0182_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Document Control party 1 · Minh Nguyen Fablehouse · Fablehouse · 3509.00
- Document Control party 2 · Aya Tran Fablehouse · Fablehouse · 3533.00
- Document Control party 3 · Wei Nguyen Fablehouse · Fablehouse · 3557.00
- Document Control party 4 · Haruto Tran Fablehouse · Fablehouse · 3581.00

### Money · Fablehouse

Table `b0182_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Document Control cash 1 · Linh Nguyen Fablehouse · Fablehouse · 3520.00
- Document Control cash 2 · Jiwoo Tran Fablehouse · Fablehouse · 3544.00
- Document Control cash 3 · An Nguyen Fablehouse · Fablehouse · 3568.00
- Document Control cash 4 · Riku Tran Fablehouse · Fablehouse · 3592.00

### Crew · Manila

Table `b0182_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Document Control crew 1 · Hana Nguyen Fablehouse · Fablehouse · 3531.00
- Document Control crew 2 · Kenji Tran Fablehouse · Fablehouse · 3555.00
- Document Control crew 3 · Mei Nguyen Fablehouse · Fablehouse · 3579.00
- Document Control crew 4 · Sora Tran Fablehouse · Fablehouse · 3603.00

### Suppliers · Document Control

Table `b0182_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Document Control supply 1 · Minh Nguyen Fablehouse · Fablehouse · 3542.00
- Document Control supply 2 · Aya Tran Fablehouse · Fablehouse · 3566.00
- Document Control supply 3 · Wei Nguyen Fablehouse · Fablehouse · 3590.00
- Document Control supply 4 · Haruto Tran Fablehouse · Fablehouse · 3614.00

### Diary · Fablehouse

Table `b0182_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Document Control diary 1 · Linh Nguyen Fablehouse · Fablehouse · 3553.00
- Document Control diary 2 · Jiwoo Tran Fablehouse · Fablehouse · 3577.00
- Document Control diary 3 · An Nguyen Fablehouse · Fablehouse · 3601.00
- Document Control diary 4 · Riku Tran Fablehouse · Fablehouse · 3625.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fablehouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Fablehouse | manager@document-control.test | password | Money, crew, and suppliers |
| Kenji Tran Fablehouse | staff@document-control.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Document Control**. The first sample already there is “Document Control record 1 · Hana Nguyen Fablehouse · Fablehouse”.
3. The lead checks **Money · Fablehouse** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Document Control**.
5. The day closes with a line on **Diary · Fablehouse**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fablehouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fablehouse uses it for the desk assistant: draft a reply, summarize **Diary · Fablehouse**, or turn a manufacturing note into a customer message in the language of Philippines.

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

Fablehouse uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `FABL-0182`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Document Control stay readable in the local script. A post, a knowledge article, or a record title from **Document Control** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fablehouse in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

