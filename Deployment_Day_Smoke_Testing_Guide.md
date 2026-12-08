# Deployment Day Smoke Testing Guide (Safe Deal — Native PHP)

This guide is written for **framework-free PHP** flows and Safe Deal’s core architecture rules:
- **Native POST requests** (no SPA assumptions)
- **Custom CSRF** (`csrf_token` validated via `verifyCSRFToken()`)
- **Database atomicity** using `inTransaction()`
- **Session hardening** via `initSessionSecurely()`

---

## Common pre-checks (do once)

1. Open the app entrypoint in browser:
   - `index.php`
2. Confirm logging permissions:
   - PHP can write to `logs/error.log`.
3. Confirm DB migrations are applied (at minimum for these scenarios):
   - `advertisements`, `ad_images`
   - `appointments`, `appointment_categories`
   - `resources` (and any resource-type mapping tables used by slot/resource selection)
4. Have a browser with DevTools available (Network + Elements) to manipulate POST bodies.

---

# Scenario A — User Login & Session persistence

## 1) Testing steps (UI)

1. Open: `index.php?login`
2. Enter valid values:
   - `phone_or_email`
   - `password`
3. (Optional) Tick: **تذكرني**
4. Submit login form.
5. Confirm redirect behavior:
   - Admin → `index.php?admin_dashboard`
   - Client → `index.php` (homepage)
   - Other roles → dashboard landing (`index.php?emp_dashboard` per role logic)
6. Validate session persistence:
   - Refresh the page and navigate using navbar/links requiring auth.
   - Close the browser and reopen:
     - If **تذكرني** was enabled, expect remember-cookie based login continuity.
     - If not, expect session persistence only for the active session lifecycle.

## 2) Security interception test (break CSRF)

Goal: verify the login POST endpoint blocks tampered requests.

1. Open DevTools → **Elements**.
2. Find the hidden input: `input[name="csrf_token"]`.
3. Intentionally break the request:
   - delete the value (set it empty), or remove the input element.
4. Submit the login form.

## 3) Expected production behavior

### UI
- Login must fail.
- UI should show an error card listing validation/security errors (expected message when CSRF fails):
  - **`رمز أمان غير صحيح. يرجى المحاولة مرة أخرى`**

### Silent logs
- No “successful login” audit should occur.
- If CSRF failure is the only problem, it should surface to UI as a validation error; `logs/error.log` is expected to **not** contain CSRF-specific “loud” errors unless internal failures happen.
- If session fingerprint hardening triggers (User-Agent mismatch), expect:
  - redirect to login and
  - `logs/error.log` entry like:
    - `Session hijacking detected via stable User-Agent mismatch ...`

---

# Scenario B — Ad Submission with multiple file attachments (transaction rollback)

Target flow:
- `modules/ads/actions.php` → `case 'add_ad'`
- Uses `inTransaction()` to insert:
  - `advertisements`
  - multiple `ad_images`
- File validation/handling is performed via `handleFileUpload()` and `isValidFileUpload()`.

## 1) Testing steps (UI)

1. Login as a user allowed to create ads.
2. Go to ad creation:
   - `index.php?client_dashboard&manage_ads&action=add`
3. Fill required fields:
   - `title`
   - `description`
   - `price` (> 0)
   - choose `category_id` and (if shown) `subcategory_id`
4. Attach multiple images (up to 5):
   - ensure at least one attachment is a valid image.
5. Submit (the UI will send POST to `modules/ads/actions.php` with `action=add_ad` and `csrf_token`).
6. Confirm success:
   - ad appears in “all ads” / ad details.

## 2) Security interception test (break CSRF)

1. Open DevTools → **Network**.
2. Click submit and immediately capture the POST request to `modules/ads/actions.php`.
3. Edit the outgoing payload:
   - remove `csrf_token` or set it blank.
4. Re-send the request.

### Expected interception
- Endpoint should return JSON failure:
  - message: **`Invalid security token`**
- No DB rows must be created.

## 3) Transaction rollback test (force a file failure)

Goal: prove `inTransaction()` rolls back the entire ad creation if any image fails.

Run one controlled failure method:

