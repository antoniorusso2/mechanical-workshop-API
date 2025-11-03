# Mechanic Workshop NFC Management App - Complete TODO List

---

## **Phase 1: Project Setup & Environment Configuration**

### 1.1 Install Laravel and Dependencies

-   [✅] Create new Laravel project: `composer create-project --prefer-dist laravel/laravel workshop-api`
-   [✅] Install Laravel Sanctum for API authentication: `composer require laravel/sanctum`

### 1.2 Configure API Routes and Middleware

-   [ ] In `app/Http/Kernel.php`, ensure Sanctum middleware is added to `api` middleware group:

```php
'api' => [
    \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
    'throttle:api',
    \Illuminate\Routing\Middleware\SubstituteBindings::class,
],
```

-   [ ] Set `routes/api.php` as your primary routing file for API endpoints

---

## **Phase 2: Database Design & Models**

### 2.1 Define Database Schema

Create migrations for the following entities:

-   [ ] **Users Table** (extends default Laravel users):

    -   Fields: `id`, `name`, `email`, `password`, `role` (enum: 'admin', 'mechanic', 'customer'), `phone`, `created_at`, `updated_at`
    -   Command: `php artisan make:migration add_role_to_users_table --table=users`

-   [ ] **Cars Table**:

    -   Fields: `id`, `user_id` (foreign key to users), `make`, `model`, `year`, `license_plate`, `vin`, `created_at`, `updated_at`
    -   Command: `php artisan make:migration create_cars_table`

-   [ ] **NFC Keychains Table**:

    -   Fields: `id`, `car_id` (foreign key to cars), `encrypted_data` (text), `is_readonly` (boolean, default false), `created_at`, `updated_at`
    -   Command: `php artisan make:migration create_nfc_keychains_table`

-   [ ] **Interventions Table**:
    -   Fields: `id`, `car_id` (foreign key), `mechanic_id` (foreign key to users), `intervention_date`, `description` (text), `parts_used` (text), `cost` (decimal), `notes` (text), `created_at`, `updated_at`
    -   Command: `php artisan make:migration create_interventions_table`

**Documentation Reference:**

-   Migrations define your database structure. Use foreign keys to establish relationships between entities.
-   Run `php artisan migrate` after creating all migrations.

---

### 2.2 Create Eloquent Models

-   [ ] Create User model (already exists, modify): `php artisan make:model User`

    -   Add `HasApiTokens` trait from Sanctum
    -   Define relationships: `cars()`, `interventions()` (as mechanic)

-   [ ] Create Car model: `php artisan make:model Car`

    -   Define relationships: `user()`, `nfcKeychain()`, `interventions()`

-   [ ] Create NFCKeychain model: `php artisan make:model NFCKeychain`

    -   Define relationship: `car()`

-   [ ] Create Intervention model: `php artisan make:model Intervention`
    -   Define relationships: `car()`, `mechanic()`

**Documentation Reference:**

-   Eloquent models represent database tables and define relationships (hasMany, belongsTo, etc.).

---

## **Phase 3: Authentication & Authorization**

### 3.1 Implement User Registration and Login

-   [ ] Create AuthController: `php artisan make:controller Api/AuthController`
-   [ ] Implement `register()` method (validate input, create user, return success)
-   [ ] Implement `login()` method (validate credentials, issue Sanctum token, return token)
    -   Example: `$token = $user->createToken('auth-token')->plainTextToken;`
-   [ ] Implement `logout()` method (revoke current token)
    -   Example: `$request->user()->currentAccessToken()->delete();`

**Documentation Reference:**

-   Sanctum's `createToken()` issues API tokens; tokens are included in requests via `Authorization: Bearer {token}` header.

---

### 3.2 Implement Role-Based Access Control (RBAC)

-   [ ] Create middleware for role checking: `php artisan make:middleware CheckRole`
-   [ ] In middleware, check if authenticated user has required role
-   [ ] Register middleware in `app/Http/Kernel.php`
-   [ ] Apply middleware to routes requiring specific roles (admin, mechanic, customer)

