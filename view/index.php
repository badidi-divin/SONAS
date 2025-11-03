<?php
require_once('../model/bdd/connexion.php');
session_start();

// Fonction pour générer un nouveau numéro d'assurance
function genererNumAssurance($pdo) {
    $stmt = $pdo->query("SELECT num_assurance FROM assurance ORDER BY num_assurance DESC LIMIT 1");
    $last = $stmt->fetchColumn();
    if (!$last) {
        return "s-1001";
    }
    $num = intval(substr($last, 2)) + 1;
    return "s-" . $num;
}

// Initialisation des variables
$errors = [];
$nom = $postnom = $prenom = $sexe = $email = $numero = $adresse = $demande = "";

// Traitement du formulaire
if (isset($_POST['divin'])) {
    // Sécurisation des données
    $nom = strtoupper(trim($_POST['nom']));
    $postnom = strtoupper(trim($_POST['postnom']));
    $prenom = htmlspecialchars(trim($_POST['prenom']));
    $sexe = $_POST['sexe'];
    $email = strtolower(trim($_POST['email']));
    $numero = trim($_POST['numero']);
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $demande = htmlspecialchars(trim($_POST['demande']));
    $num_assurance = genererNumAssurance($pdo);

    // === VALIDATIONS ===
    if (empty($nom) || !preg_match('/^[A-Z_]+$/', $nom)) {
        $errors['nom'] = "Votre nom n'est pas valide (majuscule, sans espace, ni accent)";
    }

    if (empty($postnom) || !preg_match('/^[A-Z_]+$/', $postnom)) {
        $errors['postnom'] = "Votre post-nom n'est pas valide (majuscule, sans espace, ni accent)";
    }

    if (empty($numero) || !preg_match('/^[0-9+]+$/', $numero)) {
        $errors['numero'] = "Votre numéro n'est pas valide";
    } else {
        if (strlen($numero) > 15) {
            $errors['numero'] = "Numéro trop long (15 caractères max)";
        }
        $stmt = $pdo->prepare("SELECT id FROM assurance WHERE numero = ?");
        $stmt->execute([$numero]);
        if ($stmt->fetch()) {
            $errors['numero'] = "Ce numéro est déjà pris";
        }
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Adresse e-mail invalide";
    } else {
        $stmt = $pdo->prepare("SELECT id_assurance FROM assurance WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Cette adresse email est déjà utilisée";
        }
    }

    // === INSERTION SI PAS D'ERREURS ===
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO assurance (nom, postnom, prenom, sexe, email, numero, num_assurance, adresse, demande) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $postnom, $prenom, $sexe, $email, $numero, $num_assurance, $adresse, $demande]);

        // Récupération des infos pour la session
        $stmt = $pdo->prepare("SELECT * FROM assurance WHERE num_assurance = ?");
        $stmt->execute([$num_assurance]);
        $user = $stmt->fetch();

        $_SESSION['nom_complet'] = "{$user['nom']}-{$user['postnom']}-{$user['prenom']}";
        $_SESSION['demande'] = $user['demande'];
        $_SESSION['dates'] = $user['dates'];

        echo "<script>alert('Vos données ont été bien enregistrées !');</script>";
        echo "<script>window.location.href = './traitement.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SONAS Assurances RDC</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f7fa;
    }
    .navbar {
      background-color: #002147;
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
    }
    .hero {
      background: url('../includes/car1.jpg') no-repeat center center/cover;
      height: 60vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .hero::before {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
    }
    .hero h1 {
      color: #fff;
      position: relative;
      z-index: 2;
    }
    .form-section {
      padding: 40px 0;
    }
    .form-control::placeholder {
      font-style: italic;
      font-size: 0.95em;
    }
    label {
      font-weight: 600;
    }
    .card {
      border: none;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="#">SONAS Assurances RDC</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="index.php" class="nav-link">Accueil</a></li>
        <li class="nav-item"><a href="contact.php" class="nav-link">Signaler un sinistre</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="hero">
  <h1>Formulaire de Souscription</h1>
</div>

<section class="form-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <div class="card p-4">
          <h4 class="mb-4 text-center text-primary">Souscrire à l'assurance Auto-Mobile</h4>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach($errors as $error): ?>
                  <li><?= $error; ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form action="" method="post">
            <div class="form-row">
              <div class="form-group col-md-4">
                <label>Nom *</label>
                <input type="text" name="nom" class="form-control" placeholder="XXXXXXX" value="<?= $nom ?? '' ?>" required>
              </div>
              <div class="form-group col-md-4">
                <label>Post-nom *</label>
                <input type="text" name="postnom" class="form-control" placeholder="XXXXXX" value="<?= $postnom ?? '' ?>" required>
              </div>
              <div class="form-group col-md-4">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" placeholder="xxxxxxxx" value="<?= $prenom ?? '' ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Sexe *</label>
                <select name="sexe" class="form-control" required>
                  <option value="">-- Choisir --</option>
                  <option value="Masculin" <?= ($sexe ?? '') == 'Masculin' ? 'selected' : '' ?>>Masculin</option>
                  <option value="Féminin" <?= ($sexe ?? '') == 'Féminin' ? 'selected' : '' ?>>Féminin</option>
                </select>
              </div>
              <div class="form-group col-md-6">
                <label>Téléphone *</label>
                <input type="text" name="numero" class="form-control" placeholder="+243..." maxlength="15" value="<?= $numero ?? '' ?>" required>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Email *</label>
                <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" value="<?= $email ?? '' ?>" required>
              </div>
              <div class="form-group col-md-6">
                <label>Adresse</label>
                <input type="text" name="adresse" class="form-control" placeholder="Commune, quartier..." value="<?= $adresse ?? '' ?>">
              </div>
            </div>

            <div class="form-group">
              <label>Votre demande</label>
              <textarea name="demande" rows="3" class="form-control" placeholder="Décrivez votre besoin..."><?= $demande ?? '' ?></textarea>
            </div>

            <div class="form-group text-center">
              <button type="submit" name="divin" class="btn btn-primary px-5">
                <i class="fa fa-paper-plane"></i> Souscrire
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>