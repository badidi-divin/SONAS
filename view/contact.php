<?php
	require_once('../model/contact.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SONAS | Signaler un Sinistre</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .hero-section {
      background: url('../includes/car2.jpg') no-repeat center center/cover;
      position: relative;
      height: 300px;
    }
    .hero-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
    }
    .hero-content {
      position: relative;
      z-index: 2;
      color: #fff;
      text-align: center;
      top: 50%;
      transform: translateY(50%);
    }
    .form-section {
      padding: 40px 0;
    }
    .form-card {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .form-group label {
      font-weight: 600;
    }
    .btn-primary {
      background-color: #007bff;
      border: none;
    }
    .btn-primary:hover {
      background-color: #0069d9;
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#"><i class="fa fa-user-circle"></i> SONAS ASSURANCE</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a href="index.php" class="nav-link">Accueil</a></li>
          <li class="nav-item active"><a href="contact.php" class="nav-link">Signaler un sinistre</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero section -->
  <section class="hero-section">
    <div class="container">
      <div class="hero-content">
        <h1 class="display-4">Signaler un sinistre</h1>
        <p>Veuillez nous faire part de tout incident concernant votre véhicule</p>
      </div>
    </div>
  </section>

  <!-- Form section -->
  <section class="form-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="form-card">
            <h3 class="mb-4">Formulaire de signalement</h3>
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach($errors as $error): ?>
                    <li><?= $error; ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form action="contact.php" method="POST">
              <div class="form-group">
                <label for="cli_name">Numéro d'assurance</label>
                <input type="text" class="form-control" id="cli_name" name="num_assurance" placeholder="Ex : S-1001" required>
              </div>

              <div class="form-group">
                <label for="message">Message</label>
                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Décrivez le sinistre..." required></textarea>
              </div>

              <button type="submit" class="btn btn-primary btn-block" name="save">
                <i class="fas fa-paper-plane"></i> Envoyer le message
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>