<?php
function email_template($title, $content){
return "
<!DOCTYPE html>
<html>
<head>
    <meta charset=\"UTF-8\">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f9f9f9; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #0066CC; color: white; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; }
        .content { background-color: #f9f9f9; padding: 20px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"header\">
            <h1>AFRIQ Northwest</h1>
            <p style=\"margin: 5px 0 0 0; font-size: 14px; opacity: 0.95;\">$title</p>
        </div>
        <div class=\"content\">
            $content
        </div>
        <div class=\"footer\">
            <p>This is an automated message from AFRIQ Northwest</p>
            <p>Please do not reply to this email</p>
        </div>
    </div>
</body>
</html>
";
}
?>
