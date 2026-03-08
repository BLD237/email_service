<?php
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>AFRIQ Northwest – Email Service</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f9f9f9; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #0066CC; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; }
        .content { background-color: #f9f9f9; padding: 20px; }
        .stat-box { background-color: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0066CC; }
        .stat-label { font-weight: bold; color: #666; }
        code { background-color: #eee; padding: 2px 6px; border-radius: 3px; font-size: 13px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>AFRIQ Northwest</h1>
        <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.95;">Email Service for sending reports</p>
    </div>
    <div class="content">
        <h2 style="color: #0066CC; margin-top: 0;">Email Microservice</h2>
        <p>Service is running. All endpoints accept optional <code>from_email</code> and <code>from_name</code> (default: admin@afriqcm.com / AFRIQ NW System).</p>

        <div class="stat-box">
            <div class="stat-label">/api/send.php</div>
            <p style="margin: 8px 0 0 0;">General emails</p>
            <code>{"to":"...", "subject":"...", "message":"..."}</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/otp.php</div>
            <p style="margin: 8px 0 0 0;">OTP emails</p>
            <code>{"to":"...", "otp":"123456"}</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/notification.php</div>
            <p style="margin: 8px 0 0 0;">Notifications</p>
            <code>{"to":"...", "message":"..."}</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/report.php</div>
            <p style="margin: 8px 0 0 0;">Report emails (daily stats or custom body, optional attachment)</p>
            <code>recipients, report_date, total_requests, unique_users, successful_requests, failed_requests, report_url?, attachment_base64?, attachment_filename?</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/application-confirmation.php</div>
            <p style="margin: 8px 0 0 0;">Application confirmation (student or tutor)</p>
            <code>recipient_email, recipient_name, application_type, application_id, additional_info?</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/support-conversation.php</div>
            <p style="margin: 8px 0 0 0;">New support conversation notification (to admin)</p>
            <code>admin_email, visitor_email, reply_base_url?</code>
        </div>

        <div class="stat-box">
            <div class="stat-label">/api/contact.php</div>
            <p style="margin: 8px 0 0 0;">Send Us a Message – contact form (First Name, Last Name, Email, Phone?, Inquiry Type?, Subject, Message)</p>
            <code>first_name, last_name, email, subject, message, phone?, inquiry_type?, to?</code>
        </div>
    </div>
    <div class="footer">
        <p>This is an automated message from AFRIQ Northwest</p>
        <p>Email Service for sending reports</p>
    </div>
</div>
</body>
</html>
