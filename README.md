# Northdesk

Open Northdesk when the kitchen in Sao Paulo needs Menu Engineering handled beside payroll, vendors, and the week's cash.

![Dashboard of Northdesk](docs/screenshots/dashboard.svg)

Menu Engineering is the restaurant desk Northdesk runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Northdesk
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NORT-0101`
- Three roles: owner, lead, and floor
- Sample rows that name Northdesk and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 201 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Northdesk uses Menu Engineering to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NORT-0101`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Northdesk only.

## Books

### Menu Engineering

Table `b0101_record`.

- **Dish** (`dish_name`, string)
- **Course** (`course_name`, select)
- **Menu price** (`menu_price`, decimal)
- **Recipe note** (`recipe_note`, text)
- **Ticket** (`ticket_no`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Menu Engineering record 1 · Mateo Silva Northdesk · Northdesk · 1959.00
- Menu Engineering record 2 · Sofia Pereira Northdesk · Northdesk · 1983.00
- Menu Engineering record 3 · Camila Silva Northdesk · Northdesk · 2007.00
- Menu Engineering record 4 · Andre Pereira Northdesk · Northdesk · 2031.00

### Accounts · Menu Engineering

Table `b0101_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)

Sample rows already loaded:

- Menu Engineering party 1 · Lucia Silva Northdesk · Northdesk · 1970.00
- Menu Engineering party 2 · Diego Pereira Northdesk · Northdesk · 1994.00
- Menu Engineering party 3 · Valentina Silva Northdesk · Northdesk · 2018.00
- Menu Engineering party 4 · Noah Pereira Northdesk · Northdesk · 2042.00

### Money · Northdesk

Table `b0101_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Menu Engineering cash 1 · Isabella Silva Northdesk · Northdesk · 1981.00
- Menu Engineering cash 2 · Leo Pereira Northdesk · Northdesk · 2005.00
- Menu Engineering cash 3 · Maya Silva Northdesk · Northdesk · 2029.00
- Menu Engineering cash 4 · Owen Pereira Northdesk · Northdesk · 2053.00

### Crew · Sao Paulo

Table `b0101_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Menu Engineering crew 1 · Mateo Silva Northdesk · Northdesk · 1992.00
- Menu Engineering crew 2 · Sofia Pereira Northdesk · Northdesk · 2016.00
- Menu Engineering crew 3 · Camila Silva Northdesk · Northdesk · 2040.00
- Menu Engineering crew 4 · Andre Pereira Northdesk · Northdesk · 2064.00

### Suppliers · Menu Engineering

Table `b0101_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Menu Engineering supply 1 · Lucia Silva Northdesk · Northdesk · 2003.00
- Menu Engineering supply 2 · Diego Pereira Northdesk · Northdesk · 2027.00
- Menu Engineering supply 3 · Valentina Silva Northdesk · Northdesk · 2051.00
- Menu Engineering supply 4 · Noah Pereira Northdesk · Northdesk · 2075.00

### Diary · Northdesk

Table `b0101_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Menu Engineering diary 1 · Isabella Silva Northdesk · Northdesk · 2014.00
- Menu Engineering diary 2 · Leo Pereira Northdesk · Northdesk · 2038.00
- Menu Engineering diary 3 · Maya Silva Northdesk · Northdesk · 2062.00
- Menu Engineering diary 4 · Owen Pereira Northdesk · Northdesk · 2086.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Northdesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Northdesk | manager@menu-engineering.test | password | Money, crew, and suppliers |
| Sofia Pereira Northdesk | staff@menu-engineering.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Menu Engineering**. The first sample already there is “Menu Engineering record 1 · Mateo Silva Northdesk · Northdesk”.
3. The lead checks **Money · Northdesk** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Menu Engineering**.
5. The day closes with a line on **Diary · Northdesk**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Northdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Northdesk uses it for the desk assistant: draft a reply, summarize **Diary · Northdesk**, or turn a restaurant note into a customer message in the language of Brazil.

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

Northdesk uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `NORT-0101`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Menu Engineering stay readable in the local script. A post, a knowledge article, or a record title from **Menu Engineering** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Northdesk in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

