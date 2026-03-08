<?php

require_once __DIR__ . "/base.php";

/**
 * Generate HTML email body for "Send Us a Message" contact form submission.
 *
 * @param string $first_name
 * @param string $last_name
 * @param string $email
 * @param string $subject
 * @param string $message
 * @param string|null $phone
 * @param string|null $inquiry_type
 * @return string HTML body
 */
function contact_template($first_name, $last_name, $email, $subject, $message, $phone = null, $inquiry_type = null) {
    $phone_row = $phone !== null && $phone !== ""
        ? "
    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Phone Number</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($phone) . "</div>
    </div>"
        : "";

    $inquiry_row = $inquiry_type !== null && $inquiry_type !== ""
        ? "
    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Inquiry Type</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($inquiry_type) . "</div>
    </div>"
        : "";

    $content = "
    <p>A new message was submitted via the contact form.</p>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">First Name</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($first_name) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Last Name</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($last_name) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Email Address</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($email) . "</div>
    </div>
    $phone_row
    $inquiry_row

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Subject</div>
        <div style=\"color:#0066CC;margin-top:5px;font-size:16px;\">" . htmlspecialchars($subject) . "</div>
    </div>

    <div style=\"background-color:white;padding:15px;margin:10px 0;border-left:4px solid #0066CC;\">
        <div style=\"font-weight:bold;color:#666;\">Message</div>
        <div style=\"color:#333;margin-top:8px;font-size:15px;line-height:1.6;white-space:pre-wrap;\">" . nl2br(htmlspecialchars($message)) . "</div>
    </div>

    <p style=\"margin-top:20px;color:#666;font-size:13px;\">We'll get back to you within 24 hours.</p>
    ";

    return email_template("Send Us a Message", $content);
}
