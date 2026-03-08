<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../templates/application_student.php";
require_once __DIR__ . "/../templates/application_tutor.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["recipient_email"]) || empty($data["recipient_name"]) || empty($data["application_type"]) || empty($data["application_id"])) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Missing recipient_email, recipient_name, application_type (student|tutor), or application_id",
    ]);
    exit;
}

$recipient_email = $data["recipient_email"];
$recipient_name = $data["recipient_name"];
$application_type = strtolower($data["application_type"]);
$application_id = $data["application_id"];
$additional_info = $data["additional_info"] ?? null;
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

if (!in_array($application_type, ["student", "tutor"], true)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "application_type must be student or tutor"]);
    exit;
}

if ($application_type === "student") {
    $subject = "Student Application Received - AFRIQ Northwest";
    $body = application_student_template($recipient_name, $application_id, $additional_info);
} else {
    $subject = "Tutor Application Received - AFRIQ Northwest";
    $body = application_tutor_template($recipient_name, $application_id, $additional_info);
}

$headers = "From: {$from_name} <{$from_email}>\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

if (mail($recipient_email, $subject, $body, $headers)) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
