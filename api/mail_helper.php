<?php

/**
 * Send email with optional attachment (base64-encoded).
 * @param string|string[] $to Recipient(s)
 * @param string $subject
 * @param string $html_body
 * @param string|null $attachment_base64 Base64-encoded file content
 * @param string|null $attachment_filename Filename for attachment
 * @param string $from_email
 * @param string $from_name
 * @return bool
 */
function send_mail_with_optional_attachment($to, $subject, $html_body, $attachment_base64 = null, $attachment_filename = null, $from_email = "admin@afriqcm.com", $from_name = "AFRIQ NW System") {
    $to_array = is_array($to) ? $to : [$to];
    $to_string = is_array($to) ? implode(", ", $to) : $to;

    $boundary = "----=_Part_" . md5(uniqid());
    $headers = "From: {$from_name} <{$from_email}>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

    $body = "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $body .= chunk_split(base64_encode($html_body)) . "\r\n";

    if ($attachment_base64 !== null && $attachment_filename !== null) {
        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: application/octet-stream; name=\"" . addslashes($attachment_filename) . "\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"" . addslashes($attachment_filename) . "\"\r\n\r\n";
        $body .= chunk_split($attachment_base64) . "\r\n";
    }

    $body .= "--{$boundary}--\r\n";

    return @mail($to_string, $subject, $body, $headers);
}
