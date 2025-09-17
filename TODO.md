# TODO List for Completing Laravel Multi-Company Backend

## 1. Create Tests for Company Functionality
- [ ] Create tests/Feature/CompanyTest.php with CRUD and switching tests
- [ ] Create tests/Feature/ApiCompanyTest.php with API tests
- [ ] Create database/factories/CompanyFactory.php for test data

## 2. Create Seeders
- [ ] Create database/seeders/CompanySeeder.php
- [ ] Update database/seeders/DatabaseSeeder.php to call CompanySeeder

## 3. Update Dashboard View
- [ ] Update resources/views/dashboard.blade.php to display active company

## 4. Add API Endpoint for Active Company
- [ ] Create app/Http/Controllers/Api/UserController.php with activeCompany method
- [ ] Add GET /active-company route in routes/api.php

## 5. Ensure Middleware Application
- [x] Verify ScopeActiveCompany middleware is applied to all relevant routes

## 6. Run Tests and Verify
- [ ] Run migrations
- [ ] Run seeders
- [ ] Execute tests
- [ ] Manually test the application
