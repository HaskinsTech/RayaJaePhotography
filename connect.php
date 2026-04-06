<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "raya@example.com"; // Replace with Raya's email
    $subject = "New Photography Session Request";

    // Build email body
    $body = "You have a new form submission:\n\n";
    foreach ($_POST as $key => $value) {
        $body .= ucfirst($key) . ": " . htmlspecialchars($value) . "\n";
    }

    $headers = "From: noreply@yourdomain.com\r\n";
    $headers .= "Reply-To: " . ($_POST['pemail'] ?? $_POST['sparentemail'] ?? "noreply@yourdomain.com");

    // Try sending email
    if (mail($to, $subject, $body, $headers)) {
        // 👇 Redirect (must be before any output!)
        header("Location: thankyou.html");
        exit;
    } else {
        header("Location: error.html");
        exit;
    }
} else {
    header("Location: index.html");
    exit;
}
