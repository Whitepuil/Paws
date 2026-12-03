<?php
/**
 * Helper gửi email qua SMTP (hỗ trợ Gmail STARTTLS 587 / SSL 465, không cần Composer)
 */

function smtpReadResponse($socket): array
{
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }
    $code = (int)substr($response, 0, 3);
    return [$code, trim($response)];
}

function smtpSendCommand($socket, string $command, int $expectedCode): array
{
    fwrite($socket, $command . "\r\n");
    [$code, $resp] = smtpReadResponse($socket);
    if ($code !== $expectedCode) {
        return [false, "SMTP lỗi ($code): $resp"];
    }
    return [true, $resp];
}

function sendSmtpMail(string $toEmail, string $toName, string $subject, string $htmlBody): array
{
    if (SMTP_USER === '' || SMTP_PASS === '') {
        return ['success' => false, 'message' => 'Chưa cấu hình SMTP_USER / SMTP_PASS trên server.'];
    }

    $protocol = SMTP_PORT === 465 ? 'ssl://' : 'tcp://';
    $socket = @stream_socket_client(
        $protocol . SMTP_HOST . ':' . SMTP_PORT,
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT
    );

    if (!$socket) {
        return ['success' => false, 'message' => "Không thể kết nối SMTP: $errstr ($errno)"];
    }

    stream_set_timeout($socket, 15);

    [$code, $resp] = smtpReadResponse($socket);
    if ($code !== 220) {
        fclose($socket);
        return ['success' => false, 'message' => "SMTP không sẵn sàng ($code): $resp"];
    }

    $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
    [$ok, $msg] = smtpSendCommand($socket, "EHLO $serverName", 250);
    if (!$ok) {
        fclose($socket);
        return ['success' => false, 'message' => $msg];
    }

    if (SMTP_PORT === 587) {
        [$ok, $msg] = smtpSendCommand($socket, 'STARTTLS', 220);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'message' => $msg];
        }
        if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            fclose($socket);
            return ['success' => false, 'message' => 'Không thể bật mã hóa TLS với SMTP server.'];
        }
        [$ok, $msg] = smtpSendCommand($socket, "EHLO $serverName", 250);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'message' => $msg];
        }
    }

    [$ok, $msg] = smtpSendCommand($socket, 'AUTH LOGIN', 334);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => $msg]; }

    [$ok, $msg] = smtpSendCommand($socket, base64_encode(SMTP_USER), 334);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => $msg]; }

    [$ok, $msg] = smtpSendCommand($socket, base64_encode(SMTP_PASS), 235);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => 'Sai tài khoản hoặc App Password Gmail SMTP.']; }

    [$ok, $msg] = smtpSendCommand($socket, 'MAIL FROM:<' . SMTP_USER . '>', 250);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => $msg]; }

    [$ok, $msg] = smtpSendCommand($socket, 'RCPT TO:<' . $toEmail . '>', 250);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => $msg]; }

    [$ok, $msg] = smtpSendCommand($socket, 'DATA', 354);
    if (!$ok) { fclose($socket); return ['success' => false, 'message' => $msg]; }

    $encodedFromName = '=?UTF-8?B?' . base64_encode(SMTP_FROM_NAME) . '?=';
    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $encodedToName = '=?UTF-8?B?' . base64_encode($toName ?: $toEmail) . '?=';

    $headers = [
        "From: $encodedFromName <" . SMTP_USER . ">",
        "To: $encodedToName <$toEmail>",
        "Subject: $encodedSubject",
        "MIME-Version: 1.0",
        "Content-Type: text/html; charset=UTF-8",
        "Content-Transfer-Encoding: base64",
    ];

    $body = chunk_split(base64_encode($htmlBody));
    $messageData = implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.";

    fwrite($socket, $messageData . "\r\n");
    [$code, $resp] = smtpReadResponse($socket);
    fwrite($socket, "QUIT\r\n");
    fclose($socket);

    if ($code !== 250) {
        return ['success' => false, 'message' => "Gửi email thất bại ($code): $resp"];
    }

    return ['success' => true];
}
