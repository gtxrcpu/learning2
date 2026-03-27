# Design Document: Pengujian Komprehensif Modul Tryout

## Overview

Dokumen ini menjelaskan desain pengujian komprehensif untuk modul tryout dalam sistem pembelajaran online berbasis Laravel. Pengujian akan mencakup functional testing, integration testing, performance testing, dan data integrity validation. Hasil pengujian akan didokumentasikan dalam format markdown untuk review sebelum deployment ke production.

Pendekatan pengujian menggunakan kombinasi:
- **PHPUnit** untuk unit dan integration testing
- **Laravel Testing Utilities** untuk HTTP testing dan database assertions
- **Manual Testing** untuk UI/UX validation
- **Performance Profiling** menggunakan Laravel Debugbar dan custom metrics
- **Database Query Analysis** untuk integrity validation

## Architecture

### Testing Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    Test Orchestrator                         │
│  (Koordinasi eksekusi test suite dan report generation)     │
└─────────────────────────────────────────────────────────────┘
                            │
        ┌───────────────────┼───────────────────┐
        │                   │                   │
┌───────▼────────┐  ┌──────▼──────┐  ┌────────▼────────┐
│  Unit Tests    │  │ Integration │  │  Performance    │
│  - Models      │  │  Tests      │  │  Tests          │
│  - Services    │  │  - HTTP     │  │  - Response     │
│  - Validators  │  │  - Database │  │    Time         │
└────────────────┘  └─────────────┘  └─────────────────┘
        │                   │                   │
        └───────────────────┼───────────────────┘
                            │
                ┌───────────▼───────────┐
                │  Test Report          │
                │  Generator            │
                │  (Markdown Output)    │
                └───────────────────────┘
```

### Test Execution Flow

1. **Setup Phase**: Prepare test database, seed data, clear cache
2. **Execution Phase**: Run test suites in sequence
3. **Validation Phase**: Verify results, check data integrity
4. **Reporting Phase**: Generate markdown report with findings
5. **Cleanup Phase**: Reset database, clear test artifacts

## Components and Interfaces

### 1. Test Suite Manager

**Responsibility**: Koordinasi eksekusi semua test suites

**Interface**:
```php
class TestSuiteManager
{
    public function runAllTests(): TestResults;
    public function runTestSuite(string $suiteName): TestResults;
    public function generateReport(TestResults $results): string;
}
```

**Methods**:
- `runAllTests()`: Eksekusi semua test suites secara berurutan
- `runTestSuite($suiteName)`: Eksekusi test suite spesifik
- `generateReport($results)`: Generate markdown report dari hasil test

### 2. Soal Input Tester

**Responsibility**: Testing fitur input soal (single dan bulk mode)

**Interface**:
```php
class SoalInputTester extends TestCase
{
    public function testCreateSoalPilihanGandaValid(): void;
    public function testCreateSoalEssayValid(): void;
    public function testCreateSoalWithEmptyQuestion(): void;
    public function testCreateSoalWithInsufficientOptions(): void;
    public function testCreateSoalWithoutCorrectAnswer(): void;
    public function testUploadQuestionImageValid(): void;
    public function testUploadQuestionImageInvalid(): void;
    public function testSoalCreationUpdatesJumlahSoal(): void;
    public function testSoalCreationLogsActivity(): void;
}
```

### 3. Bulk Upload Tester

**Responsibility**: Testing fitur bulk upload soal

**Interface**:
```php
class BulkUploadTester extends TestCase
{
    public function testBulkUploadExcelValid(): void;
    public function testBulkUploadCsvWithPipeDelimiter(): void;
    public function testBulkUploadWordValid(): void;
    public function testBulkUploadInvalidHeader(): void;
    public function testBulkUploadDetectsDuplicateInDatabase(): void;
    public function testBulkUploadDetectsDuplicateInFile(): void;
    public function testBulkUploadInvalidAnswerKey(): void;
    public function testBulkUploadEmptyOptions(): void;
    public function testBulkUploadSavesOnlyValidQuestions(): void;
    public function testBulkUploadCreatesBackupFile(): void;
    public function testBulkUploadPerformance100Questions(): void;
}
```

### 4. Jawaban Input Tester

**Responsibility**: Testing fitur input jawaban siswa

**Interface**:
```php
class JawabanInputTester extends TestCase
{
    public function testAnswerSingleChoiceQuestion(): void;
    public function testAnswerMultipleChoiceQuestion(): void;
    public function testUpdateExistingAnswer(): void;
    public function testAnswerEssayQuestion(): void;
    public function testAnswerWithInvalidSessionToken(): void;
    public function testAnswerUpdatesSisaWaktu(): void;
    public function testAnswerUpdatesLastActivity(): void;
    public function testAnswerUpdatesState(): void;
}
```

### 5. Database Integrity Tester

**Responsibility**: Testing integritas transaksi dan data consistency

**Interface**:
```php
class DatabaseIntegrityTester extends TestCase
{
    public function testSoalCreationIsTransactional(): void;
    public function testTransactionRollbackOnFailure(): void;
    public function testSoalDeletionCascades(): void;
    public function testSoalDeletionUpdatesJumlahSoal(): void;
    public function testTryoutFinishIsAtomic(): void;
    public function testConcurrentAnswerSubmission(): void;
    public function testForeignKeyConstraints(): void;
    public function testDataTypeConsistency(): void;
}
```

### 6. Activity Logger Tester

**Responsibility**: Testing activity logging functionality

**Interface**:
```php
class ActivityLoggerTester extends TestCase
{
    public function testSoalCreationLogged(): void;
    public function testSoalUpdateLogged(): void;
    public function testSoalDeletionLogged(): void;
    public function testAnswerSubmissionLogged(): void;
    public function testTryoutStartLogged(): void;
    public function testTryoutFinishLogged(): void;
    public function testLogIncludesIpAndUserAgent(): void;
    public function testLogFiltersSensitiveData(): void;
}
```

### 7. Performance Tester

**Responsibility**: Testing response time dan performa sistem

**Interface**:
```php
class PerformanceTester extends TestCase
{
    public function testTryoutListResponseTime(): void;
    public function testTryoutStartResponseTime(): void;
    public function testAnswerSaveResponseTime(): void;
    public function testBulkUpload100QuestionsResponseTime(): void;
    public function testTryoutFinishResponseTime(): void;
    public function testCacheImprovesPerformance(): void;
    public function testDatabaseQueryOptimization(): void;
    