### Method 1 — Upload a non-image disguised
1. Attach a file that is not a valid image (or intentionally corrupted so `getimagesize()` returns false).
2. Keep other attachments valid.
3. Submit.

### Method 2 — Trigger an upload error
1. Try to attach a file that will fail upload validation or exceed limits.
2. Submit.

## Expected production behavior

### UI
- Must NOT show a “success created” state.
- Expected JSON message for transaction failure:
  - **`فشل إنشاء الإعلان بالكامل (transaction failed)`**

### Logs (`logs/error.log`)
On transaction rollback you should expect entries such as:
- `Transaction failed: ...` (from `inTransaction()` catch)
- plus one or both of:
  - `ads/actions.php add_ad transaction failed: ...`
  - `Invalid file upload` / `Invalid upload MIME: ...` (from validation)

### Database integrity checks (manual)
After the failed submission:
- Confirm **no** new row exists in `advertisements` for the submitted title.
- Confirm **no** new `ad_images` rows exist linked to that (non-existent) ad.

---

# Scenario C — Overlapping Appointment Booking (non-resource-constrained category + concurrency gate)

Target flow:
- `modules/appointments/actions.php` → `case 'add_appointment'`
- Uses:
  - pre-check conflict detection (`checkAppointmentConflict`)
  - within `inTransaction()`:
    - resource row lock via `SELECT ... FOR UPDATE`
    - conflict re-check inside transaction
    - appointment insert

This should prevent double-booking even when two users submit the same slot concurrently.

## 1) Testing steps (UI)

1. Login as a role allowed to book appointments (typically Client, but ensure permissions allow `add_appointment`).
2. Navigate to appointment booking form:
   - From homepage: **احجز موعدك الآن**
   - Or `index.php?client_dashboard&manage_appointments&action=add`
3. Select:
   - Branch (choose a branch with capacity)
   - Category: pick a category described as **non-resource-constrained** (i.e., should allow allocation without being blocked purely by resource type scarcity)
   - Date
   - Time slot (from available slots)
4. Ensure you can book at least one time slot.
5. Open a second browser session (incognito or another user) to simulate concurrency.
6. In both sessions:
   - select the **same** branch, category, date, and appointment time
   - submit nearly simultaneously.

## 2) Security interception test (break CSRF) for booking

1. In one booking session, open DevTools → Network.
2. Intercept the POST request to `modules/appointments/actions.php` with `action=add_appointment`.
3. Remove or blank `csrf_token`.
4. Submit.

### Expected interception
- JSON failure with message:
  - **`Invalid security token`**
- No appointment should be created.

## 3) Concurrency test (overlap)

1. In Browser A and Browser B, submit the same slot at the same time.
2. Observe both responses:
   - One should succeed (appointment created)
   - The other should fail due to conflict detected inside the transaction

## Expected production behavior

### UI
- Exactly one user sees:
  - `success: true`
  - message: **`تم إنشاء الموعد بنجاح`**
- The other user sees:
  - `success: false`
  - message indicating conflict or unavailable slot (from server logic), expected patterns include:
    - **`هذا الموعد محجوز بالفعل، يرجى اختيار وقت آخر`**
    - or generic failure message from the transaction wrapper:
      - **`فشل إنشاء الموعد - الموعد محجوز أو المورد غير متاح`**

### Silent logs
- On race loss, transaction failure should be logged by:
  - `Transaction failed: ...` (from `inTransaction()`)
- Additionally, `logs/error.log` may include exception details such as:
  - `Slot just booked by another user (race condition detected)`
  - `Resource no longer available`

### Database integrity checks (manual)
After both requests:
- Only **one** record should exist in `appointments` for the exact tuple:
  - same `branch_id`, `appointment_date`, `appointment_time`, `category_id`
  - with status in (`pending`, `confirmed`) as per conflict detection.

---

## Deployment-day acceptance criteria (quick)

- Scenario A: CSRF broken login fails; session hardening works; remember-me behaves consistently.
- Scenario B: Ad creation is atomic; any failing upload prevents *all* inserts.
- Scenario C: Two simultaneous bookings for the same slot → only one succeeds.
- In all scenarios, tampering should be blocked by the backend; failures should be recorded in `logs/error.log` when exceptions occur, without leaking sensitive details in UI.

