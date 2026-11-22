<?php

namespace app\helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Aseguramos cargar el autoload de Composer por si el core aún no lo cargó
require_once __DIR__ . '/../../vendor/autoload.php';

class BrevoHelper
{
    /**
     * Envía el correo de recuperación usando PHPMailer y el servidor SMTP de Brevo
     */
    public static function enviarCorreoRecuperacion($destinatarioEmail, $destinatarioNombre, $linkRecuperacion)
    {
        $mail = new PHPMailer(true);

        try {
            // Configuración del servidor SMTP de Brevo
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? '';
            $mail->Password   = $_ENV['SMTP_PASS'] ?? '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? 587);
            $mail->CharSet    = 'UTF-8';

            // Evita fallos de certificados SSL locales en XAMPP/LAMPP (Linux)
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            // Remitente y Destinatario
            $fromEmail = $_ENV['BREVO_FROM_EMAIL'] ?? 'deskflowasisstance@gmail.com';
            $fromName  = $_ENV['BREVO_FROM_NAME'] ?? 'DeskFlow Soporte';

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($destinatarioEmail, $destinatarioNombre);

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'Código de recuperación de contraseña - DeskFlow';
            $mail->Body    = '
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <h2 style="color: #0d6efd; text-align: center;">DeskFlow</h2>
                <p>Hola <strong>' . htmlspecialchars($destinatarioNombre) . '</strong>,</p>
                <p>Recibimos una solicitud para restablecer la contraseña de tu cuenta. Copiá el siguiente código de seguridad (Token) e ingresalo en la pantalla de verificación:</p>
                <div style="background-color: #f1f5f9; border: 2px dashed #0d6efd; padding: 15px; text-align: center; margin: 25px 0; border-radius: 8px;">
                    <span style="font-size: 1.4rem; font-weight: bold; letter-spacing: 3px; color: #1e293b; font-family: monospace;">' . htmlspecialchars($linkRecuperacion) . '</span>
                </div>
                <p style="font-size: 0.85rem; color: #64748b;">Este código expirará en 1 hora. Si vos no solicitaste este cambio, podés ignorar este mensaje con tranquilidad.</p>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="font-size: 0.75rem; color: #94a3b8; text-align: center;">DeskFlow - Sistema de Help Desk</p>
            </div>';

            $mail->send();

            return [
                'exito'   => true,
                'mensaje' => 'Correo enviado exitosamente con PHPMailer.'
            ];
        } catch (Exception $e) {
            return [
                'exito'   => false,
                'mensaje' => 'Error de PHPMailer: ' . $mail->ErrorInfo
            ];
        }
    }

    /**
     * Envía el código de verificación de correo al registrarse un nuevo cliente
     */
    public static function enviarCorreoVerificacion($destinatarioEmail, $destinatarioNombre, $tokenVerificacion)
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'] ?? getenv('SMTP_HOST') ?: 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'] ?? getenv('SMTP_USER') ?: '';
            $mail->Password   = $_ENV['SMTP_PASS'] ?? getenv('SMTP_PASS') ?: '';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = (int)($_ENV['SMTP_PORT'] ?? getenv('SMTP_PORT') ?: 587);
            $mail->CharSet    = 'UTF-8';

            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];

            $fromEmail = $_ENV['BREVO_FROM_EMAIL'] ?? getenv('BREVO_FROM_EMAIL') ?: 'deskflowasisstance@gmail.com';
            $fromName  = $_ENV['BREVO_FROM_NAME'] ?? getenv('BREVO_FROM_NAME') ?: 'DeskFlow Soporte';

            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($destinatarioEmail, $destinatarioNombre);

            $mail->isHTML(true);
            $mail->Subject = 'Verificá tu correo electrónico - DeskFlow';
            $mail->Body    = '
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <h2 style="color: #0d6efd; text-align: center;">¡Bienvenido a DeskFlow!</h2>
                <p>Hola <strong>' . htmlspecialchars($destinatarioNombre) . '</strong>,</p>
                <p>Para completar tu registro y activar tu cuenta, copiá el siguiente código de verificación e ingresalo en la pantalla de confirmación:</p>
                <div style="background-color: #f1f5f9; border: 2px dashed #0d6efd; padding: 15px; text-align: center; margin: 25px 0; border-radius: 8px;">
                    <span style="font-size: 1.5rem; font-weight: bold; letter-spacing: 3px; color: #1e293b; font-family: monospace;">' . htmlspecialchars($tokenVerificacion) . '</span>
                </div>
                <p style="font-size: 0.85rem; color: #64748b;">Este código expirará en 30 minutos. Si vos no creaste esta cuenta, podés ignorar este correo.</p>
                <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">
                <p style="font-size: 0.75rem; color: #94a3b8; text-align: center;">DeskFlow - Sistema de Help Desk</p>
            </div>';

            $mail->send();

            return [
                'exito'   => true,
                'mensaje' => 'Código de verificación enviado.'
            ];
        } catch (Exception $e) {
            return [
                'exito'   => false,
                'mensaje' => 'Error de PHPMailer: ' . $mail->ErrorInfo
            ];
        }
    }
}