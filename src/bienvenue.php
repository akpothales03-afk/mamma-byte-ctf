<?php
session_start();

if (!isset($_SESSION['login'])) {
    header('Location: connexion.php');
    exit;
}

$nom = $_SESSION['login'];
include '_header.php';
?>
<style>
.login-box{max-width:380px;margin:3rem auto;text-align:center}
.salutation{margin-top:1rem;font-size:1.1rem;color:#219150;font-weight:600}
.login-box a{display:inline-block;margin-top:1.2rem;color:#27ae60;text-decoration:none;font-weight:600}
.login-box a:hover{text-decoration:underline}
</style>

<div class="card login-box">
  <h1>👋 Bienvenue</h1>
  <p class="salutation">Bonjour, <?= htmlspecialchars($nom) ?> !</p>
  <a href="deconnexion.php">Se déconnecter</a>
</div>
<?php include '_footer.php'; ?>
