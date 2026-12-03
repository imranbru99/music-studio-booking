# Maplehall

Maplehall keeps Music Studio Booking on one screen so a local business team in Lagos can see jobs, stock, and cash together.

![Dashboard of Maplehall](docs/screenshots/dashboard.svg)

Music Studio Booking is the local business desk Maplehall runs in Lagos, Nigeria. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NGN. Tax is seeded as VAT at 7.5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Maplehall
- Admin at `/admin` with a dashboard that counts every book in NGN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `MAPL-0859`
- Three roles: owner, lead, and floor
- Sample rows that name Maplehall and are not the rows of another app
- Chat on the public site
- Nigeria profile: NGN, VAT 7.5%, timezone Africa/Lagos, locale en_NG, address 959 Adeola Odeku
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Maplehall uses Music Studio Booking to keep the day's work in Lagos: the main record, the people who pay, the money in NGN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `MAPL-0859`

This copy is seeded for Nigeria (NGN, VAT 7.5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Maplehall only.

## Books

### Music Studio Booking

Table `b0859_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Due** (`due_on`, date)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Music Studio Booking record 1 · Amara Adebayo Maplehall · Maplehall · 1961.00
- Music Studio Booking record 2 · Chika Abebe Maplehall · Maplehall · 1985.00
- Music Studio Booking record 3 · Kwame Adebayo Maplehall · Maplehall · 2009.00
- Music Studio Booking record 4 · Amina Abebe Maplehall · Maplehall · 2033.00

### Accounts · Music Studio Booking

Table `b0859_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Handler** (`handler_name`, string)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Music Studio Booking party 1 · Jelani Adebayo Maplehall · Maplehall · 1972.00
- Music Studio Booking party 2 · Zuri Abebe Maplehall · Maplehall · 1996.00
- Music Studio Booking party 3 · Kofi Adebayo Maplehall · Maplehall · 2020.00
- Music Studio Booking party 4 · Ayo Abebe Maplehall · Maplehall · 2044.00

### Money · Maplehall

Table `b0859_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Music Studio Booking cash 1 · Imani Adebayo Maplehall · Maplehall · 1983.00
- Music Studio Booking cash 2 · Thabo Abebe Maplehall · Maplehall · 2007.00
- Music Studio Booking cash 3 · Nia Adebayo Maplehall · Maplehall · 2031.00
- Music Studio Booking cash 4 · Sefu Abebe Maplehall · Maplehall · 2055.00

### Crew · Lagos

Table `b0859_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Music Studio Booking crew 1 · Amara Adebayo Maplehall · Maplehall · 1994.00
- Music Studio Booking crew 2 · Chika Abebe Maplehall · Maplehall · 2018.00
- Music Studio Booking crew 3 · Kwame Adebayo Maplehall · Maplehall · 2042.00
- Music Studio Booking crew 4 · Amina Abebe Maplehall · Maplehall · 2066.00

### Suppliers · Music Studio Booking

Table `b0859_supply`.

- **Ships from** (`warehouse_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Music Studio Booking supply 1 · Jelani Adebayo Maplehall · Maplehall · 2005.00
- Music Studio Booking supply 2 · Zuri Abebe Maplehall · Maplehall · 2029.00
- Music Studio Booking supply 3 · Kofi Adebayo Maplehall · Maplehall · 2053.00
- Music Studio Booking supply 4 · Ayo Abebe Maplehall · Maplehall · 2077.00

### Diary · Maplehall

Table `b0859_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Music Studio Booking diary 1 · Imani Adebayo Maplehall · Maplehall · 2016.00
- Music Studio Booking diary 2 · Thabo Abebe Maplehall · Maplehall · 2040.00
- Music Studio Booking diary 3 · Nia Adebayo Maplehall · Maplehall · 2064.00
- Music Studio Booking diary 4 · Sefu Abebe Maplehall · Maplehall · 2088.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Maplehall Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Maplehall | manager@music-studio-booking.test | password | Money, crew, and suppliers |
| Chika Abebe Maplehall | staff@music-studio-booking.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Music Studio Booking**. The first sample already there is “Music Studio Booking record 1 · Amara Adebayo Maplehall · Maplehall”.
3. The lead checks **Money · Maplehall** and marks what was paid.
4. Crew changes go on **Crew · Lagos**. Supplier changes go on **Suppliers · Music Studio Booking**.
5. The day closes with a line on **Diary · Maplehall**.
6. Settings is where the owner changes the logo, the Nigeria tax, or the NGN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Maplehall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Maplehall uses it for the desk assistant: draft a reply, summarize **Diary · Maplehall**, or turn a local business note into a customer message in the language of Nigeria.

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

Maplehall uses it when a NGN document has to print in the script Lagos actually uses. An invoice prefix `MAPL-0859`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Music Studio Booking stay readable in the local script. A post, a knowledge article, or a record title from **Music Studio Booking** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Maplehall in Lagos
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in NGN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Nigeria and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

