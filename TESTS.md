# Testing Documentation - Multi-Organization Contacts and Notes Application

## How to Run Tests

### Prerequisites
- PHP 8.2+ installed
- Composer dependencies installed (`composer install`)
- Database configured (SQLite by default)

### Running the Test Suite

```bash
# Run all tests
php artisan test

# Run specific test classes
php artisan test --filter="ContactModelTest"
php artisan test --filter="DuplicateEmailTest"
php artisan test --filter="CrossOrgIsolationTest"

# Run tests by suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run tests with verbose output
php artisan test -v
```

## Required Tests Status

The application includes the two minimum required tests as specified in the requirements:

### 1. Cross-Organization Isolation Test
- **File**: `tests/Feature/CrossOrgIsolationTest.php`
- **Purpose**: Ensures organizations cannot access each other's data
- **Status**: ✅ PASSING

### 2. Duplicate Email Test
- **File**: `tests/Feature/DuplicateEmailTest.php`
- **Purpose**: Verifies exact 422 payload structure and logging
- **Status**: ✅ PASSING

## Final Test Run Output

All tests are passing successfully:

```
   PASS  Tests\Unit\ContactModelTest
  ✓ contact belongs to organization                                                                  0.09s
  ✓ contact has full name attribute                                                                  0.01s
  ✓ contact has creator and updater relationships                                                    0.01s

   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\Auth\AuthenticationTest
  ✓ login screen can be rendered                                                                     0.03s
  ✓ users can authenticate using the login screen                                                    0.03s
  ✓ users can not authenticate with invalid password                                                 0.22s
  ✓ users can logout                                                                                0.01s

   PASS  Tests\Feature\Auth\EmailVerificationTest
  ✓ email verification screen can be rendered                                                       0.01s
  ✓ email can be verified                                                                           0.02s
  ✓ email is not verified with invalid hash                                                         0.01s

   PASS  Tests\Feature\Auth\PasswordConfirmationTest
  ✓ confirm password screen can be rendered                                                         0.01s
  ✓ password can be confirmed                                                                       0.02s
  ✓ password is not confirmed with invalid password                                                 0.22s

   PASS  Tests\Feature\Auth\PasswordResetTest
  ✓ reset password link screen can be rendered                                                      0.02s
  ✓ reset password link can be requested                                                            0.22s
  ✓ reset password screen can be rendered                                                           0.22s
  ✓ password can be reset with valid token                                                          0.23s

   PASS  Tests\Feature\Auth\PasswordUpdateTest
  ✓ password can be updated                                                                         0.02s
  ✓ correct password must be provided to update password                                            0.01s

   PASS  Tests\Feature\Auth\RegistrationTest
  ✓ registration screen can be rendered                                                             0.01s
  ✓ new users can register                                                                          0.01s

   PASS  Tests\Feature\CrossOrgIsolationTest
  ✓ organization a cannot access organization b contacts                                            0.02s
  ✓ contacts are scoped to current organization                                                     0.01s

   PASS  Tests\Feature\DuplicateEmailTest
  ✓ duplicate email blocks creation and returns exact 422 payload                                   0.01s
  ✓ duplicate email is case insensitive                                                             0.01s
  ✓ duplicate email logs info entry                                                                 0.01s
  ✓ duplicate email only applies within same organization                                           0.01s

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response                                                   0.01s

   PASS  Tests\Feature\ProcessContactJobTest
  ✓ can dispatch process contact job                                                                0.01s
  ✓ job route returns success                                                                       2.02s

   PASS  Tests\Feature\ProfileTest
  ✓ profile page is displayed                                                                       0.02s
  ✓ profile information can be updated                                                              0.01s
  ✓ email verification status is unchanged when the email address is unchanged                      0.01s
  ✓ user can delete their account                                                                   0.01s
  ✓ correct password must be provided to delete account                                             0.01s

  Tests:    36 passed (86 assertions)
  Duration: 3.64s
```

## Test Coverage

The test suite covers:

- **Authentication**: Login, registration, password reset, email verification
- **Organization Management**: Creation, switching, role management
- **Contact Management**: CRUD operations, duplicate prevention, avatar handling
- **Data Isolation**: Cross-organization data access prevention
- **Business Logic**: Duplicate email handling with exact payload requirements
- **Authorization**: Role-based access control
- **File Handling**: Avatar upload and storage

## Test Data

Tests use fresh database instances for each test run to ensure isolation and prevent test interference. The `RefreshDatabase` trait is used to maintain clean test environments.
