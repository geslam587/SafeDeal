# TODO

- [x] Locate the current client de-duplication logic for Chat-to-Ad imports.
- [x] Verify phone normalization is consistent with DB storage (`sanitizePhoneNumber`).
- [x] Verify DB-level safeguard (UNIQUE constraint on `users.phone`).
- [ ] (Optional hardening) Add/adjust a migration or SQL file to ensure `users.phone` is UNIQUE in all environments.

