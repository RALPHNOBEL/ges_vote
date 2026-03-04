<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Send_mail {
    private $mail;
    private $configError;

    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->configError = null;

        $config = $this->loadConfig();
        if ($config === null) {
            return;
        }

        // configuration de base
        $this->mail->isSMTP();
        $this->mail->Host = $config['smtp.gmail.com'];
        $this->mail->SMTPAuth = (bool)($config['smtp_auth'] ?? true);
        $this->mail->Username = $config['ralphliocnobel@gmail.com'];
        $this->mail->Password = $config['jdgu wgkb zcvc nyyk'];
        $this->mail->SMTPSecure = $this->mapSecure($config['secure'] ?? 'tls');
        $this->mail->Port = (int)($config['port'] ?? 587);
        $this->mail->CharSet = $config['charset'] ?? 'UTF-8';

        $fromEmail = $config['from_email'] ?? $config['username'];
        $fromName = $config['from_name'] ?? 'Systeme de Vote';
        $this->mail->setFrom($fromEmail, $fromName);

        if (!empty($config['reply_to'])) {
            $this->mail->addReplyTo($config['reply_to'], $config['reply_to_name'] ?? $fromName);
        }
    }

    private function loadConfig() {
        $configPath = __DIR__ . '/../_config/mail.php';
        if (is_file($configPath)) {
            $config = require $configPath;
            if (!is_array($config)) {
                $this->configError = "Mail config must return an array: {$configPath}";
                error_log($this->configError);
                return null;
            }
            $missing = [];
            foreach (['host', 'username', 'password'] as $key) {
                if (empty($config[$key])) {
                    $missing[] = $key;
                }
            }
            if (!empty($missing)) {
                $this->configError = "Mail config missing: " . implode(', ', $missing);
                error_log($this->configError);
                return null;
            }
            return $config;
        }

        $env = [
            'host' => getenv('SMTP_HOST') ?: null,
            'username' => getenv('SMTP_USERNAME') ?: null,
            'password' => getenv('SMTP_PASSWORD') ?: null,
            'port' => getenv('SMTP_PORT') ?: null,
            'secure' => getenv('SMTP_SECURE') ?: null,
            'from_email' => getenv('SMTP_FROM_EMAIL') ?: null,
            'from_name' => getenv('SMTP_FROM_NAME') ?: null,
            'reply_to' => getenv('SMTP_REPLY_TO') ?: null,
            'reply_to_name' => getenv('SMTP_REPLY_TO_NAME') ?: null,
        ];
        if (!empty($env['host']) && !empty($env['username']) && !empty($env['password'])) {
            return $env;
        }

        $this->configError = "Mail config not found. Create _config/mail.php or set SMTP_* env vars.";
        error_log($this->configError);
        return null;
    }

    private function mapSecure($secure) {
        $secure = strtolower((string)$secure);
        if ($secure === 'ssl' || $secure === 'smtps') {
            return PHPMailer::ENCRYPTION_SMTPS;
        }
        return PHPMailer::ENCRYPTION_STARTTLS;
    }

    public function Sendmail($to, $subject, $body) {
        if ($this->configError !== null) {
            error_log("Mail error: " . $this->configError);
            return false;
        }
        try {
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->addAddress($to);
            $this->mail->isHTML(true);
            $this->mail->Subject = $subject;
            $this->mail->Body = $body;
            $this->mail->AltBody = strip_tags($body);
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail error: " . $this->mail->ErrorInfo);
            return false;
        }
    }
}
