<?php

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["to"]) || empty($data["subject"]) || empty($data["message"])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing to, subject or message"]);
    exit;
}

$to = $data["to"];
$subject = $data["subject"];
$message = $data["message"];
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($to, $subject, $message, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
