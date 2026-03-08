<?php

header("Content-Type: application/json");

require_once __DIR__ . "/mail_helper.php";
require_once __DIR__ . "/../templates/report.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON"]);
    exit;
}

$recipients = $data["recipients"] ?? $data["to"] ?? null;
if (empty($recipients)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing recipients or to"]);
    exit;
}
if (!is_array($recipients)) {
    $recipients = [$recipients];
}

$subject = $data["subject"] ?? null;
$body = $data["body"] ?? null;
$attachment_base64 = $data["attachment_base64"] ?? null;
$attachment_filename = $data["attachment_filename"] ?? null;
$from_email = !empty(trim($data["from_email"] ?? "")) ? trim($data["from_email"]) : "admin@afriqcm.com";
$from_name = !empty(trim($data["from_name"] ?? "")) ? trim($data["from_name"]) : "AFRIQ NW System";

// Option A: pre-built body
if (!empty($body)) {
    if (empty($subject)) {
        $subject = "AFRIQ NW Daily Activity Report";
    }
    $html_body = $body;
} else {
    // Option B: generate from report stats
    $report_date = $data["report_date"] ?? null;
    $total_requests = isset($data["total_requests"]) ? (int) $data["total_requests"] : null;
    $unique_users = isset($data["unique_users"]) ? (int) $data["unique_users"] : null;
    $successful_requests = isset($data["successful_requests"]) ? (int) $data["successful_requests"] : null;
    $failed_requests = isset($data["failed_requests"]) ? (int) $data["failed_requests"] : null;
    $report_url = $data["report_url"] ?? null;

    if ($report_date === null || $total_requests === null || $unique_users === null || $successful_requests === null || $failed_requests === null) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Missing report data: provide body (pre-built) or report_date, total_requests, unique_users, successful_requests, failed_requests",
        ]);
        exit;
    }

    $html_body = report_template(
        $report_date,
        $total_requests,
        $unique_users,
        $successful_requests,
        $failed_requests,
        $report_url
    );
    if (empty($subject)) {
        $subject = "AFRIQ NW Daily Activity Report – " . $report_date;
    }
}

$ok = send_mail_with_optional_attachment(
    $recipients,
    $subject,
    $html_body,
    $attachment_base64,
    $attachment_filename,
    $from_email,
    $from_name
);

if ($ok) {
    echo json_encode(["status" => "sent"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
}