**Documentation Reference:**

-   RBAC restricts access based on user roles, ensuring only authorized users can perform certain actions.

---

### 3.3 Implement Token Scopes (Optional but Recommended)

-   [ ] When issuing tokens, specify scopes based on user role:
    -   Example: `$user->createToken('auth-token', ['view-interventions'])->plainTextToken;`
-   [ ] Use `tokenCan()` to check token abilities in controllers

---

## **Phase 4: NFC Data Encryption & Decryption**

### 4.1 Implement Encryption Logic

-   [ ] Create EncryptionService class: `php artisan make:service EncryptionService` (or place in `app/Services`)
-   [ ] Implement `encryptNFCData($data)` method using Laravel's `Crypt` facade or AES encryption
    -   Example: `return encrypt(json_encode($data));`
-   [ ] Implement `decryptNFCData($encryptedData)` method
    -   Example: `return json_decode(decrypt($encryptedData), true);`

**Documentation Reference:**

-   NFC data should be encrypted before writing to prevent tampering and protect user privacy.
-   Use AES or combination of AES + RSA for robust encryption.

---

### 4.2 API Endpoints for NFC Management

-   [ ] Create NFCController: `php artisan make:controller Api/NFCController`
-   [ ] `writeNFC()`: Accepts car/customer info, encrypts it, stores in `nfc_keychains` table, returns encrypted data for writing to physical NFC
-   [ ] `setReadonly()`: Sets `is_readonly` flag to true for a keychain
-   [ ] `authenticateViaNFC()`: Accepts decrypted NFC data, validates customer/car, issues access token

**Documentation Reference:**

-   NFC keychains store encrypted identifiers, not tokens directly, for security.
-   Tokens are issued after NFC data is validated by backend.

---

## **Phase 5: Core API Endpoints (CRUD Operations)**

### 5.1 Users Management

-   [ ] Create UserController: `php artisan make:controller Api/UserController`
-   [ ] Implement `index()` (list users, admin only)
-   [ ] Implement `show($id)` (view user details)
-   [ ] Implement `update($id)` (update user info)
-   [ ] Implement `destroy($id)` (delete user, admin only)

---

### 5.2 Cars Management

-   [ ] Create CarController: `php artisan make:controller Api/CarController`
-   [ ] Implement `index()` (list cars for authenticated user or all for admin)
-   [ ] Implement `store()` (create new car, mechanic/admin only)
-   [ ] Implement `show($id)` (view car details)
-   [ ] Implement `update($id)` (update car info)
-   [ ] Implement `destroy($id)` (delete car)

---

### 5.3 Interventions Management

-   [ ] Create InterventionController: `php artisan make:controller Api/InterventionController`
-   [ ] Implement `index()` (list interventions for a car or customer)
-   [ ] Implement `store()` (create intervention, mechanic only)
-   [ ] Implement `show($id)` (view intervention details)
-   [ ] Implement `update($id)` (update intervention, mechanic only)
-   [ ] Implement `destroy($id)` (delete intervention, admin only)

---

### 5.4 Input Validation

-   [ ] Create Form Requests for validation: `php artisan make:request StoreCarRequest`, etc.
-   [ ] Define validation rules in each request class
-   [ ] Use requests in controllers to validate input automatically

**Documentation Reference:**

-   Form Requests centralize validation logic and keep controllers clean.

---

## **Phase 6: Admin Dashboard (Frontend)**

### 6.1 Choose Frontend Approach

-   [ ] Option A: Use Laravel Blade + Livewire for integrated admin panel
-   [ ] Option B: Use Inertia.js + Vue/React for SPA-like admin panel
-   [ ] Option C: Build separate React/Vue app that consumes API

---

### 6.2 Implement Admin Features

