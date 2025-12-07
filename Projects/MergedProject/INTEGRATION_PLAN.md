# Integration Refactoring Plan

**Date:** 2025-12-07  
**Goal:** Transform MergedProjectWorking (4 separate modules) into a single unified application

---

## Phase 1: Analysis & Planning

### Current Structure

```
MergedProjectWorking/
├── module1/    (insurance management: customers, contracts, vehicles)
├── module2/    (claim requests: tiep-nhan, tham-dinh, phe-duyet, bao-cao)
├── module3/    (payments/insurance: add_customer, edit, delete)
├── module4/    (accounting: ke-toan, phieu-chi, phieu-thu)
├── common/     (shared resources)
└── ung-dung/   (services)
```

### Target Structure

```
MergedProjectWorking/
├── public/
│   ├── index.php           (Unified dashboard + system menu)
│   ├── login.php           (Single sign-on)
│   ├── logout.php
│   └── css/, js/, images/  (Shared assets)
├── app/
│   ├── customers/          (Module 1 CRUD)
│   ├── vehicles/           (Module 1 CRUD)
│   ├── contracts/          (Module 1 CRUD)
│   ├── claims/             (Module 2 CRUD)
│   ├── claim-images/       (Module 2 sub-feature)
│   ├── payments/           (Module 3 & 4 CRUD)
│   ├── employees/          (Module 4 CRUD)
│   └── accounting/         (Module 4 reports)
├── common/
│   ├── config.php          (Database & app config)
│   ├── auth.php            (Unified authentication)
│   ├── db.php              (PDO wrapper)
│   ├── functions.php       (Shared helpers)
│   ├── header.php          (Unified header/nav)
│   ├── footer.php
│   ├── css/               (Consolidated styles)
│   ├── js/                (Consolidated scripts)
│   └── lib/               (3rd party libraries)
├── ung-dung/              (Services - keep as-is)
└── database_final.sql
```

---

## Phase 2: Key Changes

### 2.1 Unified Config (`common/config.php`)

- Centralize database connection (PDO)
- Define app name, version, base URL
- Define user roles/permissions

### 2.2 Unified Auth (`common/auth.php`)

- Single `loginUser()` function for all modules
- Session management (create, validate, destroy)
- Role-based access control

### 2.3 Unified Dashboard (`public/index.php`)

- Main menu with links to all features:
  - Customers
  - Vehicles
  - Contracts
  - Claims
  - Payments
  - Employees
  - Accounting Reports
- User info display
- Logout link

### 2.4 Unified Navigation (`common/header.php`)

- Top navigation bar visible on ALL pages
- Breadcrumb navigation
- User menu (Profile, Settings, Logout)

### 2.5 Feature Pages (`app/*/index.php`)

Each feature folder contains:

- `index.php` (list view)
- `add.php` (create form)
- `edit.php` (update form)
- `view.php` (detail view)
- `delete.php` (or delete action via POST)
- `functions.php` (business logic)

### 2.6 Asset Consolidation

- Move module1/css → common/css
- Move module1/js → common/js
- Update ALL include paths

### 2.7 Include Path Standardization

- All feature pages: `require_once '../../common/config.php';`
- No module-specific config includes
- Single database connection via `$pdo` global

---

## Phase 3: Execution Steps

### Step 1: Create New Directory Structure

- Create `public/`, `app/`, `common/` folders
- Move/copy files appropriately

### Step 2: Build Core Files

- Create unified `common/config.php`
- Create unified `common/auth.php`
- Create unified `common/header.php` & footer
- Create `public/login.php`
- Create `public/index.php` (dashboard)

### Step 3: Consolidate Assets

- Copy all CSS files to `common/css/`
- Copy all JS files to `common/js/`
- Update CSS/JS references

### Step 4: Refactor Feature Pages

- For each feature (customers, contracts, claims, payments, etc.):
  - Copy pages to `app/feature/`
  - Update include paths
  - Update form action URLs
  - Update database table/column references if needed

### Step 5: Testing

- Run PHP lint on all files
- Run HTTP smoke tests
- Test login flow
- Test navigation
- Test CRUD operations

### Step 6: Final Cleanup

- Verify all .bak files are preserved
- Delete old module1-4 folders (AFTER verification)
- Generate final report

---

## Files to Be Created/Modified

### NEW FILES (Core Integration)

1. `public/index.php` - Dashboard
2. `public/login.php` - Unified login
3. `public/logout.php` - Logout
4. `common/config.php` - Central config
5. `common/auth.php` - Auth functions
6. `common/db.php` - DB wrapper
7. `common/header.php` - Unified header/nav
8. `common/footer.php` - Unified footer
9. `common/nav.php` - Navigation menu
10. `common/css/unified.css` - Unified styles
11. `common/js/unified.js` - Unified scripts

### NEW FEATURE FOLDERS

```
app/customers/
  ├── index.php
  ├── add.php
  ├── edit.php
  ├── view.php
  ├── delete.php
  └── functions.php
app/vehicles/
app/contracts/
app/claims/
app/claim-images/
app/payments/
app/employees/
app/accounting/
```

### MODIFIED FILES (Path Updates)

- All PHP files in `app/*/` - update includes
- All HTML forms - update action URLs
- All JavaScript - update AJAX endpoints

---

## Database Notes

- Already using `unified_insurance`
- Tables: customers, vehicles, contracts, claim_requests, payments, employees, accounts, etc.
- No schema changes needed; only PHP code refactoring

---

## Risk Mitigation

1. **Backups:** All original module files kept (.bak_20251207)
2. **Non-destructive:** Build new structure; leave old modules untouched
3. **Testing:** Full lint + HTTP tests after each major step
4. **Git:** Commit at each phase milestone

---

## Success Criteria

✓ Single login works for all features  
✓ Dashboard shows all module features  
✓ Navigation menu accessible from all pages  
✓ All CRUD operations work  
✓ No broken links  
✓ No missing includes  
✓ Zero PHP errors on lint  
✓ All HTTP tests pass (5/5)
