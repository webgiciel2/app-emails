<?php

namespace Webgiciel2\AppEmailsBundle\Service;

use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mime\Exception\RfcComplianceException;

class EmailHelper
{
    private MailerInterface $mailer;
    private LoggerInterface $logger;

    private string $fromDefault;
    private string $fromNoReply;
    private ?string $pjDirectory;  // null si pas de PJ

    public function __construct(
        MailerInterface $mailer,
        LoggerInterface $logger,
        string $fromDefault,
        string $fromNoReply,
        ?string $pjDirectory = null
    ) {
        $this->mailer = $mailer;
        $this->logger = $logger;
        $this->fromDefault = $fromDefault;
        $this->fromNoReply = $fromNoReply;
        $this->pjDirectory = $pjDirectory;
    }

    public function sendTemplatedEmail(
        string $to,
        string $subject,
        string $template,
        array $context = [],
        ?string $from = null,
        ?object $redaction = null  // Objet avec getPiecesJointes() qui retourne array de filenames
    ): void {
        $from = $from ?? $this->fromDefault;

        try {
            new Address($to); // Validation basique
        } catch (RfcComplianceException $e) {
            $this->logger->error("EMAIL Adresse destinataire invalide : {$to}");
            throw $e;
        }

        $email = (new TemplatedEmail())
            ->from($from)
            ->to($to)
            ->subject($subject)
            ->htmlTemplate($template)
            ->context($context);

        // Ajout des pièces jointes si fournies
        if ($redaction && $this->pjDirectory) {
            $this->addAttachments($email, $redaction);
        }

        try {
            $this->logger->info("EMAIL Envoi à {$to} - sujet : {$subject}");
            $this->mailer->send($email);
            $this->logger->info("EMAIL Envoyé avec succès à {$to}");
        } catch (\Exception $e) {
            $this->logger->error("EMAIL Erreur envoi à {$to} : " . $e->getMessage());
            throw $e;
        }
    }

    public function sendNoReplyEmail(string $to, string $subject, string $template, array $context = []): void
    {
        $this->sendTemplatedEmail($to, $subject, $template, $context, $this->fromNoReply);
    }

    private function addAttachments(TemplatedEmail $email, object $redaction): void
    {
        if (!method_exists($redaction, 'getPiecesJointes') || !$redaction->getPiecesJointes()) {
            return;
        }

        foreach ($redaction->getPiecesJointes() as $filename) {
            $fullPath = rtrim($this->pjDirectory, '/') . '/' . $filename;

            if (is_file($fullPath) && is_readable($fullPath)) {
                $email->attachFromPath($fullPath, $filename);
            } else {
                $this->logger->warning("EMAIL PJ introuvable ou illisible : {$fullPath}");
            }
        }
    }
}