    private function measureResponseTime(callable $action): float;
}
```

### 8. Data Integrity Validator

**Responsibility**: Validasi integritas data di database

**Interface**:
```php
class DataIntegrityValidator extends TestCase
{
    public function testJawabanHasValidSoalId(): void;
    public function testPengumpulanHasValidForeignKeys(): void;
    public function testJumlahSoalMatchesActualCount(): void;
    public function testTotalNilaiMatchesPengumpulanSum(): void;
    public function testMultipleAnswerHasMinimumCorrect(): void;
    public function testAllPengumpulanHaveNilai(): void;
    public function testNoOrphanedRecords(): void;
}
```

### 9. Edge Case Tester

**Responsibility**: Testing edge cases dan error handling

**Interface**:
```php
class EdgeCaseTester extends TestCase
{
    public function testBulkUploadOversizedFile(): void;
    public function testUnauthorizedTryoutAccess(): void;
    public function testAnswerSubmissionAfterTimeout(): void;
    public function testAnswerSubmissionForFinishedTryout(): void;
    public function testDatabaseConnectionFailure(): void;
    public function testCorruptBulkUploadFile(): void;
    public function testSpecialCharactersInQuestion(): void;
    public function testVeryLongEssayAnswer(): void;
}
```

### 10. Report Generator

**Responsibility**: Generate markdown report dari hasil testing

**Interface**:
```php
class ReportGenerator
{
    public function __construct(TestResults $results);
    
    public function generateExecutiveSummary(): string;
    public function generateTestCasesList(): string;
    public function generateBugList(): string;
    public function generatePerformanceMetrics(): string;
    public function generateDataIntegrityReport(): string;
    public function generateActivityLogSamples(): string;
    public function generateRecommendations(): string;
    public function generateConclusion(): string;
    
