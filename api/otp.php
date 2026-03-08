<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../templates/otp.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["to"]) || empty($data["otp"])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing to or otp"]);
    exit;
}

$to = $data["to"];
$otp = $data["otp"];
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

$message = otp_template($otp);

$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($to, "Your OTP Code", $message, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
