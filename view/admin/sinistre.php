<?php
session_start();
require_once('securico.php');
require_once("../../model/bdd/connexion.php");
require_once('../../model/selection_sinistre.php');
$id = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des sinistres - SONAS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      padding-top: 70px;
      background-color: #f9f9f9;
    }
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .panel {
      border-radius: 8px;
      background: white;
      box-shadow: 0 2px 15px rgba(0,0,0,0.05);
      padding: 20px;
    }
    .form-inline .form-group {
      margin-right: 10px;
    }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="#">SONAS RDC</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ml-auto">
		<li class="nav-item"><a class="nav-link" href="dashboard.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php">Assurance</a></li>
        <li class="nav-item active"><a class="nav-link" href="sinistre.php">Sinistre</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contenu -->
<div class="container mt-4">
  <div class="panel mb-4">
    <h4 class="text-primary mb-3">Rechercher un sinistre</h4>
    <form method="get" class="form-inline">
      <div class="form-group">
        <label class="mr-2">Numéro Assurance :</label>
        <input type="text" name="mot1" class="form-control" placeholder="Numéro" value="<?= htmlspecialchars($mot1) ?>">
      </div>

      <div class="form-group">
        <label class="ml-3 mr-2">État :</label>
        <select name="mot2" class="form-control" onchange="this.form.submit()">
          <option value="all" <?= ($mot2 === "all") ? 'selected' : '' ?>>Tous</option>
          <option value="1" <?= ($mot2 === "1") ? 'selected' : '' ?>>Traités</option>
          <option value="0" <?= ($mot2 === "0") ? 'selected' : '' ?>>Non traités</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success ml-3"><i class="fa fa-search"></i></button>
      <a href="imprime-sinistre.php" class="btn btn-danger ml-2" title="Imprimer les sinistres validés"><i class="fa fa-print"></i></a>
      <a href="imprime-sinistre2.php" class="btn btn-primary ml-2" title="Imprimer les non validés"><i class="fa fa-print"></i></a>
    </form>
  </div>

  <div class="panel mb-4">
    <h4 class="text-dark mb-3"><i class="fa fa-list-alt"></i> Liste des sinistres</h4>

    <div class="table-responsive">
      <table class="table table-striped table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Numéro Assurance</th>
            <th>Message</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($et = $resultat->fetch()): ?>
            <tr class="<?= $et['etat'] == 1 ? 'table-success' : 'table-danger' ?>">
              <td><?= $id++ ?></td>
              <td><?= htmlspecialchars($et['num_assurance']) ?></td>
              <td><?= htmlspecialchars($et['message']) ?></td>
              <td><?= $et['dates'] ?></td>
              <td>
                <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce sinistre ?');" href="../../model/supprimer-sinistre.php?id=<?= $et['id'] ?>" class="btn btn-sm btn-outline-danger">
                  <i class="fa fa-trash"></i>
                </a>
                <a href="activesinistre.php?id=<?= $et['id'] ?>&etat=<?= $et['etat'] ?>" class="btn btn-sm btn-outline-success">
                  <?php if ($et['etat'] != 1): ?>
                    <i class="fa fa-check" title="Valider"></i>
                  <?php else: ?>
                    <i class="fa fa-times" title="Rejeter"></i>
                  <?php endif; ?>
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
