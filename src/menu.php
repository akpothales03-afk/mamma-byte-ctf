<?php include '_header.php'; ?>
<div class="pagehead">
  <h1>📜 Le Menu</h1>
  <p>Les fiches de nos pizzas, directement depuis la cuisine du chef.</p>
</div>
<section class="wrap">
  <div class="chips">
    <a href="?page=margherita.php">Margherita</a>
    <a href="?page=napolitaine.php">Napolitaine</a>
    <a href="?page=romano.php">Al Romano</a>
    <a href="?page=calzone.php">Calzone</a>
    <a href="?page=taglio.php">Al Taglio</a>
  </div>
  <div class="card">
<?php
    // Le chef charge la fiche demandée depuis le dossier "pizzas/".
    // (Note du stagiaire : aucune vérification sur le paramètre... c'est pratique pour debugger 🤷)
    $page = $_GET['page'] ?? 'margherita.php';
    if (!@include('pizzas/' . $page)) {
        echo '<p class="erreur">🍕 Fiche introuvable : pizzas/' . htmlspecialchars($page) . '</p>';
    }
?>
  </div>
</section>
<?php include '_footer.php'; ?>
