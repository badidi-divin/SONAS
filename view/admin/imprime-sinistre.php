<?php
session_start();
$id = 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Liste des cas de sinistre non traités</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap CSS CDN -->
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
      background-color: #17a2b8;
      color: white;
    }
    th, td {
      padding: 8px 12px;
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
  require_once('../../model/selection_sinistre1.php');
?>

<div class="header">

  <h2>Liste des cas de sinistre non traités</h2>
</div>

<div class="table-responsive">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Numéro d'assurance</th>
        <th>Message</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($et = $resultat->fetch()) { ?>
      <tr>
        <td><?= $id ?></td>
        <td><?= htmlspecialchars($et['num_assurance']) ?></td>
        <td><?= nl2br(htmlspecialchars($et['message'])) ?></td>
        <td><?= htmlspecialchars($et['dates']) ?></td>
      </tr>
      <?php $id++; } ?>
    </tbody>
  </table>
</div>

</body>
</html>
