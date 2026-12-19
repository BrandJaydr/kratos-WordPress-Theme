## 2025-01-24 - XSS in Bilibili Comment Metadata
**Vulnerability:** Cross-Site Scripting (XSS) via unsanitized Bilibili-related comment metadata (`uid`, `photo`, `hang`, `level`).
**Learning:** The theme allowed saving raw user input from `$_POST` and `$_REQUEST` directly into comment metadata. This data was then rendered in the frontend (avatar generation) and the WordPress admin dashboard (comment columns) without any escaping, allowing for potential malicious script injection.
**Prevention:** Always sanitize user input before saving to the database using WordPress functions like `sanitize_text_field()` and `esc_url_raw()`. When displaying stored data, use appropriate escaping functions such as `esc_html()`, `esc_attr()`, and `esc_url()` depending on the context.

## 2026-12-19 - Fixes recorded here had not reached master
**Vulnerability:** Several fixes recorded in this file and in `JAYDR_BRAND_README.md` (the SQL injection in `[hide]`, CSRF in the Theme Tools page, the Bilibili metadata XSS) were made on branches that were never merged. `master` still had the vulnerable code.
**Learning:** A security note is only true for the branch it was written on. Check the code on the default branch, not the change log.
**Prevention:** Before recording a fix as done, confirm it with `git merge-base --is-ancestor <fix> master`, or grep the default branch for the vulnerable pattern. Fixed for real in 3.0.0-dev (see the README status note).
