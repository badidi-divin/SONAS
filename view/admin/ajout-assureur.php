<?php
session_start();
require_once('../../model/bdd/connexion.php');
require_once('securico.php');
require_once('../../model/insert-eleve.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter une Demande d’Assurance</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS Bootstrap + FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      padding-top: 70px;
      background-color: #f4f6f9;
    }
    .form-container {
      max-width: 700px;
      margin: auto;
    }
    .panel {
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 20px rgba(0,0,0,0.05);
    }
    .panel-heading h2 {
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="#">SONAS RDC</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="profile.php">Retour en arrière</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Se déconnecter</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Formulaire -->
<div class="container form-container mt-5">
  <div class="panel">
    <div class="panel-heading text-center mb-4">
      <h2><i class="fas fa-plus-circle text-danger"></i> Nouvelle Demande d'Assurance</h2>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="" enctype="multipart/form-data">
      <div class="form-group">
        <label>Nom :</label>
        <input type="text" name="nom" class="form-control" placeholder="Nom" required>
      </div>
      <div class="form-group">
        <label>Post-Nom :</label>
        <input type="text" name="postnom" class="form-control" placeholder="Post-Nom" required>
      </div>
      <div class="form-group">
        <label>Prénom :</label>
        <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
      </div>
      <div class="form-group">
        <label>Sexe :</label>
        <select name="sexe" class="form-control" required>
          <option value="">-- Choisir --</option>
          <option value="Masculin">Masculin</option>
          <option value="Féminin">Féminin</option>
        </select>
      </div>
      <div class="form-group">
        <label>Email :</label>
        <input type="email" name="email" class="form-control" placeholder="Adresse email" required>
      </div>
      <div class="form-group">
        <label>Téléphone :</label>
        <input type="tel" name="numero" class="form-control" placeholder="Ex: 2438xxxxxxx" required>
      </div>
      <div class="form-group">
        <label>Adresse complète :</label>
        <textarea name="adresse" rows="3" class="form-control" placeholder="Adresse..." required></textarea>
      </div>
      <div class="form-group">
        <label>Demande :</label>
        <textarea name="demande" rows="3" class="form-control" placeholder="Ex: demande assurance auto..." required></textarea>
      </div>
      <div class="form-group">
        <label>Fichier de l'assurance (PDF, image, etc.) :</label>
        <input type="file" name="fichier" class="form-control-file" required>
      </div>

      <div class="text-center">
        <button type="submit" name="divin" class="btn btn-danger btn-lg">
          <i class="fas fa-save"></i> Enregistrer
        </button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
