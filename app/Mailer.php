<?php
class Mailer {
    public static function send($to, $subject, $message) {
        // In a real scenario, use PHPMailer or similar.
        // For Vanilla PHP, we can use mail() but usually it's unreliable for SMTP.
        // We will mock the SMTP logic here or provide a placeholder for actual integration.
        $headers = "From: no-reply@payhub.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // This is a placeholder. Real SMTP would use fsockopen or a library.
        return mail($to, $subject, $message, $headers);
    }

    public static function sendTransactionAlert($user_email, $type, $amount, $status) {
        $subject = "Transaction Alert: " . ucfirst($type);
        $message = "<h1>$subject</h1>
                    <p>Your transaction of ₦$amount was $status.</p>
                    <p>Thank you for using PayHub.</p>";
        return self::send($user_email, $subject, $message);
    }
}
