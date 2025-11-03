<?php
session_start();
$id = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Liste des Assurés en Validation - SUNA Assurances RDC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap 4 CDN pour styles -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  
  <style>
    body {
      margin: 20px;
      font-family: Arial, sans-serif;
      background-color: #fff;
      color: #212529;
    }
    h2 {
      margin-bottom: 30px;
      font-weight: bold;
      text-decoration: underline;
      text-align: center;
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
    /* Pour impression : cacher le bouton */
    @media print {
      #print-btn {
        display: none;
      }
      body {
        margin: 0;
      }
    }
    #print-btn {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<?php 
    require_once("../../model/bdd/connexion.php");
    require_once('../../model/selection_candidat-1.php');
?>

<button id="print-btn" class="btn btn-primary" onclick="window.print()">
  <i class="fas fa-print"></i> Imprimer la liste
</button>

<h2>Liste des Assurés en cours de validation de SONAS  RDC</h2>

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

<!-- FontAwesome CDN pour l'icône du bouton imprimer -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

</body>
</html>
