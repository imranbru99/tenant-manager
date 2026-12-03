# Harbortable

In Addis Ababa, Harbortable runs Tenant Manager as the daily book of the portfolio, from the first quote to the paid invoice.

![Dashboard of Harbortable](docs/screenshots/dashboard.svg)

Tenant Manager is the real estate desk Harbortable runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harbortable
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0402`
- Three roles: owner, lead, and floor
- Sample rows that name Harbortable and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 502 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harbortable uses Tenant Manager to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0402`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harbortable only.

## Books

### Tenant Manager

Table `b0402_record`.

- **Lease** (`lease_code`, string)
- **Tenant** (`tenant_name`, string)
- **Due day** (`due_day`, int)
- **Lease note** (`lease_note`, text)
- **Asking price** (`asking_price`, decimal)
- **Agent** (`agent_name`, string)

Sample rows already loaded:

- Tenant Manager record 1 · Amara Mensah Harbortable · Harbortable · 2878.00
- Tenant Manager record 2 · Chika Nkrumah Harbortable · Harbortable · 2902.00
- Tenant Manager record 3 · Kwame Mensah Harbortable · Harbortable · 2926.00
- Tenant Manager record 4 · Amina Nkrumah Harbortable · Harbortable · 2950.00

### Accounts · Tenant Manager

Table `b0402_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Opened** (`opened_on`, date)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Tenant Manager party 1 · Jelani Mensah Harbortable · Harbortable · 2889.00
- Tenant Manager party 2 · Zuri Nkrumah Harbortable · Harbortable · 2913.00
- Tenant Manager party 3 · Kofi Mensah Harbortable · Harbortable · 2937.00
- Tenant Manager party 4 · Ayo Nkrumah Harbortable · Harbortable · 2961.00

### Money · Harbortable

Table `b0402_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Tenant Manager cash 1 · Imani Mensah Harbortable · Harbortable · 2900.00
- Tenant Manager cash 2 · Thabo Nkrumah Harbortable · Harbortable · 2924.00
- Tenant Manager cash 3 · Nia Mensah Harbortable · Harbortable · 2948.00
- Tenant Manager cash 4 · Sefu Nkrumah Harbortable · Harbortable · 2972.00

### Crew · Addis Ababa

Table `b0402_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Tenant Manager crew 1 · Amara Mensah Harbortable · Harbortable · 2911.00
- Tenant Manager crew 2 · Chika Nkrumah Harbortable · Harbortable · 2935.00
- Tenant Manager crew 3 · Kwame Mensah Harbortable · Harbortable · 2959.00
- Tenant Manager crew 4 · Amina Nkrumah Harbortable · Harbortable · 2983.00

### Suppliers · Tenant Manager

Table `b0402_supply`.

- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Tenant Manager supply 1 · Jelani Mensah Harbortable · Harbortable · 2922.00
- Tenant Manager supply 2 · Zuri Nkrumah Harbortable · Harbortable · 2946.00
- Tenant Manager supply 3 · Kofi Mensah Harbortable · Harbortable · 2970.00
- Tenant Manager supply 4 · Ayo Nkrumah Harbortable · Harbortable · 2994.00

### Diary · Harbortable

Table `b0402_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Tenant Manager diary 1 · Imani Mensah Harbortable · Harbortable · 2933.00
- Tenant Manager diary 2 · Thabo Nkrumah Harbortable · Harbortable · 2957.00
- Tenant Manager diary 3 · Nia Mensah Harbortable · Harbortable · 2981.00
- Tenant Manager diary 4 · Sefu Nkrumah Harbortable · Harbortable · 3005.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harbortable Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Harbortable | manager@tenant-manager.test | password | Money, crew, and suppliers |
| Chika Nkrumah Harbortable | staff@tenant-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tenant Manager**. The first sample already there is “Tenant Manager record 1 · Amara Mensah Harbortable · Harbortable”.
3. The lead checks **Money · Harbortable** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Tenant Manager**.
5. The day closes with a line on **Diary · Harbortable**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harbortable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harbortable uses it for the desk assistant: draft a reply, summarize **Diary · Harbortable**, or turn a real estate note into a customer message in the language of Ethiopia.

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

Harbortable uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `HARB-0402`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tenant Manager stay readable in the local script. A post, a knowledge article, or a record title from **Tenant Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harbortable in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

