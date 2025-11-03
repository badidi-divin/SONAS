<?php
session_start();
require_once '../../model/bdd/connexion.php';

// Vérification de l'authentification
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit();
}

// Récupérer les totaux
$totalAssurances = $pdo->query("SELECT COUNT(*) FROM assurance")->fetchColumn();
$totalSinistres  = $pdo->query("SELECT COUNT(*) FROM sinistre")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord | SONAS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-color: #f5f7fa;
    }
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .card-icon {
      font-size: 40px;
      margin-right: 20px;
    }
    .dashboard-title {
      font-weight: bold;
      color: #2c3e50;
    }
  </style>
</head>
<body>
    <!-- Barre de navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="#">SONAS RDC</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Assurance</a></li>
        <li class="nav-item"><a class="nav-link" href="sinistre.php">Sinistre</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="mb-4">
    <h2 class="text-center dashboard-title">Tableau de bord - SONAS ASSURANCES</h2>
    <p class="text-center text-muted">Résumé des activités récentes</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-5 mb-4">
      <div class="card p-4 d-flex flex-row align-items-center bg-white">
        <div class="text-primary card-icon">
          <i class="fas fa-car"></i>
        </div>
        <div>
        <a href="profile.php"><h5 class="mb-1">Total Assurances</h5></a> 
          <h3><?= $totalAssurances ?></h3>
        </div>
      </div>
    </div>

    <div class="col-md-5 mb-4">
      <div class="card p-4 d-flex flex-row align-items-center bg-white">
        <div class="text-danger card-icon">
          <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
          <a href="sinistre.php"><h5 class="mb-1">Total Sinistres</h5></a>
          <h3><?= $totalSinistres ?></h3>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <a href="logout.php" class="btn btn-outline-dark"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
  </div>
</div>

</body>
</html>
