# 6amFund — AI Donation & Fundraising Platform

> **⚠️ PROPRIETARY SOFTWARE — ALL RIGHTS RESERVED**
> This project is **not** open-source. See the [LICENSE](LICENSE) file for details.

---

## Prerequisites

| Tool | Version | Notes |
|------|---------|-------|
| **PHP** | 8.2+ | Must be on your `PATH`. On this machine it's at `C:\php\php.exe` |
| **Composer** | 2.x | Bundled with PHP at `C:\php\composer.bat` |
| **Node.js** | 20+ | Required for Vite and frontend assets |
| **npm** | 10+ | Comes with Node.js |

## Quick Start

### 1. Environment Setup

```bash
# Copy environment template
cp .env.example .env

# Add PHP to your PATH (Windows PowerShell — for current session)
$env:PATH = "C:\php;$env:PATH"
```

### 2. Install Dependencies

```bash
composer install --no-interaction
npm install
```

### 3. Application Setup

```bash
php artisan key:generate
php artisan migrate --no-interaction
php artisan db:seed --no-interaction   # Optional: seeds demo data
```

### 4. Run the Application

**Option A — All-in-one (recommended):**
```bash
composer run dev
```
This starts the PHP server, queue worker, log tail, and Vite dev server simultaneously.

**Option B — Manual (run each in a separate terminal):**
```bash
# Terminal 1: Laravel backend
php artisan serve

# Terminal 2: Vite frontend (HMR)
npm run dev
```

### 5. Open in Browser

- **App**: [http://localhost:8000](http://localhost:8000)
- **Vite HMR**: [http://localhost:5173](http://localhost:5173) (auto-proxied)

---

## Project Structure

```
├── app/                    # Laravel PHP backend
├── resources/
│   ├── css/app.css         # Tailwind CSS with dynamic branding
│   ├── js/
│   │   ├── Pages/          # Vue 3 Inertia pages
│   │   ├── Components/     # Reusable Vue components
│   │   ├── Layouts/        # Page layouts (Admin, Donor, Guest, Public)
│   │   └── app.ts          # Frontend entry point
│   └── views/              # Blade templates
├── config/                 # Laravel configuration
├── database/               # Migrations, seeders, SQLite DB
├── design.md               # Design system reference (colors, fonts, screens)
└── routes/                 # Route definitions
```

## Security Notes

- **Never** commit your `.env` file — it's already in `.gitignore`.
- All secrets (API keys, passwords) must stay in `.env` and be accessed via `config()`.
- The `.env.example` file contains only placeholder/empty values and is safe to commit.
