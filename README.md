# Kindredpost

Amsterdam is where Kindredpost put Team Communication Farm. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Kindredpost](docs/screenshots/dashboard.svg)

Team Communication Farm is the agriculture desk Kindredpost runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindredpost
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0526`
- Three roles: owner, lead, and floor
- Sample rows that name Kindredpost and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 626 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindredpost uses Team Communication Farm to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0526`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindredpost only.

## Books

### Team Communication Farm

Table `b0526_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Team Communication Farm record 1 · Elena Rossi Kindredpost · Kindredpost · 434.00
- Team Communication Farm record 2 · Jonas Berg Kindredpost · Kindredpost · 458.00
- Team Communication Farm record 3 · Ines Rossi Kindredpost · Kindredpost · 482.00
- Team Communication Farm record 4 · Hugo Berg Kindredpost · Kindredpost · 506.00

### Accounts · Team Communication Farm

Table `b0526_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Team Communication Farm party 1 · Greta Rossi Kindredpost · Kindredpost · 445.00
- Team Communication Farm party 2 · Luca Berg Kindredpost · Kindredpost · 469.00
- Team Communication Farm party 3 · Freya Rossi Kindredpost · Kindredpost · 493.00
- Team Communication Farm party 4 · Mateo Berg Kindredpost · Kindredpost · 517.00

### Money · Kindredpost

Table `b0526_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Team Communication Farm cash 1 · Clara Rossi Kindredpost · Kindredpost · 456.00
- Team Communication Farm cash 2 · Soren Berg Kindredpost · Kindredpost · 480.00
- Team Communication Farm cash 3 · Petra Rossi Kindredpost · Kindredpost · 504.00
- Team Communication Farm cash 4 · Nolan Berg Kindredpost · Kindredpost · 528.00

### Crew · Amsterdam

Table `b0526_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Team Communication Farm crew 1 · Elena Rossi Kindredpost · Kindredpost · 467.00
- Team Communication Farm crew 2 · Jonas Berg Kindredpost · Kindredpost · 491.00
- Team Communication Farm crew 3 · Ines Rossi Kindredpost · Kindredpost · 515.00
- Team Communication Farm crew 4 · Hugo Berg Kindredpost · Kindredpost · 539.00

### Suppliers · Team Communication Farm

Table `b0526_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Team Communication Farm supply 1 · Greta Rossi Kindredpost · Kindredpost · 478.00
- Team Communication Farm supply 2 · Luca Berg Kindredpost · Kindredpost · 502.00
- Team Communication Farm supply 3 · Freya Rossi Kindredpost · Kindredpost · 526.00
- Team Communication Farm supply 4 · Mateo Berg Kindredpost · Kindredpost · 550.00

### Diary · Kindredpost

Table `b0526_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Team Communication Farm diary 1 · Clara Rossi Kindredpost · Kindredpost · 489.00
- Team Communication Farm diary 2 · Soren Berg Kindredpost · Kindredpost · 513.00
- Team Communication Farm diary 3 · Petra Rossi Kindredpost · Kindredpost · 537.00
- Team Communication Farm diary 4 · Nolan Berg Kindredpost · Kindredpost · 561.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindredpost Owner | admin@example.com | password | Every book, settings, and users |
| Elena Rossi Kindredpost | manager@team-communication-farm.test | password | Money, crew, and suppliers |
| Jonas Berg Kindredpost | staff@team-communication-farm.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Team Communication Farm**. The first sample already there is “Team Communication Farm record 1 · Elena Rossi Kindredpost · Kindredpost”.
3. The lead checks **Money · Kindredpost** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Team Communication Farm**.
5. The day closes with a line on **Diary · Kindredpost**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindredpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindredpost uses it for the desk assistant: draft a reply, summarize **Diary · Kindredpost**, or turn a agriculture note into a customer message in the language of Netherlands.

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

Kindredpost uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `KIND-0526`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Team Communication Farm stay readable in the local script. A post, a knowledge article, or a record title from **Team Communication Farm** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindredpost in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

