
<?php

function validateContactForm($name, $email, $message)
{
    $errors = [];

    // Check name
    if (trim($name) === '') {
        $errors[] = "Name is required.";
    }

    // Check email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Check message
    if (trim($message) === '') {
        $errors[] = "Message is required.";
    }

    return $errors;
}
