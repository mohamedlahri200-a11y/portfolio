<?php
/**
 * Contrôleur : traitement du formulaire de contact.
 * Valide les entrées, enregistre en BDD, simule un envoi d'e-mail.
 */

require_once __DIR__ . '/../config/database.php';

class ContactController
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Traite la soumission du formulaire.
     * @return array{success: bool, message: string}
     */
    public function handleSubmit(array $post, string $ip): array
    {
        // --- Validation ---
        $name    = trim($post['name']    ?? '');
        $email   = trim($post['email']   ?? '');
        $subject = trim($post['subject'] ?? '');
        $message = trim($post['message'] ?? '');

        if ($name === '' || $email === '' || $message === '') {
            return ['success' => false, 'message' => 'Veuillez remplir tous les champs obligatoires.'];
        }

        if (mb_strlen($name) > 100) {
            return ['success' => false, 'message' => 'Le nom ne doit pas dépasser 100 caractères.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Adresse e-mail invalide.'];
        }

        if (mb_strlen($message) > 3000) {
            return ['success' => false, 'message' => 'Le message ne doit pas dépasser 3000 caractères.'];
        }

        // --- Insertion en BDD ---
        $stmt = $this->db->prepare(
            'INSERT INTO messages (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $subject, $message, $ip]);

        // --- Simulation d'envoi d'e-mail ---
        $this->simulateEmail($name, $email, $subject, $message);

        return ['success' => true, 'message' => 'Message envoyé avec succès ! Je vous répondrai rapidement.'];
    }

    /**
     * Simule un envoi d'e-mail (log en fichier).
     * En production, remplacer par mail() ou PHPMailer.
     */
    private function simulateEmail(string $name, string $email, string $subject, string $body): void
    {
        $log = sprintf(
            "[%s] De: %s <%s> | Sujet: %s | Message: %s\n",
            date('Y-m-d H:i:s'), $name, $email, $subject, mb_substr($body, 0, 100)
        );
        file_put_contents(__DIR__ . '/../logs/emails.log', $log, FILE_APPEND | LOCK_EX);
    }
}
