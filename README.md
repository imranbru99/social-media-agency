# Lumenfield

Medellin is where Lumenfield put Social Media Agency. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Lumenfield](docs/screenshots/dashboard.svg)

Social Media Agency is the professional services desk Lumenfield runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenfield
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0654`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenfield and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 754 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenfield uses Social Media Agency to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0654`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenfield only.

## Books

### Social Media Agency

Table `b0654_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Billable** (`billable`, bool)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Social Media Agency record 1 · Mateo Santos Lumenfield · Lumenfield · 2866.00
- Social Media Agency record 2 · Sofia Oliveira Lumenfield · Lumenfield · 2890.00
- Social Media Agency record 3 · Camila Santos Lumenfield · Lumenfield · 2914.00
- Social Media Agency record 4 · Andre Oliveira Lumenfield · Lumenfield · 2938.00

### Accounts · Social Media Agency

Table `b0654_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Social Media Agency party 1 · Lucia Santos Lumenfield · Lumenfield · 2877.00
- Social Media Agency party 2 · Diego Oliveira Lumenfield · Lumenfield · 2901.00
- Social Media Agency party 3 · Valentina Santos Lumenfield · Lumenfield · 2925.00
- Social Media Agency party 4 · Noah Oliveira Lumenfield · Lumenfield · 2949.00

### Money · Lumenfield

Table `b0654_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Social Media Agency cash 1 · Isabella Santos Lumenfield · Lumenfield · 2888.00
- Social Media Agency cash 2 · Leo Oliveira Lumenfield · Lumenfield · 2912.00
- Social Media Agency cash 3 · Maya Santos Lumenfield · Lumenfield · 2936.00
- Social Media Agency cash 4 · Owen Oliveira Lumenfield · Lumenfield · 2960.00

### Crew · Medellin

Table `b0654_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Social Media Agency crew 1 · Mateo Santos Lumenfield · Lumenfield · 2899.00
- Social Media Agency crew 2 · Sofia Oliveira Lumenfield · Lumenfield · 2923.00
- Social Media Agency crew 3 · Camila Santos Lumenfield · Lumenfield · 2947.00
- Social Media Agency crew 4 · Andre Oliveira Lumenfield · Lumenfield · 2971.00

### Suppliers · Social Media Agency

Table `b0654_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Social Media Agency supply 1 · Lucia Santos Lumenfield · Lumenfield · 2910.00
- Social Media Agency supply 2 · Diego Oliveira Lumenfield · Lumenfield · 2934.00
- Social Media Agency supply 3 · Valentina Santos Lumenfield · Lumenfield · 2958.00
- Social Media Agency supply 4 · Noah Oliveira Lumenfield · Lumenfield · 2982.00

### Diary · Lumenfield

Table `b0654_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Social Media Agency diary 1 · Isabella Santos Lumenfield · Lumenfield · 2921.00
- Social Media Agency diary 2 · Leo Oliveira Lumenfield · Lumenfield · 2945.00
- Social Media Agency diary 3 · Maya Santos Lumenfield · Lumenfield · 2969.00
- Social Media Agency diary 4 · Owen Oliveira Lumenfield · Lumenfield · 2993.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenfield Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Lumenfield | manager@social-media-agency.test | password | Money, crew, and suppliers |
| Sofia Oliveira Lumenfield | staff@social-media-agency.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Social Media Agency**. The first sample already there is “Social Media Agency record 1 · Mateo Santos Lumenfield · Lumenfield”.
3. The lead checks **Money · Lumenfield** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Social Media Agency**.
5. The day closes with a line on **Diary · Lumenfield**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenfield uses it for the desk assistant: draft a reply, summarize **Diary · Lumenfield**, or turn a professional services note into a customer message in the language of Colombia.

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

Lumenfield uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `LUME-0654`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Social Media Agency stay readable in the local script. A post, a knowledge article, or a record title from **Social Media Agency** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenfield in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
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

