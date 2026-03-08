<?php

require_once __DIR__ . "/base.php";

function otp_template($otp){
$content = "
<p>Your verification code is:</p>

<div style=\"background-color: white; padding: 15px; margin: 10px 0; border-left: 4px solid #0066CC;\">
    <div style=\"font-weight: bold; color: #666;\">Verification Code</div>
    <div style=\"font-size: 28px; color: #0066CC; margin-top: 8px; font-weight: bold; letter-spacing: 4px;\">$otp</div>
</div>

<p>This code expires in 5 minutes. Do not share it with anyone.</p>
";

return email_template("Verification Code", $content);
}
?>
