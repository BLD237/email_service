<?php

$to = "muforbelmond20@gmail.com";
$subject = "Test";
$message = "hello world";
$from_email = "muforbelmond467@gmail.com";
$from_name = "Test name";

$result = mail($to, $subject, $message, "From: $from_email\r\nReply-To: $from_email\r\n");
print($result);