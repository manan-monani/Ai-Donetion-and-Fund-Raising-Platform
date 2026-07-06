# 6amFund - AI Donation & Fundraising Platform

This document outlines the design assets, styling configurations, color palettes, typography, and frontend screen structures to facilitate the creation of Figma copies.

---

## 🎨 Branding & Styling System

### 1. Typography
* **Primary Font**: `Instrument Sans` (imported via Bunny Fonts)
  * Fallbacks: `system-ui`, `sans-serif`
  * Weights used: `400` (Regular), `500` (Medium), `600` (Semi-Bold)
* **Secondary Font**: `Roboto`
  * Fallback: `sans-serif`

### 2. Core Color Palette
These colors are configured dynamically and map to the following default hex values:

| Token Name | Hex Value | Tailwind Class Variable | Description |
| :--- | :--- | :--- | :--- |
| **Primary (Brand)** | `#4f46e5` | `--color-primary` / `bg-primary` | Indigo 600 (Main brand accent) |
| **Primary Light** | `#eef2ff` | `--color-primary-50` | Indigo 50 (Soft backgrounds) |
| **Primary Dark Text**| `#a5b4fc` | `--color-primary-300` | Indigo 300 (For readable text on dark bg) |
| **Secondary** | `#64748b` | `--color-secondary` | Slate 500 (Subtle text and accents) |
| **Success** | `#10b981` | `--color-success` | Emerald 500 (Successful states, goals met) |
| **Danger** | `#f43f5e` | `--color-danger` | Rose 500 (Urgent alerts, close deadlines) |
| **Warning** | `#f59e0b` | `--color-warning` | Amber 500 (Pending states, notices) |
| **Info** | `#0ea5e9` | `--color-info` | Sky 500 (Informational labels) |

### 3. Portal / Panel Specific Colors

#### Admin Dashboard Theme
* **Sidebar Rail Background**: `#1e1b4b` (Indigo 950) | Dark Mode: `#020617` (Slate 950)
* **Sidebar Background**: `#ffffff` (White) | Dark Mode: `#0f172a` (Slate 900)
* **Sidebar Border**: `#f1f5f9` (Slate 100) | Dark Mode: `#1e293b` (Slate 800)
* **Active Sidebar Item**:
  * Light Mode: Background `#eef2ff`, Text/Border `#4f46e5`
  * Dark Mode: Background `#4f46e525` (15% opacity Indigo), Text/Border `#a5b4fc`
* **Header Background**: `#ffffffcc` (80% opacity with backdrop-blur) | Dark Mode: `#0f172acc`
* **Content Background**: `#f8fafc` (Slate 50) | Dark Mode: `#020617` (Slate 950)
* **Card Background**: `#ffffff` (White) | Dark Mode: `#0f172a` (Slate 900)
* **Card Border**: `#f1f5f9` | Dark Mode: `#1e293b`

---

## 🖥️ Screen Summary Directory

Here is the directory of all views and screens implemented in this project, sorted by access role.

### 1. Public & Guest Portal
These screens are accessible to website visitors and guest users.

* **Landing / Home Page**
  * **File**: `resources/js/Pages/Welcome.vue`
  * **Summary**: The main landing page for 6amFund. It contains a hero section, features overview, dynamic testimonials carousel, pricing plans, and FAQs.
* **Campaigns Directory**
  * **File**: `resources/js/Pages/Guest/Pages/Campaigns/Index.vue`
  * **Summary**: A searchable and filterable grid interface showing active and completed fundraising campaigns. Includes search input, category filters, and campaign cards.
* **Campaign Detail Page**
  * **File**: `resources/js/Pages/Guest/Pages/Campaigns/Show.vue`
  * **Summary**: Detail view of a fundraising campaign. Displays the campaign title, main image, detailed description, progress bar (amount raised vs. goal), recent updates timeline, and a donation form/panel.
* **Contact Us Screen**
  * **File**: `resources/js/Pages/Guest/Contact/Show.vue`
  * **Summary**: Contact form screen for inquiries and support, featuring contact details and a direct messaging form.
