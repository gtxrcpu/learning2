# Test Environment Setup

This document describes the test environment setup for the Tryout module comprehensive testing.

## Overview

The test environment is configured to use SQLite in-memory database for fast test execution. All tests extend from base test classes that provide common setup and helper methods.

## Configuration

### PHPUnit Configuration (`phpunit.xml`)

- **Database**: SQLite in-memory (`:memory:`)
- **Cache**: Array driver (no persistent cache)
- **Queue**: Sync (immediate execution)
- **Session**: Array driver
- **Mail**: Array driver (captured, not sent)
- **Storage**: Fake storage for file uploads

### Test Database

Tests use SQLite in-memory database which is:
- Fast (no disk I/O)
- Isolated (each test gets fresh database)
- Automatically cleaned up after tests

## Base Test Classes

### `Tests\TestCase`

Base class for all tests with common functionality:

**Helper Methods:**
- `createInstitusi()` - Create test institution
- `createAdmin()` - Create admin/guru user
- `createStudent()` - Create student/siswa user
- `createTugas()` - Create test tugas/tryout
- `createSesi()` - Create test session
- `actingAsAdmin()` - Authenticate as admin
- `actingAsStudent()` - Authenticate as student
- `measureTime()` - Measure execution time
- `assertResponseTimeUnder()` - Assert response time threshold
- `createTestFile()` - Create test file for uploads
- `createTestImage()` - Create test image for uploads

**Features:**
- Automatic database refresh before each test
- Fake storage configuration
- Cache clearing

### `Tests\Feature\Tryout\TryoutTestCase`

Specialized base class for Tryout module tests:

**Pre-configured Data:**
- `$institusi` - Test institution
- `$admin` - Test admin user
- `$student` - Test student user
- `$tugas` - Test tugas
- `$sesi` - Test session

**Helper Methods:**
- `createSoalWithJawaban()` - Create question with answers
- `createMultipleSoal()` - Create multiple questions
- `createTryoutSession()` - Create student tryout session
- `assertActivityLogged()` - Assert activity log exists
- `assertJumlahSoalCorrect()` - Assert question count matches
- `createBulkUploadCsvContent()` - Create CSV content for bulk upload

## Factories

All models have factories for easy test data generation:

### Available Factories

- `InstitusiFactory` - Create institutions
- `UserFactory` - Create users (admin, siswa, superadmin)
- `TugasFactory` - Create tugas (active, inactive, ended)
- `SesiFactory` - Create sessions
- `SoalFactory` - Create questions (multiple choice, essay)
- `JawabanFactory` - Create answers (correct, incorrect)
- `TryoutSiswaFactory` - Create tryout sessions (in progress, finished)
- `PengumpulanFactory` - Create submissions (correct, incorrect, essay)
- `ActivityLogFactory` - Create activity logs

### Factory Usage Examples

```php
// Create a simple institusi
$institusi = Institusi::factory()->create();

// Create an admin user
$admin = User::factory()->admin()->create([
    'institusi_id' => $institusi->id,
]);

// Create an active tugas
$tugas = Tugas::factory()->active()->create([
    'institusi_id' => $institusi->id,
    'user_id' => $admin->id,
]);

// Create a soal with jawaban
$soal = Soal::factory()->create(['sesi_id' => $sesi->id]);
Jawaban::factory()->count(4)->create(['soal_id' => $soal->id]);
```

## Test Seeder

`TestSeeder` provides a complete test dataset:
- 1 test institution
- 1 admin user
- 5 student users
- 1 active tugas
- 1 session with 5 questions (each with 4 answers)

Usage:
```php
$this->seed(TestSeeder::class);
```

## Running Tests

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suite
```bash
php artisan test tests/Feature/Tryout/
```

### Run Specific Test File
```bash
php artisan test tests/Feature/Tryout/SetupTest.php
```

### Run Specific Test Method
```bash
php artisan test --filter test_database_migrations_run_successfully
```

### Run with Coverage
```bash
php artisan test --coverage
```

## Writing New Tests

### Example Test Structure

```php
<?php

namespace Tests\Feature\Tryout;

class MyNewTest extends TryoutTestCase
{
    /**
     * Test description.
     */
    public function test_something_works(): void
    {
        // Arrange - setup test data
        $soal = $this->createSoalWithJawaban();
        
        // Act - perform action
        $response = $this->actingAsAdmin()
            ->post('/admin/soal', [
                'konten' => 'Test question?',
            ]);
        
        // Assert - verify results
        $response->assertStatus(200);
        $this->assertDatabaseHas('soal', [
            'konten' => 'Test question?',
        ]);
    }
}
```

## Best Practices

1. **Use Factories**: Always use factories instead of manual model creation
2. **Extend TryoutTestCase**: For tryout-related tests, extend TryoutTestCase
3. **Clean Tests**: Each test should be independent and not rely on other tests
4. **Descriptive Names**: Use descriptive test method names (test_what_when_then)
5. **Arrange-Act-Assert**: Follow AAA pattern for test structure
6. **Use Helpers**: Leverage helper methods from base test classes
7. **Assert Specifically**: Use specific assertions (assertDatabaseHas, assertStatus, etc.)

## Troubleshooting

### Tests Failing Due to Database Issues

If tests fail with database errors:
1. Check that migrations are compatible with SQLite
2. Ensure ENUM fields use valid values
3. Verify foreign key constraints are correct

### Slow Tests

If tests are running slowly:
1. Use in-memory SQLite (already configured)
2. Minimize database queries in tests
3. Use factories efficiently
4. Consider using database transactions

### File Upload Tests

For file upload tests:
- Storage is automatically faked in setUp()
- Use `createTestFile()` or `createTestImage()` helpers
- Files are not actually written to disk

## Migration Compatibility

Some migrations have been updated for SQLite compatibility:
- ENUM modifications check for SQLite and skip if needed
- Column additions check if column exists before adding
- Use Laravel's Schema builder instead of raw SQL when possible
