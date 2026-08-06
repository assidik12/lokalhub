# **LokalHub Development Guidelines & Code Standards**

This document provides guidelines for developers working on **LokalHub**.

---

## 🎨 **Code Standards**

1. **PSR-12 Standard**: All PHP code must adhere to PSR-12 formatting rules.
2. **Type Hinting & Return Types**: Method signatures in Services, Form Requests, and Controllers must include parameter types and return type declarations.
3. **Strict Validation**: Always create a Form Request in `app/Http/Requests/` for any form submission or API endpoint mutation.
4. **Service Pattern Enforcement**: Never execute database queries directly in Controllers.

---

## 🌿 **Git Commit & Branch Conventions**

### **Branch Naming**
- `feature/feature-name` (e.g., `feature/article-cms`)
- `fix/bug-description` (e.g., `fix/n-plus-one-umkm`)
- `docs/documentation-update` (e.g., `docs/readme-update`)

### **Commit Message Format**
Follow the Conventional Commits specification:
- `feat: add ArticleService with eager loading and caching`
- `fix: resolve N+1 query issue in UmkmController`
- `docs: update API endpoints specification in ARCHITECTURE.md`
- `chore: setup migrations for categories, articles, and umkms`

---

## 🧪 **Verification Checklist Before Pull Request / Commit**

- [ ] All database migrations run cleanly (`php artisan migrate:fresh`).
- [ ] Database seeders populate realistic data (`php artisan db:seed`).
- [ ] Debugbar reports <= 5 database queries per page view.
- [ ] Form requests validate all user inputs.
- [ ] Service methods handle cache invalidation when storing/updating/deleting.
- [ ] API endpoints return uniform JSON schema using `JsonResource`.
