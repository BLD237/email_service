<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../templates/notification.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["to"]) || empty($data["message"])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing to or message"]);
    exit;
}

$to = $data["to"];
$text = $data["message"];
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

$message = notification_template($text);

$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($to, "Notification", $message, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
