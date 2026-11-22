<?php
use PHPMailer\PHPMailer\PHPMailer;

class Mailer
{
    public static function send(string $to, string $name, string $subject, string $html): bool
    {
        $c = App::$config['mail'];
        if ($c['gmail_user'] === '' || $c['gmail_app_password'] === '') {
            $line = date('Y-m-d H:i:s') . " | $to | $subject\n" . html_entity_decode(strip_tags(str_replace('<br>', "\n", $html))) . "\n\n";
            file_put_contents(__DIR__ . '/../../storage/mail.log', $line, FILE_APPEND);
            return true;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $c['gmail_user'];
            $mail->Password = $c['gmail_app_password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($c['gmail_user'], $c['from_name']);
            $mail->addAddress($to, $name);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;
            $mail->AltBody = html_entity_decode(strip_tags(str_replace('<br>', "\n", $html)));
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('Mail error: ' . $mail->ErrorInfo);
            return false;
        }
    }
}
