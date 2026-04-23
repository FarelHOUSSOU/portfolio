<?php

namespace Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->setup();
    }

    // ─── Configuration SMTP ───────────────────────────────────────────────────

    private function setup(): void
    {
        $this->mailer->isSMTP();
        $this->mailer->Host       = SMTP_HOST;
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = SMTP_USER;
        $this->mailer->Password   = SMTP_PASS;
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = SMTP_PORT;
        $this->mailer->CharSet    = 'UTF-8';
        $this->mailer->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
    }

    // ─── Envoi d'une réponse à un contact ────────────────────────────────────

    /**
     * @throws Exception si l'envoi échoue
     */
    public function sendReply(
        string $toEmail,
        string $toName,
        string $subject,
        string $plainBody
    ): void {
        $this->mailer->clearAddresses();
        $this->mailer->clearReplyTos();

        $this->mailer->addAddress($toEmail, $toName);
        $this->mailer->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);

        $this->mailer->Subject = $subject;
        $this->mailer->isHTML(true);
        $this->mailer->Body    = $this->buildHtml($subject, $plainBody, $toName);
        $this->mailer->AltBody = $plainBody;

        $this->mailer->send();
    }

    // ─── Notification admin — nouveau message de contact ─────────────────────

    /**
     * Notifie l'admin par email qu'un nouveau message vient d'arriver.
     * Échec silencieux : ne doit jamais bloquer l'UX du visiteur.
     */
    public function sendAdminNotification(array $contact): void
    {
        $this->mailer->clearAddresses();
        $this->mailer->clearReplyTos();

        $this->mailer->addAddress(SMTP_FROM_EMAIL, ADMIN_NAME);
        $this->mailer->addReplyTo($contact['email'], $contact['prenom'] . ' ' . $contact['nom']);

        $prenom   = htmlspecialchars($contact['prenom'],       ENT_QUOTES, 'UTF-8');
        $nom      = htmlspecialchars($contact['nom'],          ENT_QUOTES, 'UTF-8');
        $email    = htmlspecialchars($contact['email'],        ENT_QUOTES, 'UTF-8');
        $type     = htmlspecialchars($contact['type_projet'],  ENT_QUOTES, 'UTF-8');
        $budget   = htmlspecialchars($contact['budget'] ?? '', ENT_QUOTES, 'UTF-8');
        $msg      = nl2br(htmlspecialchars($contact['message'], ENT_QUOTES, 'UTF-8'));
        $adminUrl = htmlspecialchars(ADMIN_URL, ENT_QUOTES, 'UTF-8');
        $budgetHtml = !empty($budget) ? " — Budget : <strong>{$budget}</strong>" : '';

        $this->mailer->Subject = "Nouveau message de {$prenom} {$nom}";
        $this->mailer->isHTML(true);
        $this->mailer->Body = '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"></head>'
            . '<body style="margin:0;padding:0;background:#F1F5F9;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',sans-serif;">'
            . '<table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;"><tr><td align="center">'
            . '<table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.08);">'
            . '<tr><td style="background:#050B18;padding:20px 32px;">'
            . '<span style="font-size:1rem;font-weight:700;color:#F5F7FF;">Nouveau message recu</span>'
            . '</td></tr>'
            . '<tr><td style="padding:28px 32px;">'
            . '<table width="100%" cellpadding="0" cellspacing="0" style="background:#F8FAFC;border-radius:8px;overflow:hidden;margin-bottom:20px;">'
            . '<tr><td style="padding:14px 20px;border-bottom:1px solid #E5E7EB;">'
            . '<span style="font-size:.75rem;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;">De</span><br>'
            . "<strong style=\"color:#111827;\">{$prenom} {$nom}</strong> &mdash; <a href=\"mailto:{$email}\" style=\"color:#2F6BFF;\">{$email}</a>"
            . '</td></tr>'
            . '<tr><td style="padding:14px 20px;border-bottom:1px solid #E5E7EB;">'
            . '<span style="font-size:.75rem;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;">Projet</span><br>'
            . "<strong style=\"color:#111827;\">{$type}</strong>{$budgetHtml}"
            . '</td></tr>'
            . '<tr><td style="padding:14px 20px;">'
            . '<span style="font-size:.75rem;color:#9CA3AF;text-transform:uppercase;letter-spacing:.5px;">Message</span><br>'
            . "<p style=\"margin:8px 0 0;color:#374151;font-size:.875rem;line-height:1.7;\">{$msg}</p>"
            . '</td></tr></table>'
            . "<a href=\"{$adminUrl}/index.php?route=messages\" style=\"display:inline-block;background:#2F6BFF;color:#fff;text-decoration:none;padding:10px 24px;border-radius:8px;font-size:.875rem;font-weight:600;\">Voir dans l'admin &rarr;</a>"
            . '</td></tr></table></td></tr></table></body></html>';

        $this->mailer->AltBody = "Nouveau message de {$prenom} {$nom} ({$email})\n"
            . "Projet : {$type}" . (!empty($budget) ? " | Budget : {$budget}" : '') . "\n\n"
            . strip_tags($contact['message']) . "\n\nVoir : {$adminUrl}/index.php?route=messages";

        $this->mailer->send();
    }

    // ─── Template HTML email ──────────────────────────────────────────────────

    private function buildHtml(string $subject, string $body, string $recipientName): string
    {
        $bodyEscaped = nl2br(htmlspecialchars($body, ENT_QUOTES, 'UTF-8'));
        $adminName   = htmlspecialchars(SMTP_FROM_NAME, ENT_QUOTES, 'UTF-8');
        $adminEmail  = htmlspecialchars(SMTP_FROM_EMAIL, ENT_QUOTES, 'UTF-8');
        $appUrl      = htmlspecialchars(APP_URL, ENT_QUOTES, 'UTF-8');
        $subjectEsc  = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
        $recipientEsc = htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8');

        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{$subjectEsc}</title>
</head>
<body style="margin:0;padding:0;background:#F1F5F9;font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">

  <table width="100%" cellpadding="0" cellspacing="0" style="background:#F1F5F9;padding:40px 16px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0"
               style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;
                      overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.08);">

          <!-- Header -->
          <tr>
            <td style="background:#050B18;padding:28px 40px;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td>
                    <span style="display:inline-block;width:8px;height:8px;background:#2F6BFF;
                                 border-radius:50%;margin-right:8px;vertical-align:middle;"></span>
                    <span style="font-size:1.05rem;font-weight:700;color:#F5F7FF;
                                 vertical-align:middle;letter-spacing:.3px;">{$adminName}</span>
                    <div style="font-size:.75rem;color:#6B7A9F;margin-top:4px;padding-left:16px;">
                      Full Stack Developer
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Bandeau sujet -->
          <tr>
            <td style="background:#0D1830;padding:14px 40px;">
              <p style="margin:0;font-size:.8rem;color:#6B7A9F;text-transform:uppercase;
                        letter-spacing:.6px;font-weight:600;">Réponse à votre demande</p>
              <p style="margin:4px 0 0;font-size:.95rem;font-weight:600;color:#B7C2E0;">
                {$subjectEsc}
              </p>
            </td>
          </tr>

          <!-- Corps -->
          <tr>
            <td style="padding:36px 40px;">

              <p style="margin:0 0 20px;font-size:.9rem;color:#374151;">
                Bonjour <strong>{$recipientEsc}</strong>,
              </p>

              <div style="font-size:.9rem;color:#374151;line-height:1.75;margin-bottom:28px;">
                {$bodyEscaped}
              </div>

              <hr style="border:none;border-top:1px solid #E5E7EB;margin:28px 0;">

              <p style="margin:0;font-size:.85rem;color:#6B7280;">
                Cordialement,<br>
                <strong style="color:#111827;">{$adminName}</strong><br>
                <a href="mailto:{$adminEmail}"
                   style="color:#2F6BFF;text-decoration:none;">{$adminEmail}</a>
              </p>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#F9FAFB;padding:20px 40px;border-top:1px solid #E5E7EB;">
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="font-size:.75rem;color:#9CA3AF;">
                    Ce message vous a été envoyé en réponse à votre demande de contact.
                  </td>
                  <td align="right">
                    <a href="{$appUrl}"
                       style="font-size:.75rem;color:#2F6BFF;text-decoration:none;">
                      Voir le portfolio →
                    </a>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>

</body>
</html>
HTML;
    }
}
