<?php

declare(strict_types=1);

/**
 * Guard: gagal jika ditemukan penekan linter, kode debug, atau pelanggaran Blade.
 *
 * Penggunaan: php scripts/guard.php
 */
const SCAN_DIRS = ['app', 'bootstrap', 'config', 'database', 'resources', 'routes', 'tests'];

const RULES = [
    [
        'description' => 'Penekan linter/analyzer dilarang',
        'pattern' => '/eslint-disable|@phpstan-ignore|phpstan-ignore-line|phpcs:ignore|@SuppressWarnings/',
        'suffixes' => ['.php', '.js'],
        'dirs' => SCAN_DIRS,
    ],
    [
        'description' => 'Fungsi debug dilarang',
        'pattern' => '/\b(dd|dump|var_dump|print_r|ray)\s*\(/',
        'suffixes' => ['.php'],
        'dirs' => ['app', 'database', 'resources', 'routes'],
    ],
    [
        'description' => 'Blade dilarang memuat @php',
        'pattern' => '/@php\b/',
        'suffixes' => ['.blade.php'],
        'dirs' => ['resources/views'],
    ],
    [
        'description' => 'Atribut style atau event inline dilarang di Blade',
        'pattern' => '/\s(on[a-z]+|style)\s*=\s*["\']/i',
        'suffixes' => ['.blade.php'],
        'dirs' => ['resources/views'],
    ],
];

/**
 * @param  list<string>  $suffixes
 * @return list<string>
 */
function collectFiles(string $dir, array $suffixes): array
{
    if (! is_dir($dir)) {
        return [];
    }

    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));

    foreach ($iterator as $file) {
        if (matchesSuffix($file->getPathname(), $suffixes)) {
            $files[] = $file->getPathname();
        }
    }

    return $files;
}

/** @param  list<string>  $suffixes */
function matchesSuffix(string $path, array $suffixes): bool
{
    foreach ($suffixes as $suffix) {
        if (str_ends_with($path, $suffix)) {
            return true;
        }
    }

    return false;
}

/**
 * @param  array{description: string, pattern: string, suffixes: list<string>, dirs: list<string>}  $rule
 * @return list<string>
 */
function findViolations(array $rule): array
{
    $violations = [];

    foreach ($rule['dirs'] as $dir) {
        foreach (collectFiles($dir, $rule['suffixes']) as $path) {
            $violations = [...$violations, ...scanFile($path, $rule['pattern'])];
        }
    }

    return $violations;
}

/** @return list<string> */
function scanFile(string $path, string $pattern): array
{
    $violations = [];

    foreach (file($path) ?: [] as $number => $line) {
        if (preg_match($pattern, $line) === 1) {
            $violations[] = sprintf('  %s:%d  %s', $path, $number + 1, trim($line));
        }
    }

    return $violations;
}

function runGuard(): int
{
    $failed = false;

    foreach (RULES as $rule) {
        $violations = findViolations($rule);

        if ($violations !== []) {
            $failed = true;
            fwrite(STDERR, "✗ {$rule['description']}\n".implode("\n", $violations)."\n");
        }
    }

    if (file_exists('phpstan-baseline.neon')) {
        $failed = true;
        fwrite(STDERR, "✗ Berkas phpstan-baseline.neon dilarang\n");
    }

    echo $failed ? "Guard GAGAL\n" : "Guard OK\n";

    return $failed ? 1 : 0;
}

exit(runGuard());
