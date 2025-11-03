<?php
  session_start();
  require_once '../../model/bdd/connexion.php';
  require_once '../../model/login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion | SONAS</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: #f5f5f5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .login-container {
      max-width: 400px;
      margin: 5% auto;
      padding: 30px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }
    .login-container h2 {
      font-weight: bold;
      margin-bottom: 10px;
    }
    .login-container p {
      font-size: 0.9rem;
      color: #666;
    }
    .form-group label {
      font-weight: 600;
    }
    .btn-primary {
      background-color: #dc3545;
      border: none;
    }
    .btn-primary:hover {
      background-color: #c82333;
    }
    .text-error {
      color: red;
      margin-top: 10px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="text-center">
      <h2>SONAS ASSURANCES RDC</h2>
      <p>Gestion des demandes d'assurance Auto-Mobile et des cas de sinistre</p>
    </div>
    <hr>
    <h4 class="text-center mb-4">Connectez-vous</h4>
    <form method="post" action="">
      <div class="form-group">
        <label for="nom">Nom d'utilisateur</label>
        <input type="text" name="nom" id="nom" class="form-control" required placeholder="Entrer votre nom">
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" name="password" id="password" class="form-control" required placeholder="Entrer votre mot de passe">
      </div>
      <div class="text-center">
        <button type="submit" name="formconnect" class="btn btn-primary btn-block">Connexion</button>
      </div>
      <?php if (isset($erreur)): ?>
        <div class="text-error">
          <?= $erreur; ?>
        </div>
      <?php endif; ?>
    </form>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
