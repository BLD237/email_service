<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../templates/support_conversation.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["admin_email"]) || empty($data["visitor_email"])) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Missing admin_email or visitor_email",
    ]);
    exit;
}

$admin_email = $data["admin_email"];
$visitor_email = $data["visitor_email"];
$reply_base_url = $data["reply_base_url"] ?? "https://admin.afriqcm.com";
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

$subject = "New support conversation – AFRIQ Northwest";
$body = support_conversation_template($visitor_email, $reply_base_url);

$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($admin_email, $subject, $body, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
