<?php
$to = "hamzaelbadaoui800@gmail.com";
$subject = "Account Notification";
$username = "Hamza";
$secure_link = "https://yourdomain.com/security";

$message = file_get_contents("email_template.html");
$message = str_replace(["{{username}}", "{{secure_link}}"], [$username, $secure_link], $message);

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: YourApp <no-reply@yourdomain.com>" . "\r\n";

mail($to, $subject, $message, $headers);
?>