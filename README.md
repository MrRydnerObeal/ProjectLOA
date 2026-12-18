# ProjectLOA
This is the Lyceum of Alabang Website Project (OJT) built with Laravel 12 + Blade + Vite + Tailwind CSS.

## Folder Structure (Frontend vs Backend)

Laravel keeps backend and frontend cleanly separated in these folders:

### Backend (PHP, Logic, Database, Routes)
- `app/Http/Controllers/` — Public page controllers (e.g., `PageController.php`)
- `app/Http/Controllers/Admin/` — Admin controllers (e.g., `AdminAnnouncementController.php`)
- `app/Http/Requests/` — Form validation classes (e.g., `StoreInquiryRequest.php`)
- `app/Models/` — Database models (e.g., `Announcement.php`, `Event.php`)
- `app/Services/` — Reusable backend business logic
- `database/migrations/` — Database table definitions
- `routes/web.php` — Website URL routes

### Frontend (Blade HTML, CSS, JavaScript, Images)
- `resources/views/layouts/` — Shared base templates (`app.blade.php`)
- `resources/views/components/` — Reusable UI parts (`navbar.blade.php`, `footer.blade.php`)
- `resources/views/sections/` — Reusable page sections (hero, news, announcements)
- `resources/views/pages/` — Main school pages (`home.blade.php`, `about.blade.php`, etc.)
- `resources/views/admin/` — Admin dashboard Blade pages
- `resources/css/` (`components/`, `pages/`) — Stylesheets (`app.css`)
- `resources/js/` (`components/`, `pages/`) — Frontend JavaScript (`app.js`)
- `public/images/` — School logos, banners, and photos

## Local Setup

- Enable the PHP `openssl` and `fileinfo` extensions in the active `php.ini`, then restart the PHP server.
- Run `npm install` and `npm run build` to generate the Vite manifest and frontend assets. During development, run `npm run dev`.
