# Teferet Cosmétiques - AI Coding Agent Guide

## Project Overview
Teferet is a French-language e-commerce platform for cosmetic products built with a custom PHP MVC framework. It combines product catalog management, user authentication, shopping cart functionality, and order management with security-first design patterns.

## Architecture & Core Patterns

### MVC Structure with Security-First Design
- **Models** (`app/models/`): Database access layer using PDO with prepared statements
- **Controllers** (`app/controllers/`): Extend `BaseController` which provides sanitization, validation, rate limiting, and secure uploads
- **Views** (`app/views/`): Organized by feature (admin/, cart/, products/, user/) with modular partials
- **Entry Point** (`public/index.php`): 512-line bootstrap with extensive security headers and error logging via Monolog

### Router Implementation
Routes are defined as string mappings in `app/config/routes.php`:
```php
'GET:/products/(\d+)' => ['ProductController', 'show'],
'POST:/cart/add' => ['CartController', 'add'],
```
Pattern: `METHOD:/path/regex` maps to `[ControllerName, methodName]`. Controllers handle URL parameter extraction.

### Database Access Pattern
- Singleton `Database::getInstance()` provides shared PDO connection
- Uses prepared statements exclusively: `$db->query($sql, $params)`
- Always fetch as associative arrays (`PDO::FETCH_ASSOC`)
- Connection configured via environment variables (DB_HOST, DB_USER, DB_PASS, DB_NAME)

## Security Architecture (Critical)

### Session Management
`SecureSession` class handles all session operations:
- Auto-starts with `SecureSession::start()` in `BaseController`
- Methods: `get($key)`, `set($key, $value)`, `destroy()`, `isAuthenticated()`
- Session tokens stored in `$_SESSION` with timestamp validation
- **Never** use `$_SESSION` directly—always use `SecureSession` methods

### Authentication & Authorization
- `AuthMiddleware::requireAuth()`: Redirects unauthenticated users to `/user/login`
- `AuthMiddleware::requireAdmin()`: Checks `is_admin` flag or `role === 'admin'`
- `AuthMiddleware::requirePermission($permission)`: Verifies permission array
- Failed auth logs security events to `logs/security.log`

### CSRF Protection
- `CSRFProtection::generateToken()` creates session-bound tokens with SHA256 HMAC
- Token lifetime: 3600 seconds, max 10 tokens per session
- All forms must include hidden `csrf_token` field
- Verify with `CSRFProtection::validateToken()` before processing POST/PUT/DELETE

### Input Validation & Sanitization
**Always sanitize before storing/displaying:**
```php
$this->sanitize($data, 'email')    // Sanitizes as email
$this->sanitize($data, 'string')   // HTML-escapes with ENT_QUOTES
$this->sanitize($data, 'int')      // Filters as integer
```
**Validation rules** use string syntax:
```php
$this->validateData($_POST, [
    'email' => 'required|email',
    'age' => 'numeric|min:18|max:120'
]);
```

### File Upload Security
- `SecureUpload::upload($file, $allowedTypes)` in `BaseController::handleUpload()`
- Allowed types configured in `config.php`: jpg, png, gif, webp, pdf
- Max size: 5MB (configurable via UPLOAD_MAX_SIZE env var)
- Files stored in `public/uploads/products/` with sanitized names
- **Never trust** $_FILES['name']—use the returned sanitized filename

## Response Patterns

### JSON Responses
```php
$this->jsonResponse(['error' => 'message'], 400);  // Sets JSON header + HTTP code
$this->jsonResponse(['data' => $result], 200);
```

### Rate Limiting
```php
$this->rateLimit($identifier, $maxRequests, $timeWindow);
// Example: $this->rateLimit($_SERVER['REMOTE_ADDR'], 100, 3600);
// Throws 429 on limit exceeded
```

### Error Logging
- Security events: `log_security_event($event, $user, $level)` → `logs/security.log`
- Application errors: Monolog → `logs/app.log`
- PHP errors: → `logs/php_errors.log`

## Common Workflows

### Adding a New Protected Route
1. Define route in `routes.php`: `'POST:/admin/products' => ['AdminController', 'createProduct']`
2. Add method to controller extending `BaseController`
3. Call `AuthMiddleware::requireAdmin()` at method start
4. Validate input: `$this->validateData($_POST, ['name' => 'required|min:3', ...])`
5. Sanitize: `$name = $this->sanitize($_POST['name'], 'string')`
6. Query: `$db->query($sql, [$sanitized_value])`
7. Log security event on success/failure

### Processing Form Data
1. Include CSRF token in view: `<?= CSRFProtection::getTokenField() ?>`
2. Validate CSRF in controller: `CSRFProtection::validateToken($_POST['csrf_token'] ?? '')`
3. Sanitize each input according to type (email/int/string)
4. Apply domain validation rules (min/max length, numeric ranges)
5. Return JSON or redirect with flash message via `SecureSession::set()`

### Database Queries
- **Always use prepared statements** with parameter binding
- Use `Database::getInstance()->query($sql, $params)` pattern
- Fetch results with `$result->get()` (single row) or `$result->getAll()` (multiple)
- Wrap in try-catch; log errors to app.log

## Deployment & Environment

### Configuration via `.env`
```
APP_ENV=production
DB_HOST=mysql.example.com
DB_USER=teferet_user
DB_PASS=SecurePassword123
CSRF_SECRET=YourStrongRandomString
SESSION_LIFETIME=7200
```

### Development vs Production
- `APP_ENV=development` shows errors on screen
- `APP_ENV=production` logs to file, hides error details
- Check `if ($_ENV['APP_ENV'] === 'production')` for env-specific logic

### Required Directories
- `logs/` (writable) for app.log, security.log, php_errors.log
- `public/uploads/products/` (writable) for product images

## Key Files Reference
- **Route definitions**: `app/config/routes.php`
- **Base controller**: `app/controllers/BaseController.php` (sanitize, validate, jsonResponse, handleUpload, rateLimit)
- **Session**: `app/config/SecureSession.php`
- **Auth**: `app/middleware/AuthMiddleware.php`
- **CSRF**: `app/utils/CSRFProtection.php`
- **Database**: `app/models/Database.php` (singleton, prepared statements)
- **Bootstrap**: `public/index.php` (security headers, Monolog setup, routing)

## Code Style Notes
- French comments and variable names throughout (e.g., `$utilisateur`, `// Vérifier`)
- PSR-4 autoloading under `Teferet\` namespace (see composer.json)
- No framework helper functions—always fully qualify class names
- Form labels and validation messages in French
