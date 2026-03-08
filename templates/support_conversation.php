<?php

/**
 * Generate HTML email body for new support conversation (to admin).
 * Matches Python _generate_new_support_conversation_email_body.
 *
 * @param string $visitor_email
 * @param string $reply_url
 * @return string HTML body
 */
function support_conversation_template($visitor_email, $reply_url) {
    $visitor_email_esc = htmlspecialchars($visitor_email);
    $reply_url_esc = htmlspecialchars($reply_url);

    return "
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #0066CC; color: white; padding: 20px; text-align: center; }
        .content { background-color: #f9f9f9; padding: 20px; }
        .button { display: inline-block; padding: 12px 24px; background-color: #0066CC; color: white !important; text-decoration: none; border-radius: 5px; margin-top: 16px; font-weight: bold; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <h1>New support conversation</h1>
        </div>
        <div class=\"content\">
            <p>A new customer support conversation has been started.</p>
            <p><strong>Visitor email:</strong> {$visitor_email_esc}</p>
            <p><a href=\"{$reply_url_esc}\" class=\"button\">Reply to conversation</a></p>
        </div>
        <div class=\"footer\">
            <p>AFRIQ Northwest – Customer support</p>
        </div>
    </div>
</body>
</html>
";
}
