<?php
session_start();
require_once('securico.php');
require_once("../../model/bdd/connexion.php");
require_once('../../model/selection_candidat.php');
$id = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Assurances</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      padding-top: 70px;
      background-color: #f9f9f9;
    }
    .panel {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
    }
    .table td, .table th {
      vertical-align: middle;
    }
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

<!-- Contenu principal -->
<div class="container">
  <div class="panel mb-4">
    <h4 class="mb-3 text-primary">Recherche d'assureurs</h4>
    <form method="get" class="form-inline">
      <div class="form-group mr-2">
        <label class="mr-2">Nom :</label>
        <input type="text" name="mot1" class="form-control" placeholder="Nom du candidat" value="<?= htmlspecialchars($mot1) ?>">
      </div>

      <div class="form-group mr-2">
        <label class="mr-2">État :</label>
        <select name="mot2" class="form-control" onchange="this.form.submit()">
          <option value="all" <?= ($mot2 === "all") ? 'selected' : '' ?>>Tous</option>
          <option value="1" <?= ($mot2 === "1") ? 'selected' : '' ?>>Validés</option>
          <option value="0" <?= ($mot2 === "0") ? 'selected' : '' ?>>Non validés</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success"><i class="fas fa-search"></i></button>

      <a href="ajout-assureur.php" class="btn btn-primary ml-2" title="Ajouter un assureur"><i class="fas fa-plus"></i></a>
      <a href="imprimer.php" class="btn btn-dark ml-2" title="Imprimer les validés"><i class="fas fa-print"></i></a>
      <a href="imprime1.php" class="btn btn-danger ml-2" title="Imprimer les non-validés"><i class="fas fa-print"></i></a>
    </form>
  </div>

  <div class="panel mb-4">
    <h5 class="text-center mb-4"><i class="fas fa-user-circle"></i> Bienvenue <?= $_SESSION['username'] ?></h5>

    <h4 class="text-dark mb-3"><i class="fas fa-file-alt"></i> Liste des demandes d'assurance</h4>
    <div class="table-responsive">
      <table class="table table-striped table-hover table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>#</th>
            <th>Nom complet</th>
            <th>Sexe</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Num. Assurance</th>
            <th>Demande</th>
            <th>Adresse</th>
            <th>Fichier</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($et = $resultat->fetch()): ?>
            <tr class="<?= $et['etat'] == 1 ? 'table-success' : 'table-danger' ?>">
              <td><?= $id++ ?></td>
              <td><?= htmlspecialchars($et['nom'] . ' ' . $et['postnom'] . ' ' . $et['prenom']) ?></td>
              <td><?= $et['sexe'] ?></td>
              <td><?= $et['email'] ?></td>
              <td>+<?= $et['numero'] ?></td>
              <td><?= $et['etat'] == 1 ? $et['num_assurance'] : '<span class="text-muted">Non disponible</span>' ?></td>
              <td><?= $et['demande'] ?></td>
              <td><?= $et['adresse'] ?></td>
              <td><a href="../pdf/<?= $et['chemin'] ?>" target="_blank"><?= $et['fichier'] ?></a></td>
              <td><?= $et['dates'] ?></td>
              <td>
                <a onclick="return confirm('Confirmez la suppression ?');" href="../../model/supprimer-candidat.php?id=<?= $et['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></a>
                <a href="activeetudiant.php?id=<?= $et['id'] ?>&etat=<?= $et['etat'] ?>" class="btn btn-sm btn-outline-success">
                  <?= $et['etat'] != 1 ? '<i class="fas fa-check" title="Valider"></i>' : '<i class="fas fa-times" title="Rejeter"></i>' ?>
                </a>
                <a href="Editetudiant.php?id=<?= $et['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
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
