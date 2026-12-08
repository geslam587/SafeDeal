# Safe Deal — Project Folder Structure

This document describes the expected folder structure and responsibilities for the **SafeDeal** (native PHP) project.

> Note: The app uses a **single entrypoint** (`index.php`) plus **feature modules** under `modules/`, and uses **standalone JSON endpoints** under `api/`.

---

## Root (repo) level

```text
.
├─ index.php
├─ index.html
├─ README.md
├─ .gitignore

├─ includes/                # Shared bootstrap, configuration, helpers, layout
├─ auth/                    # Auth flows (login/register/logout)
├─ api/                     # JSON/endpoint-style routes
├─ modules/                 # Feature modules (UI + actions + helpers)
├─ assets/                  # Front-end static resources
├─ docs/                    # Engineering documentation
├─ policies/                # Privacy / terms
├─ tests/                   # Basic tests
├─ uploads/                 # User-generated files (products, docs, profiles, chat temp uploads)
├─ maintenance/             # Background/utility scripts
├─ logs/                    # Runtime logs

├─ Developing_Plan/         # SQL plans / migration-related work (development staging)
├─ *.sql                    # Migration scripts at repo root
├─ TODO*.md                 # Development tracking notes
```

---

## `includes/` — Shared application layer

```text
includes/
├─ config.php               # DB/security config/constants
├─ db_connect.php          # DB connection and $mysqli wiring
├─ functions.php           # Core helpers:
│  ├─ session init (secure)
│  ├─ CSRF
│  ├─ input sanitization
│  ├─ CRUD wrappers
│  ├─ inTransaction()
│  ├─ permission checks (hasActionPermission)
│  ├─ file upload helpers
│  └─ audit/error logging
├─ DB.php                   # Lightweight fluent query helper (optional)
├─ DB_FLUENT_EXAMPLES.php   # Examples for DB:: usage
├─ header.php               # Common UI header + navigation gating
└─ footer.php               # Common UI footer

setup_database.php        # One-time DB setup runner (schema execution)
```

---

## `auth/` — Authentication pages

```text
auth/
├─ login.php
├─ register.php
└─ logout.php
```

---

## `api/` — JSON endpoint-style routes

```text
api/
├─ assign_client.php
├─ assign_seller_to_ad.php
├─ get_category_tree.php
├─ get_clients.php
├─ get_subcategories.php
├─ stream_branch_notifications.php
```

> Convention: endpoints validate login (and usually CSRF for state changes) using helpers from `includes/`.

---

## `modules/` — Feature modules (UI + actions + helpers)

Each module typically follows the pattern:

```text
modules/<feature>/
├─ index.php                # UI landing/listing
├─ form.php                 # Create/edit UI
├─ view.php                 # JSON/view rendering (when needed)
├─ actions.php              # POST/AJAX mutation endpoint
└─ functions.php            # Optional business logic helpers
```

### Implemented modules

```text
modules/
├─ admin/
│  ├─ index.php
│  ├─ admin_dashboard.php
│  ├─ dashboard.php
│  └─ sidebar.php

├─ ads/
│  ├─ index.php
│  ├─ form.php
│  ├─ view.php
│  ├─ actions.php
│  └─ functions.php

├─ appointments/
│  ├─ index.php
│  ├─ form.php
│  ├─ view.php
│  ├─ actions.php
│  └─ functions.php

├─ branches/                # (exists; content depends on current repo state)

├─ chat_to_ad/
│  ├─ index.php
│  ├─ form.php
│  ├─ actions.php
│  ├─ admin_approval.php
│  ├─ admin_review_fs.php
│  └─ bulk_import_processor.php

├─ clients/
│  └─ client_dashboard.php

├─ employees/
│  └─ emp_dashboard.php

├─ finance/
│  ├─ index.php
│  ├─ actions.php
│  └─ (others may exist)

├─ manage_users/
│  ├─ index.php
│  ├─ form.php
│  ├─ view.php
│  ├─ actions.php
│  └─ functions.php

└─ (additional feature modules)
```

---

## `assets/` — Front-end static resources

```text
assets/
├─ css/
│  ├─ admin-dashboard.css
│  ├─ ads-advanced-filter-modal.css
│  ├─ ads-styles.css
│  ├─ appointments-styles.css
│  ├─ branch-appointments.css
│  ├─ branch-dashboard.css
│  ├─ category-navigation.css
│  ├─ client-dashboard.css
│  ├─ manage-users.css
│  ├─ realtime-styles.css
│  ├─ slider.css
│  ├─ style.css
│  └─ user-style-mapping.css

├─ js/
│  ├─ ads-advanced-filter-modal.js
│  ├─ ads-scripts.js
│  ├─ app.js
│  ├─ appointments-slots.js
│  ├─ category-navigation.js
│  ├─ filters.js
│  ├─ products-slider.js
│  ├─ realtime-engine.js
│  └─ user-style-mapper.js

└─ images/
   ├─ (application images)
   └─ (upload-like media stored for UI)
```

---

## `docs/` — Documentation

```text
docs/
├─ Deployment_Setup.md
├─ Development_Standards.md
├─ MASTER_SYSTEM_DOCUMENTATION.md
└─ Troubleshooting_Guide.md
```

---

## `policies/` — Legal/privacy pages

```text
policies/
├─ privacy.php
└─ terms.php
```

---

## `tests/` — Test files

```text
tests/
└─ test_appointment_transactions.php
```

---

## `uploads/` — User-generated / temporary files

```text
uploads/
├─ chats_upload_tmp/
│  ├─ WhatsApp Chat with +20 10 01043296/
│  │  ├─ WhatsApp Chat with +20 10 03163591.txt
│  │  └─ IMG-20260603-WA0001.jpg
│  ├─ WhatsApp Chat with +20 10 03163591/
│  │  ├─ .........txt
│  │  └─ .........jpg
│  └─ facebook-61583665333244-2026-06-07-SFC50ieQ/
│     ├─ files/
│     ├─ your_facebook_activity/
│     │  ├─ inbox/
│     │  │  ├─ mamlalshryfllthalylaltbyh_122138792925122177/
│     │  │  │  └─ message_1.html
│     │  │  ├─ radwanblalradwanblal_122138793723122177
│     │  └─ photos
│     │     └─ 810536078276552.jpg
│     └─ your_messages.html
│     └─start_here.html
├─ documents/
│  └─ (uploaded document images)

├─ products/
│  └─ (uploaded product images)

├─ profiles/
│  └─ (uploaded profile images)
```

---

## `maintenance/` — Utility/background scripts

```text
maintenance/
└─ chat_to_ad_cleanup_staging.php
```

---

## `logs/` — Application logs

```text
logs/
└─ error.log
```

---

## `Developing_Plan/` — SQL plan/migration working area

```text
Developing_Plan/
├─ sqlschema.sql
├─ migration_*.sql (feature-focused migration fragments)
└─ (other development migration plans)
```

---

## Migrations and TODOs (repo root)

```text
*.sql                # Migration scripts located at root
TODO.md              # General TODO tracker
TODO_dynamic_*.md   # Specific dev tasks
```

---

## Purpose of this structure

- Keep shared logic in `includes/` (security, session, CSRF, CRUD helpers, audit)
- Keep features isolated under `modules/<feature>/`
- Keep API/JSON endpoints under `api/`
- Keep UI assets in `assets/`
- Keep runtime/uploads in `uploads/`

---

Generated for **c:/xampp/htdocs/SafeDeal**.