* **Legal / Policies Page**
  * **File**: `resources/js/Pages/Guest/Legal/Show.vue`
  * **Summary**: View for displaying terms of service, privacy policies, and other legal disclosures.
* **Donor Login Screen**
  * **File**: `resources/js/Pages/Guest/Pages/Login.vue`
  * **Summary**: Split-screen design layout. The left side highlights branding copy/illustrations, and the right side hosts the donor login credentials form.
* **Donor Registration Screen**
  * **File**: `resources/js/Pages/Guest/Pages/Register.vue`
  * **Summary**: Standard split-screen registration form layout for new donor account sign-ups.

### 2. Donor Portal
These screens are accessible once logged in as a Donor.

* **Donor Dashboard**
  * **File**: `resources/js/Pages/Donor/Pages/Dashboard.vue`
  * **Summary**: Personalized dashboard displaying donor-centric statistics (Total Donated, Number of Donations, Active Pledges), lists of previous donations, and download options for tax/donation certificates.
* **Donor Profile Settings**
  * **File**: `resources/js/Pages/Donor/Pages/Profile.vue`
  * **Summary**: Profile management form containing inputs for name, email, avatar upload, contact information, and password updates.

### 3. Administrator Portal
These screens are accessible to team members with administrator credentials, using the Admin panel layouts.

* **Admin Login Screen**
  * **File**: `resources/js/Pages/Admin/Auth/Login.vue`
  * **Summary**: Dedicated login form for admins.
* **Admin Dashboard Overview**
  * **File**: `resources/js/Pages/Admin/Pages/Dashboard.vue`
  * **Summary**: Key analytics center showing system metrics (Total Revenue, Active Users, New Orders, System Health charts), recent donation lists, and status indicators.
* **Campaigns Management**
  * **File**: `resources/js/Pages/Admin/Campaigns/Index.vue`
  * **Summary**: Tabular overview of all campaigns. Admins can view, edit, filter, delete, or toggle the publication status of individual campaigns.
* **Create Campaign Form**
  * **File**: `resources/js/Pages/Admin/Campaigns/Create.vue`
  * **Summary**: Multiline form setup to input new campaign title, description, category, financial target, banner image upload, and deadline date.
* **Edit Campaign Form**
  * **File**: `resources/js/Pages/Admin/Campaigns/Edit.vue`
  * **Summary**: Form loaded with current campaign data for updates.
* **Campaign Updates**
  * **File**: `resources/js/Pages/Admin/Campaigns/Updates.vue`
  * **Summary**: Console to write and publish timeline updates for ongoing campaigns to inform donors.
* **Donations Tracker**
  * **File**: `resources/js/Pages/Admin/Donations/Index.vue`
  * **Summary**: Admin list displaying donation history, payment methods used, status, transactional IDs, and download/report export options.
* **Users and Donors Directory**
  * **File**: `resources/js/Pages/Admin/Pages/Users.vue`
  * **Summary**: Table directory listing all registered users/donors, their aggregate donations, join date, status, and detail viewing links.
* **Branding & Theme Configurator**
  * **File**: `resources/js/Pages/Admin/Business/Branding.vue` (also maps to `Admin/Pages/Branding.vue`)
  * **Summary**: Interactive settings page allowing administrators to live-change the application logo, favicon, colors, and system fonts.
* **Business Logic & Gateways**
  * **File**: `resources/js/Pages/Admin/Business/BusinessLogic.vue`
  * **Summary**: Controls general settings, payment gateway API keys, and currency configuration options.
* **Team Members Listing**
  * **File**: `resources/js/Pages/Admin/Members/Index.vue`
  * **Summary**: Grid/List of admin panel users and roles management.
* **System Activity & Audit Logs**
  * **File**: `resources/js/Pages/Admin/Pages/ActivityLogs.vue` (under `Admin/ActivityLog/Index.vue` / `Show.vue`)
  * **Summary**: Security audit log display mapping administrative changes, timestamps, and IP addresses.
* **Admin Profile**
  * **File**: `resources/js/Pages/Admin/Pages/Profile.vue`
  * **Summary**: Admin account details and credential management.
