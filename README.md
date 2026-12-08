# Safe Deal (SafeDeal)

Safe Deal is a native PHP web application built for the Egyptian market to bridge **digital trust** with **physical verification**. It enables users to:
- manage **advertisements** with an approval workflow,
- book **appointments** with conflict-aware availability,
- and enforce access through **role-based permissions**.

All core behaviors are implemented using the project’s established **Vanilla PHP** architecture (native PHP, MySQL/MariaDB, and modular `modules/` endpoints)—no framework abstractions are required.

---

## Architecture

### Vanilla (framework-free) approach
- **Single entrypoint**: `index.php`
- Shared bootstrapping:
  - `includes/config.php`
  - `includes/db_connect.php`
  - `includes/functions.php`
  - UI layout: `includes/header.php` + `includes/footer.php`
- Feature modules live under `modules/<feature>/...`
  - UI pages: `modules/<feature>/{index,form,view}.php`
  - Backend mutations/API: `modules/<feature>/actions.php`
- Lightweight standalone JSON endpoints: `api/*.php`

### Modular system architecture
Safe Deal is structured around independent feature modules (Ads, Appointments, Manage Users/Permissions), each responsible for:
- rendering UI,
- validating inputs,
- enforcing permissions,
- performing state changes through the repo’s shared helpers in `includes/functions.php`.

---

## Key Features

- **Ads (Advertisements)**
  - Image-backed advertisement creation and management
  - Approval workflow for activating ads
  - Audit logging for security/compliance-sensitive actions

- **Appointment Scheduling**
  - Slot availability computation by branch/date/category
  - Conflict prevention and transaction-safe booking
  - Full appointment lifecycle with status transitions

- **Role-Based Access Control (RBAC)**
  - Permission checks in both UI and backend endpoints
  - Data-driven permission mapping using DB tables
  - Action-level gating via `hasActionPermission()`

---

## Getting Started

### High-level setup process
1. **Configure environment**
   - Edit database and security settings in `includes/config.php`.

2. **Initialize the database schema**
   - Run `includes/setup_database.php` in your browser.
   - The setup runs the schema from `Developing_Plan/sqlschema.sql`.

3. **Verify required modules/tables**
   - Confirm core tables exist for:
     - users/roles/permissions
     - Ads (`advertisements`, `ad_images`, `categories`, `subcategories`)
     - Appointments (`appointments`, branch scheduling, and related tables used by booking/chat flows)

4. **Create an initial Admin role user**
   - Ensure a valid admin account exists with the appropriate role/permissions.

---

## Documentation Links

### Table of Contents

- [`/docs/MASTER_SYSTEM_DOCUMENTATION.md`](./docs/MASTER_SYSTEM_DOCUMENTATION.md)
- [`/docs/Troubleshooting_Guide.md`](./docs/Troubleshooting_Guide.md)
- [`/docs/Deployment_Setup.md`](./docs/Deployment_Setup.md)
- [`/docs/Development_Standards.md`](./docs/Development_Standards.md)

---

## Contributing / License

Safe Deal is a custom, solo-developed system. Maintenance is handled by the original developer and is documented in:
- `docs/MASTER_SYSTEM_DOCUMENTATION.md` (source of truth),
- and `docs/Development_Standards.md` (Vanilla architecture and contribution rules).

(If you need licensing terms, they are managed through the project’s existing policy/legal pages in `policies/`.)

