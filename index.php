<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dépôt de fichiers</title>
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
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        p.subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .formats-autorises {
            background-color: #eef3ff;
            border-left: 4px solid #4a6cf7;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 0.88rem;
            color: #444;
        }

        .formats-autorises strong {
            color: #4a6cf7;
        }

        .upload-zone {
            border: 2px dashed #cccccc;
            border-radius: 8px;
            padding: 40px 20px;
            text-align: center;
            background-color: #fafafa;
            margin-bottom: 20px;
            transition: border-color 0.3s;
        }

        .upload-zone:hover {
            border-color: #4a6cf7;
            background-color: #f0f4ff;
        }

        .upload-zone .icone {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .upload-zone p {
            color: #888;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        /* Masquer l'input file natif */
        #fichier {
            display: none;
        }

        /* Bouton Parcourir */
        .btn-parcourir {
            display: inline-block;
            background-color: #4a6cf7;
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.3s;
        }

        .btn-parcourir:hover {
            background-color: #3756d6;
        }

        /* Affichage du nom de fichier sélectionné */
        #nom-fichier {
            margin-top: 12px;
            font-size: 0.88rem;
            color: #555;
            font-style: italic;
        }

        /* Bouton Envoyer */
        .btn-envoyer {
            width: 100%;
            padding: 13px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .btn-envoyer:hover {
            background-color: #218838;
        }

        .btn-envoyer:disabled {
            background-color: #aaa;
            cursor: not-allowed;
        }

        footer {
            text-align: center;
            margin-top: 20px;
            color: #bbb;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>📂 Dépôt de fichiers</h1>
    <p class="subtitle">Déposez votre fichier en toute sécurité</p>

    <div class="formats-autorises">
        <strong>Formats acceptés :</strong> PDF, JPEG, JPG, PNG, GIF, DOC, DOCX<br>
        <strong>Taille maximale :</strong> 10 Mo
    </div>

    <!-- Formulaire d'envoi vers upload.php en POST avec enctype multipart -->
    <form action="upload.php" method="POST" enctype="multipart/form-data" id="form-upload">

        <div class="upload-zone" id="upload-zone">
            <div class="icone">📄</div>
            <p>Glissez-déposez votre fichier ici<br>ou cliquez sur le bouton ci-dessous</p>

            <!-- Input file caché -->
            <input type="file" name="fichier" id="fichier" accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx">

            <!-- Bouton Parcourir (déclenche l'input file) -->
            <label for="fichier" class="btn-parcourir">📁 Parcourir ses documents</label>

            <div id="nom-fichier">Aucun fichier sélectionné</div>
        </div>

        <!-- Bouton Envoyer -->
        <button type="submit" class="btn-envoyer" id="btn-envoyer" disabled>
            ✉️ Envoyer
        </button>

    </form>

    <footer>Formats supportés : PDF, JPG, PNG, GIF, DOC, DOCX &bull; Max 10 Mo</footer>
</div>

<script>
    const inputFichier = document.getElementById('fichier');
    const nomFichierDiv = document.getElementById('nom-fichier');
    const btnEnvoyer = document.getElementById('btn-envoyer');
    const uploadZone = document.getElementById('upload-zone');

    // Affiche le nom du fichier sélectionné et active le bouton Envoyer
    inputFichier.addEventListener('change', function () {
        if (this.files.length > 0) {
            nomFichierDiv.textContent = '✅ ' + this.files[0].name;
            nomFichierDiv.style.color = '#28a745';
            btnEnvoyer.disabled = false;
        } else {
            nomFichierDiv.textContent = 'Aucun fichier sélectionné';
            nomFichierDiv.style.color = '#555';
            btnEnvoyer.disabled = true;
        }
    });

    // Glisser-déposer sur la zone
    uploadZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        this.style.borderColor = '#4a6cf7';
        this.style.backgroundColor = '#edf0ff';
    });

    uploadZone.addEventListener('dragleave', function () {
        this.style.borderColor = '#cccccc';
        this.style.backgroundColor = '#fafafa';
    });

    uploadZone.addEventListener('drop', function (e) {
        e.preventDefault();
        this.style.borderColor = '#cccccc';
        this.style.backgroundColor = '#fafafa';

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            // Injecter le fichier dans l'input
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(files[0]);
            inputFichier.files = dataTransfer.files;

            nomFichierDiv.textContent = '✅ ' + files[0].name;
            nomFichierDiv.style.color = '#28a745';
            btnEnvoyer.disabled = false;
        }
    });
</script>

</body>
</html>
