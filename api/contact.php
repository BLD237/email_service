<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../templates/contact.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
    exit;
}

$required = ["first_name", "last_name", "email", "subject", "message"];
foreach ($required as $field) {
    if (empty(trim($data[$field] ?? ""))) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Missing required field: $field"]);
        exit;
    }
}

$first_name = trim($data["first_name"]);
$last_name = trim($data["last_name"]);
$email = trim($data["email"]);
$subject = trim($data["subject"]);
$message = trim($data["message"]);
$phone = isset($data["phone"]) ? trim($data["phone"]) : null;
$inquiry_type = isset($data["inquiry_type"]) ? trim($data["inquiry_type"]) : null;

// Where to send the form submission (e.g. support inbox)
$to = !empty(trim($data["to"] ?? "")) ? trim($data["to"]) : "admin@afriqcm.com";
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

$html_body = contact_template(
    $first_name,
    $last_name,
    $email,
    $subject,
    $message,
    $phone,
    $inquiry_type
);

$email_subject = "Contact form: " . $subject . " – " . $first_name . " " . $last_name;
$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($to, $email_subject, $html_body, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