-   [ ] User management interface (list, create, edit, delete users)
-   [ ] Car management interface
-   [ ] NFC keychain registration and management
-   [ ] Token issuance and revocation interface
-   [ ] Intervention viewing and editing

**Documentation Reference:**

-   Admin dashboard should be protected by authentication and admin role middleware.

---

## **Phase 7: Customer/Mechanic App (Mobile/Web)**

### 7.1 Choose Platform

-   [ ] Option A: Progressive Web App (PWA) with React/Vue
-   [ ] Option B: Cross-platform mobile app with React Native or Flutter

---

### 7.2 Implement NFC Scanning

-   [ ] Integrate NFC reading libraries (Web NFC API for PWA, platform-specific for native apps)
-   [ ] Read encrypted data from NFC keychain
-   [ ] Send decrypted data to backend for authentication
-   [ ] Store received token securely in app

---

### 7.3 Implement Customer Features

-   [ ] Login via NFC or username/password
-   [ ] View car details
-   [ ] View intervention history
-   [ ] View upcoming maintenance reminders (optional)

---

### 7.4 Implement Mechanic Features

-   [ ] Login interface
-   [ ] Scan and register NFC keychains
-   [ ] Add new interventions
-   [ ] View customer car history

---

## **Phase 8: Security Hardening**

### 8.1 Token Management

-   [ ] Set token expiration policies
-   [ ] Implement token refresh mechanism if needed
-   [ ] Add rate limiting to authentication endpoints to prevent brute force

---

### 8.2 Data Protection

-   [ ] Ensure HTTPS is enforced in production
-   [ ] Validate and sanitize all user inputs
-   [ ] Use prepared statements (Eloquent does this by default)
-   [ ] Implement CORS policies appropriately

---

### 8.3 Audit and Logging

-   [ ] Log authentication attempts
-   [ ] Log token issuance and revocation
-   [ ] Log critical operations (car registration, intervention creation)

---

## **Phase 9: Testing**

### 9.1 Unit Tests

-   [ ] Write tests for models and relationships: `php artisan make:test UserTest --unit`
-   [ ] Test encryption/decryption logic
-   [ ] Test token generation and validation

---

### 9.2 Feature/Integration Tests

-   [ ] Test API endpoints (authentication, CRUD operations)
-   [ ] Test role-based access control
-   [ ] Test NFC authentication flow

---

### 9.3 Manual Testing

-   [ ] Test NFC reading/writing with physical devices
-   [ ] Test admin dashboard workflows
-   [ ] Test customer and mechanic app flows

---

## **Phase 10: Deployment**

### 10.1 Prepare Production Environment

-   [ ] Choose hosting provider (DigitalOcean, AWS, Linode, etc.)
-   [ ] Set up server with PHP, MySQL, Nginx/Apache
-   [ ] Configure `.env` for production (database, app key, mail settings)

---

### 10.2 Deploy Backend

-   [ ] Push code to Git repository
-   [ ] Deploy Laravel app to server
-   [ ] Run migrations on production database
-   [ ] Set up SSL certificate (Let's Encrypt)

---

### 10.3 Deploy Frontend

-   [ ] Build frontend app (if separate)
-   [ ] Deploy to hosting (Vercel, Netlify for static/PWA, or server)

---

### 10.4 Monitor and Maintain

-   [ ] Set up error monitoring (Sentry, Bugsnag)
-   [ ] Monitor server performance
-   [ ] Regularly update dependencies and security patches

---

## **Phase 11: Optional Enhancements**

-   [ ] Implement WebSockets for real-time notifications
-   [ ] Add analytics dashboard for workshop managers
-   [ ] Add email/SMS notifications for upcoming maintenance
-   [ ] Add multi-language support
-   [ ] Implement backup and recovery procedures

---

**End of TODO List**

This comprehensive roadmap provides a systematic approach to building your mechanic workshop NFC management system. Work through each phase methodically, testing as you go, and you'll create a professional, secure application that demonstrates your backend development skills.
