<?php
// ============================================================
//  upload.php — Traitement backend du dépôt de fichier
// ============================================================

// --- Configuration ---
define('MAX_SIZE',     10 * 1024 * 1024);  // 10 Mo en octets
define('UPLOAD_DIR',   'uploads/');         // Dossier de destination

// Extensions et types MIME autorisés
$extensions_autorisees = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx'];
$mimes_autorises = [
    'application/pdf',
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];

// --- Création du dossier uploads/ si inexistant ---
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// --- Résultats ---
$erreur  = '';
$succes  = '';

// ============================================================
//  Vérification : la requête doit être en POST
// ============================================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// ============================================================
//  Vérification : un fichier a bien été envoyé
// ============================================================
if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] === UPLOAD_ERR_NO_FILE) {
    $erreur = 'Aucun fichier sélectionné. Veuillez choisir un fichier avant d\'envoyer.';
}

if (empty($erreur)) {
    $fichier = $_FILES['fichier'];

    // --------------------------------------------------------
    //  Vérification des erreurs PHP d'upload
    // --------------------------------------------------------
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        $messages_erreur_php = [
            UPLOAD_ERR_INI_SIZE   => 'Le fichier dépasse la limite autorisée par le serveur.',
            UPLOAD_ERR_FORM_SIZE  => 'Le fichier dépasse la limite autorisée par le formulaire.',
            UPLOAD_ERR_PARTIAL    => 'Le fichier n\'a été que partiellement téléversé.',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant sur le serveur.',
            UPLOAD_ERR_CANT_WRITE => 'Impossible d\'écrire le fichier sur le disque.',
            UPLOAD_ERR_EXTENSION  => 'Une extension PHP a interrompu l\'envoi.',
        ];
        $erreur = $messages_erreur_php[$fichier['error']] ?? 'Erreur inconnue lors de l\'envoi.';
    }
}

if (empty($erreur)) {
    // --------------------------------------------------------
    //  Vérification de la taille
    // --------------------------------------------------------
    if ($fichier['size'] > MAX_SIZE) {
        $taille_mo = round($fichier['size'] / 1024 / 1024, 2);
        $erreur = "Le fichier est trop volumineux ({$taille_mo} Mo). La taille maximale autorisée est de 10 Mo.";
    }
}

if (empty($erreur)) {
    // --------------------------------------------------------
    //  Vérification de l'extension
    // --------------------------------------------------------
    $nom_original = basename($fichier['name']);
    $extension    = strtolower(pathinfo($nom_original, PATHINFO_EXTENSION));

    if (!in_array($extension, $extensions_autorisees)) {
        $erreur = "Extension « .{$extension} » non autorisée. Formats acceptés : " . implode(', ', $extensions_autorisees) . '.';
    }
}

if (empty($erreur)) {
    // --------------------------------------------------------
    //  Vérification du type MIME réel (sécurité côté serveur)
    // --------------------------------------------------------
    $finfo     = finfo_open(FILEINFO_MIME_TYPE);
    $mime_reel = finfo_file($finfo, $fichier['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime_reel, $mimes_autorises)) {
        $erreur = "Le type de fichier réel ({$mime_reel}) n'est pas autorisé.";
    }
}

if (empty($erreur)) {
    // --------------------------------------------------------
    //  Déplacement du fichier dans uploads/
    //  On génère un nom unique pour éviter les collisions
    // --------------------------------------------------------
    $nom_unique   = uniqid('fichier_', true) . '.' . $extension;
    $chemin_final = UPLOAD_DIR . $nom_unique;

    if (move_uploaded_file($fichier['tmp_name'], $chemin_final)) {
        $taille_ko = round($fichier['size'] / 1024, 1);
        $succes = "Le fichier <strong>{$nom_original}</strong> a été déposé avec succès ! ({$taille_ko} Ko)";
    } else {
        $erreur = 'Erreur lors du déplacement du fichier sur le serveur. Vérifiez les permissions du dossier uploads/.';
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat du dépôt</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .icone-resultat {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 1.6rem;
            margin-bottom: 15px;
        }

        /* Carte succès */
        .carte-succes {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            color: #155724;
        }

        .carte-succes h1 {
            color: #155724;
        }

        /* Carte erreur */
        .carte-erreur {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            color: #721c24;
        }

        .carte-erreur h1 {
            color: #721c24;
        }

        .message {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* Bouton Retour */
        .btn-retour {
            display: inline-block;
            background-color: #4a6cf7;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 1rem;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-retour:hover {
            background-color: #3756d6;
        }

        /* Infos fichier */
        .info-fichier {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 10px 15px;
            margin: 15px 0;
            font-size: 0.85rem;
            color: #555;
            text-align: left;
        }

        .info-fichier span {
            display: block;
            margin: 4px 0;
        }

        footer {
            margin-top: 20px;
            color: #bbb;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="container">

    <?php if (!empty($succes)) : ?>
        <!-- ===== Succès ===== -->
        <div class="carte-succes">
            <div class="icone-resultat">✅</div>
            <h1>Dépôt réussi !</h1>
            <p class="message"><?= $succes ?></p>
        </div>

        <div class="info-fichier">
            <span>📄 <strong>Nom :</strong> <?= htmlspecialchars($nom_original) ?></span>
            <span>📦 <strong>Taille :</strong> <?= $taille_ko ?> Ko</span>
            <span>🗂️ <strong>Format :</strong> <?= strtoupper($extension) ?></span>
            <span>🕐 <strong>Date :</strong> <?= date('d/m/Y à H:i:s') ?></span>
        </div>

    <?php else : ?>
        <!-- ===== Erreur ===== -->
        <div class="carte-erreur">
            <div class="icone-resultat">❌</div>
            <h1>Erreur lors du dépôt</h1>
            <p class="message"><?= htmlspecialchars($erreur) ?></p>
        </div>

    <?php endif; ?>

    <a href="index.php" class="btn-retour">⬅️ Déposer un autre fichier</a>

    <footer>Dépôt sécurisé &bull; <?= date('Y') ?></footer>

</div>

</body>
</html>
