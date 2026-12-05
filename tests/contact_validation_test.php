
<?php

require_once __DIR__ . '/../includes/validation.php';

$passed = 0;
$failed = 0;

function runTest($testName, $errors, $expectedErrorCount)
{
    global $passed, $failed;

    $actualErrorCount = count($errors);

    if ($actualErrorCount === $expectedErrorCount) {
        echo "[PASS] " . $testName . PHP_EOL;
        $passed++;
    } else {
        echo "[FAIL] " . $testName . PHP_EOL;
        echo "Expected errors: " . $expectedErrorCount . PHP_EOL;
        echo "Actual errors: " . $actualErrorCount . PHP_EOL;
        $failed++;
    }
}

// Test 1: Empty name
$errors = validateContactForm(
    "",
    "aqsa@example.com",
    "Test message"
);
runTest("Empty name is rejected", $errors, 1);

// Test 2: Whitespace-only name
$errors = validateContactForm(
    "   ",
    "aqsa@example.com",
    "Test message"
);
runTest("Whitespace-only name is rejected", $errors, 1);

// Test 3: Invalid email
$errors = validateContactForm(
    "Aqsa",
    "invalid-email",
    "Test message"
);
runTest("Invalid email is rejected", $errors, 1);

// Test 4: Email without domain
$errors = validateContactForm(
    "Aqsa",
    "aqsa@",
    "Test message"
);
runTest("Email without domain is rejected", $errors, 1);

// Test 5: Empty message
$errors = validateContactForm(
    "Aqsa",
    "aqsa@example.com",
    ""
);
runTest("Empty message is rejected", $errors, 1);

// Test 6: Whitespace-only message
$errors = validateContactForm(
    "Aqsa",
    "aqsa@example.com",
    "   "
);
runTest("Whitespace-only message is rejected", $errors, 1);

// Test 7: Valid input
$errors = validateContactForm(
    "Aqsa",
    "aqsa@example.com",
    "Hello QuickPOS"
);
runTest("Valid contact details are accepted", $errors, 0);

// Test 8: All fields invalid
$errors = validateContactForm(
    "",
    "invalid-email",
    ""
);
runTest("All invalid fields are rejected", $errors, 3);

// Test Summary
echo PHP_EOL;
echo "Total Passed: " . $passed . PHP_EOL;
echo "Total Failed: " . $failed . PHP_EOL;

if ($failed > 0) {
    exit(1);
}

echo "All tests passed successfully!" . PHP_EOL;