    public function saveReport(string $filename): void;
}
```

## Data Models

### TestResults

```php
class TestResults
{
    public int $totalTests;
    public int $passedTests;
    public int $failedTests;
    public int $skippedTests;
    public float $executionTime;
    public array $testCases;      // Array of TestCase objects
    public array $bugs;           // Array of Bug objects
    public array $performanceMetrics;
    public array $integrityChecks;
    public array $activityLogs;
    public string $environment;
    public string $tester;
    public DateTime $testDate;
}
```

### TestCase

```php
class TestCase
{
    public string $name;
    public string $description;
    public string $status;        // 'pass', 'fail', 'skip'
    public ?string $errorMessage;
    public float $executionTime;
    public array $assertions;
}
```

### Bug

```php
class Bug
{
    public string $id;
    public string $title;
    public string $description;
    public string $severity;      // 'critical', 'high', 'medium', 'low'
    public string $category;      // 'functional', 'performance', 'data', 'security'
    public string $stepsToReproduce;
    public ?string $expectedBehavior;
    public ?string $actualBehavior;
    public ?string $screenshot;
}
```

### PerformanceMetric

```php
class PerformanceMetric
{
    public string $operation;
    public float $averageTime;
    public float $minTime;
    public float $maxTime;
    public float $threshold;
    public bool $passed;
    public int $sampleSize;
}
```

### IntegrityCheck

```php
class IntegrityCheck
{
    public string $checkName;
    public string $query;
    public mixed $expectedResult;
    public mixed $actualResult;
    public bool $passed;
    public ?string $errorMessage;
}
```

## Testing Strategy

### Test Environment Setup

1. **Database**: Gunakan SQLite in-memory untuk speed, atau MySQL test database untuk production-like testing
2. **Seeding**: Seed data minimal untuk testing (institusi, users, tugas, sesi)
3. **Cache**: Clear cache sebelum setiap test suite
4. **Storage**: Gunakan fake storage untuk file uploads

### Test Data Preparation

```php
// Base test data
$institusi = Institusi::factory()->create();
$admin = User::factory()->admin()->create(['institusi_id' => $institusi->id]);
$siswa = User::factory()->siswa()->create(['institusi_id' => $institusi->id]);
$tugas = Tugas::factory()->create(['institusi_id' => $institusi->id]);
$sesi = Sesi::factory()->create(['tugas_id' => $tugas->id]);
```

### Test Execution Order

1. **Unit Tests** (Models, Services, Validators)
2. **Integration Tests** (HTTP Controllers, Database)
3. **Performance Tests** (Response Time, Query Optimization)
4. **Data Integrity Tests** (Foreign Keys, Consistency)
5. **Edge Case Tests** (Error Handling, Security)

### Assertion Strategies

**Database Assertions**:
```php
$this->assertDatabaseHas('soal', ['konten' => 'Test Question']);
$this->assertDatabaseCount('jawaban', 4);
$this->assertDatabaseMissing('soal', ['id' => $deletedId]);
```

**HTTP Assertions**:
```php
$response->assertStatus(200);
$response->assertJson(['success' => true]);
$response->assertRedirect(route('admin.tugas.edit', $tugas->id));
```

**Performance Assertions**:
```php
$this->assertLessThan(0.5, $responseTime, 'Response time should be under 500ms');
```

**Data Integrity Assertions**:
```php
$this->assertEquals($expectedCount, $actualCount, 'Jumlah soal mismatch');
$this->assertNull($orphanedRecord, 'Found orphaned record');
```

### Mock and Fake Usage

```php
// Fake Storage for file uploads
Storage::fake('public');
Storage::fake('local');

// Mock external services if any
$this->mock(ExternalService::class, function ($mock) {
    $mock->shouldReceive('method')->andReturn('value');
});
```

## Error Handling

### Test Failure Handling

1. **Capture Error Details**: Log full error message, stack trace, dan context
2. **Screenshot on Failure**: Untuk UI tests, capture screenshot
3. **Database State**: Dump relevant database state saat failure
4. **Continue Execution**: Jangan stop di first failure, run semua tests

### Exception Handling in Tests

```php
public function testExceptionHandling(): void
{
    $this->expectException(ValidationException::class);
    $this->expectExceptionMessage('Expected error message');
    
    // Code that should throw exception
}
```

### Error Logging

```php
try {
    // Test code
} catch (\Exception $e) {
    Log::error('Test failed', [
        'test' => $this->getName(),
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ]);
    throw $e;
}
```

## Report Format

### Markdown Report Structure

```markdown
# Laporan Pengujian Modul Tryout

## Ringkasan Eksekutif
- Status: PASS/FAIL
- Total Tests: X
- Passed: Y
- Failed: Z
- Execution Time: T seconds

## Detail Test Cases
### 1. Input Soal Single Mode
- [✓] Test 1: Description
- [✗] Test 2: Description (Error: ...)

## Bug yang Ditemukan
### BUG-001: Critical - Title
- Severity: Critical
- Category: Functional
- Description: ...
- Steps to Reproduce: ...

## Performa Sistem
| Operation | Avg Time | Threshold | Status |
|-----------|----------|-----------|--------|
| List Tryout | 250ms | 500ms | ✓ PASS |

## Integritas Data
- [✓] Foreign key constraints valid
- [✓] No orphaned records
- [✗] Jumlah soal mismatch in 2 sesi

## Activity Logging
Sample logs:
```json
{
  "action": "created",
  "model_type": "Soal",
  ...
}
```

## Rekomendasi
1. Fix critical bugs before deployment
2. Optimize query X for better performance
3. Add index on column Y

## Kesimpulan
System is READY/NOT READY for production deployment.

---
Tested by: [Tester Name]
Date: [Test Date]
Environment: [Test Environment]
```
