<?php

require_once __DIR__ . "/base.php";

function notification_template($message){
$content = "
<p>$message</p>
";

return email_template("Notification", $content);
}
?>
