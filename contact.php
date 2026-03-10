<?php
// 1. Déclaration des espaces de noms
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 2. Initialisation et Dépendances
require_once 'config/database.php';
require_once 'vendor/autoload.php';

$db = getDB();
$success = $error = '';

// 3. Logique de traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name && $email && $message && strlen($message) <= 2000) {
        try {
            // A. Sauvegarde en Base de Données
            $stmt = $db->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $message]);

            // B. Configuration et Envoi PHPMailer
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'mohamed.lahri200@gmail.com';
            $mail->Password   = 'vamu jvkx sbja jsir'; // Ton code 16 caractères
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('mohamed.lahri200@gmail.com', 'Portfolio Robot');
            $mail->addAddress('mohamed.lahri200@gmail.com');
            $mail->addReplyTo($email, $name);

            $mail->isHTML(true);
            $mail->Subject = "🚀 Nouveau message de $name";
            $mail->Body    = "
                <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee;'>
                    <h2 style='color: #f39c12;'>Nouveau message Portfolio</h2>
                    <p><strong>Nom :</strong> $name</p>
                    <p><strong>Email :</strong> $email</p>
                    <p><strong>Message :</strong></p>
                    <p style='background: #f9f9f9; padding: 10px;'>" . nl2br($message) . "</p>
                </div>";

            $mail->send();
            $success = "Votre message a été envoyé avec succès ! ✅";

        } catch (Exception $e) {
            $error = "L'envoi de l'email a échoué, mais votre message est enregistré en base de données.";
        } catch (PDOException $e) {
            $error = "Erreur technique : impossible de sauvegarder le message.";
        }
    } else {
        $error = "Veuillez remplir tous les champs correctement.";
    }
}

// 4. Inclusion du Header (doit contenir le début du HTML et la Nav)
require_once 'includes/header.php';
?>

<main style="background-color: #0d1117; color: white; min-height: 80vh; padding: 100px 20px;">
    <div style="max-width: 800px; margin: 0 auto;">
        
        <p style="color: #f39c12; font-family: monospace; margin-bottom: 10px;">// Contact</p>
        <h2 style="font-size: 2.5rem; margin-bottom: 40px;">Me <span style="color: #f39c12;">contacter</span></h2>

        <?php if ($success): ?>
            <div style="background: rgba(46, 160, 67, 0.15); border: 1px solid #2ea043; color: #3fb950; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="background: rgba(248, 81, 73, 0.15); border: 1px solid #f85149; color: #f85149; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="contact.php" method="POST" style="background: #161b22; padding: 40px; border-radius: 12px; border: 1px solid #30363d;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px;">Nom complet</label>
                    <input type="text" name="name" required placeholder="Votre nom" 
                           style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid #30363d; border-radius: 6px; color: white;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px;">Email</label>
                    <input type="email" name="email" required placeholder="votre@email.com"
                           style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid #30363d; border-radius: 6px; color: white;">
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px;">Votre Message</label>
                <textarea name="message" rows="6" required placeholder="Comment puis-je vous aider ?"
                          style="width: 100%; padding: 12px; background: #0d1117; border: 1px solid #30363d; border-radius: 6px; color: white; resize: vertical;"></textarea>
            </div>

            <button type="submit" 
                    style="background: #f39c12; color: black; border: none; padding: 15px 30px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                Envoyer le message →
            </button>
        </form>

    </div>
</main>

<?php 
// 6. Inclusion du Footer
require_once 'includes/footer.php'; 
?>