<?php
session_start();
$id = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Liste des Assurés - SUNA Assurances RDC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap 4 pour styles -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  
  <style>
    body {
      margin: 20px;
      font-family: Arial, sans-serif;
      background-color: #fff;
      color: #212529;
    }
    .header {
      text-align: center;
      margin-bottom: 30px;
    }
    .header img {
      width: 100px;
      height: 120px;
      margin-bottom: 10px;
    }
    .header h2 {
      font-weight: bold;
      text-decoration: underline;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
    }
    thead {
      background-color: #007bff;
      color: white;
    }
    th, td {
      padding: 8px 10px;
      border: 1px solid #dee2e6;
      text-align: left;
      vertical-align: middle;
    }
    tbody tr:nth-child(even) {
      background-color: #f8f9fa;
    }
    @media print {
      body {
        margin: 0;
      }
    }
  </style>
</head>
<body>

<?php 
    require_once("../../model/bdd/connexion.php");
    require_once('../../model/selection_candidat-2.php');
?>

<div class="header">
  <h2>Liste des Assurés de SONAS RDC</h2>
</div>

<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom complet</th>
        <th>Sexe</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Numéro d'assurance</th>
        <th>Demande</th>
        <th>Adresse</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($et = $resultat->fetch()) { ?>
        <tr>
          <td><?= $id ?></td>
          <td><?= htmlspecialchars($et['nom'] . " " . $et['postnom'] . " " . $et['prenom']) ?></td>
          <td><?= htmlspecialchars($et['sexe']) ?></td>
          <td><?= htmlspecialchars($et['email']) ?></td>
          <td>+<?= htmlspecialchars($et['numero']) ?></td>
          <td>
            <?php 
              if ($et['etat'] == 1) {
                echo htmlspecialchars($et['num_assurance']);
              } else {
                echo "<em>Pas disponible</em>";
              }
            ?>
          </td>
          <td><?= htmlspecialchars($et['demande']) ?></td>
          <td><?= htmlspecialchars($et['adresse']) ?></td>
          <td><?= htmlspecialchars($et['dates']) ?></td>
        </tr>
      <?php $id++; } ?>
    </tbody>
  </table>
</div>

</body>
</html>
