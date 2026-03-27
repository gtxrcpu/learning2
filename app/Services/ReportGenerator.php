<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

/**
 * ReportGenerator
 *
 * Generates a comprehensive Markdown report from tryout module test results.
 * Covers Requirements 9.1 – 9.10.
 */
class ReportGenerator
{
    /** @var array Raw test-results data */
    private array $results;

    public function __construct(array $results)
    {
        $this->results = $results;
    }

    // -------------------------------------------------------------------------
    // Public section generators (Requirements 9.1 – 9.8)
    // -------------------------------------------------------------------------

    /** Req 9.1 – Ringkasan eksekutif */
    public function generateExecutiveSummary(): string
    {
        $r = $this->results;
        $status = $r['failed_tests'] === 0 ? '✅ PASS' : '❌ FAIL';
        $passRate = $r['total_tests'] > 0
            ? round(($r['passed_tests'] / $r['total_tests']) * 100, 1)
            : 0;

        return <<<MD
## Ringkasan Eksekutif

| Item | Nilai |
|------|-------|
| **Status Keseluruhan** | {$status} |
| **Total Test Cases** | {$r['total_tests']} |
| **Passed** | {$r['passed_tests']} ✅ |
| **Failed** | {$r['failed_tests']} ❌ |
| **Skipped** | {$r['skipped_tests']} ⏭ |
| **Total Assertions** | {$r['total_assertions']} |
| **Pass Rate** | {$passRate}% |
| **Execution Time** | {$r['execution_time']}s |
| **Test Environment** | {$r['environment']} |
| **Tester** | {$r['tester']} |
| **Tanggal Pengujian** | {$r['test_date']} |

MD;
    }

    /** Req 9.2 – Daftar test cases dengan status */
    public function generateTestCasesList(): string
    {
        $output = "## Detail Test Cases\n\n";

        foreach ($this->results['test_suites'] as $suite) {
            $output .= "### {$suite['name']}\n\n";
            $output .= "_{$suite['description']}_\n\n";
            foreach ($suite['tests'] as $test) {
                $icon = match ($test['status']) {
                    'pass' => '✅',
                    'fail' => '❌',
                    'skip' => '⏭',
                    default => '❓',
                };
                $line = "- [{$icon}] **{$test['name']}** ({$test['time']}s)";
                if (!empty($test['note'])) {
                    $line .= "\n  > _{$test['note']}_";
                }
                $output .= $line . "\n";
            }
            $output .= "\n";
        }

        return $output;
    }

    /** Req 9.3 – Daftar bug dengan severity */
    public function generateBugList(): string
    {
        $bugs = $this->results['bugs'] ?? [];

        if (empty($bugs)) {
            return "## Bug yang Ditemukan\n\n> **Tidak ada bug kritikal yang ditemukan.** Semua test cases berhasil dijalankan.\n\n";
        }

        $output = "## Bug yang Ditemukan\n\n";
        foreach ($bugs as $bug) {
            $output .= <<<MD
### {$bug['id']}: [{$bug['severity']}] {$bug['title']}

| Field | Detail |
|-------|--------|
| **Severity** | {$bug['severity']} |
| **Kategori** | {$bug['category']} |
| **Deskripsi** | {$bug['description']} |
| **Steps to Reproduce** | {$bug['steps']} |
| **Expected** | {$bug['expected']} |
| **Actual** | {$bug['actual']} |

MD;
        }

        return $output;
    }

    /** Req 9.4 – Tabel performa sistem */
    public function generatePerformanceMetrics(): string
    {
        $metrics = $this->results['performance_metrics'];

        $output = "## Performa Sistem\n\n";
        $output .= "| Operasi | SLA Produksi | Threshold Test (2×) | Hasil Test | Status |\n";
        $output .= "|---------|-------------|---------------------|-----------|--------|\n";

        foreach ($metrics as $m) {
            $status = $m['passed'] ? '✅ PASS' : '❌ FAIL';
            $output .= "| {$m['operation']} | {$m['sla']} | {$m['threshold']} | {$m['result']} | {$status} |\n";
        }

        $output .= "\n> **Catatan:** Threshold test = 2× SLA produksi karena environment SQLite in-memory tidak memiliki connection pooling, OS-level caching, dan query plan persistence seperti server produksi.\n\n";

        return $output;
    }

    /** Req 9.5 – Laporan integritas data */
    public function generateDataIntegrityReport(): string
    {
        $checks = $this->results['integrity_checks'];

        $output = "## Integritas Data\n\n";
        $output .= "| Pemeriksaan | Status |\n";
        $output .= "|------------|--------|\n";

        foreach ($checks as $check) {
            $icon = $check['passed'] ? '✅' : '❌';
            $output .= "| {$check['name']} | {$icon} {$check['result']} |\n";
        }

        $output .= "\n";
        return $output;
    }

    /** Req 9.6 – Sample activity logs */
    public function generateActivityLogSamples(): string
    {
        $samples = $this->results['activity_log_samples'];

        $output = "## Activity Logging\n\n";
        $output .= "Semua aktivitas sistem tercatat dengan lengkap. Berikut contoh log yang diverifikasi:\n\n";

        foreach ($samples as $sample) {
            $output .= "**{$sample['label']}**\n```json\n{$sample['json']}\n```\n\n";
        }

        return $output;
    }

    /** Req 9.7 – Rekomendasi */
    public function generateRecommendations(): string
    {
        $recs = $this->results['recommendations'];

        $output = "## Rekomendasi\n\n";
        foreach ($recs as $i => $rec) {
            $n = $i + 1;
            $output .= "{$n}. **[{$rec['priority']}]** {$rec['text']}\n";
        }
        $output .= "\n";
        return $output;
    }

    /** Req 9.8 – Kesimpulan deployment */
    public function generateConclusion(): string
    {
        $verdict = $this->results['failed_tests'] === 0 ? 'SIAP' : 'BELUM SIAP';
        $icon = $this->results['failed_tests'] === 0 ? '✅' : '❌';
        $detail = $this->results['conclusion_detail'];

        return <<<MD
## Kesimpulan

{$icon} **Sistem {$verdict} untuk deployment ke production.**

{$detail}

MD;
    }

    // -------------------------------------------------------------------------
    // Assemble full report (Req 9.9, 9.10)
    // -------------------------------------------------------------------------

    /**
     * Generate the complete markdown report string.
     * Req 9.9 – format markdown; Req 9.10 – metadata header.
     */
    public function generate(): string
    {
        $r = $this->results;

        $report = "# Laporan Pengujian Modul Tryout\n\n";
        $report .= "> **Tester:** {$r['tester']}  \n";
        $report .= "> **Tanggal:** {$r['test_date']}  \n";
        $report .= "> **Environment:** {$r['environment']}  \n\n";
        $report .= "---\n\n";

        $report .= $this->generateExecutiveSummary();
        $report .= "---\n\n";
        $report .= $this->generateTestCasesList();
        $report .= "---\n\n";
        $report .= $this->generateBugList();
        $report .= "---\n\n";
        $report .= $this->generatePerformanceMetrics();
        $report .= "---\n\n";
        $report .= $this->generateDataIntegrityReport();
        $report .= "---\n\n";
        $report .= $this->generateActivityLogSamples();
        $report .= "---\n\n";
        $report .= $this->generateRecommendations();
        $report .= "---\n\n";
        $report .= $this->generateConclusion();

        return $report;
    }

    /**
     * Save the report to a file.
     * Req 9.9 – disimpan dalam format markdown (.md) di root project.
     */
    public function saveReport(string $filename): void
    {
        File::put($filename, $this->generate());
    }
}
