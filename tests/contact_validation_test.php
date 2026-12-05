
<?php

require_once __DIR__ . '/../includes/validation.php';

$passed = 0;
$failed = 0;

function runTest($testName, $errors, $shouldPass)
{
    global $passed, $failed;

    $actualPass = empty($errors);

    if ($actualPass === $shouldPass) {
        echo "[PASS] " . $testName . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] " . $testName . PHP_EOL;
        $failed++;
    }
}

// Test 1: Empty name
$errors = validateContactForm(
    "",
    "aqsa@example.com",
    "Test message"
);
runTest("Empty name is rejected", $errors, false);

// Test 2: Invalid email
$errors = validateContactForm(
    "Aqsa",
    "invalid-email",
    "Test message"
);
runTest("Invalid email is rejected", $errors, false);

// Test 3: Empty message
$errors = validateContactForm(
    "Aqsa",
    "aqsa@example.com",
    ""
);
runTest("Empty message is rejected", $errors, false);

// Test 4: Valid input
$errors = validateContactForm(
    "Aqsa",
    "aqsa@example.com",
    "Hello QuickPOS"
);
runTest("Valid contact details are accepted", $errors, true);

echo PHP_EOL;
echo "Total Passed: " . $passed . PHP_EOL;
echo "Total Failed: " . $failed . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo "All tests passed successfully!" . PHP_EOL;
