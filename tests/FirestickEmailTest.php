<?php
/**
 * FirestickEmailTest.php
 *
 * Basic tests for Firestick email generation logic.
 * No external dependencies — runs with plain PHP.
 *
 * Usage:
 *   php tests/FirestickEmailTest.php
 */

// ─── Helpers ────────────────────────────────────────────────────────────────

$passed = 0;
$failed = 0;

function assert_equal($description, $expected, $actual): void
{
    global $passed, $failed;
    if ($expected === $actual) {
        echo "  ✅ PASS: {$description}\n";
        $passed++;
    } else {
        echo "  ❌ FAIL: {$description}\n";
        echo "     Expected: " . var_export($expected, true) . "\n";
        echo "     Actual:   " . var_export($actual, true) . "\n";
        $failed++;
    }
}

function assert_true($description, $value): void
{
    assert_equal($description, true, (bool)$value);
}

// ─── Logic under test (extracted from firestickemail.php) ───────────────────

/**
 * Generate a Firestick email address for a given index.
 *
 * @param int    $index  1-based position
 * @param string $domain Email domain
 * @return string
 */
function generateFirestickEmail(int $index, string $domain = 'mobilerepairtechs.com'): string
{
    return 'firestick' . $index . '@' . $domain;
}

/**
 * Sanitize and validate the number of emails requested.
 *
 * @param mixed $input Raw input value
 * @param int   $min   Minimum allowed value
 * @param int   $max   Maximum allowed value
 * @return int|false  Returns sanitized integer, or false if invalid
 */
function sanitizeEmailCount($input, int $min = 1, int $max = 500)
{
    $n = (int)$input;
    if ($n < $min || $n > $max) {
        return false;
    }
    return $n;
}

// ─── Test Suite ─────────────────────────────────────────────────────────────

echo "\nFirestick Email Tests\n";
echo str_repeat('─', 40) . "\n";

// Email generation
echo "\n[Email Generation]\n";
assert_equal(
    'generates correct email for index 1',
    'firestick1@mobilerepairtechs.com',
    generateFirestickEmail(1)
);
assert_equal(
    'generates correct email for index 42',
    'firestick42@mobilerepairtechs.com',
    generateFirestickEmail(42)
);
assert_equal(
    'respects custom domain',
    'firestick5@example.com',
    generateFirestickEmail(5, 'example.com')
);

// Email count sanitization
echo "\n[Input Sanitization]\n";
assert_equal('accepts valid count of 1',   1,     sanitizeEmailCount('1'));
assert_equal('accepts valid count of 500', 500,   sanitizeEmailCount('500'));
assert_equal('accepts numeric string',      10,    sanitizeEmailCount('10'));
assert_equal('rejects 0',                  false, sanitizeEmailCount(0));
assert_equal('rejects negative number',    false, sanitizeEmailCount(-5));
assert_equal('rejects count above 500',    false, sanitizeEmailCount(501));
assert_equal('casts float to int',          3,     sanitizeEmailCount('3.9'));
assert_equal('rejects non-numeric string', false, sanitizeEmailCount('abc'));

// Bulk generation
echo "\n[Bulk Generation]\n";
$emails = [];
$count = sanitizeEmailCount('5');
for ($i = 1; $i <= $count; $i++) {
    $emails[] = generateFirestickEmail($i);
}
assert_equal('generates correct number of emails', 5, count($emails));
assert_equal('first email is correct',  'firestick1@mobilerepairtechs.com', $emails[0]);
assert_equal('last email is correct',   'firestick5@mobilerepairtechs.com', $emails[4]);
assert_true('emails are unique', count($emails) === count(array_unique($emails)));

// ─── Results ────────────────────────────────────────────────────────────────

echo "\n" . str_repeat('─', 40) . "\n";
echo "Results: {$passed} passed, {$failed} failed\n\n";

if ($failed > 0) {
    exit(1);
}
