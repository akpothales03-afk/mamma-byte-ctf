<?php
session_start();
require_once __DIR__ . '/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $hash     = hash('sha256', $password);

    try {
        // REQUÊTE VOLONTAIREMENT VULNÉRABLE (injection SQL) — challenge CTF.
        // login ET mot de passe concaténés bruts : bypass possible avec  ' OR 1=1 --
        // ou connexion ciblée avec  Luigi' --   (le AND mot_de_passe est commenté).
        $sql = "SELECT id, nom, prenom, mot_de_passe
                FROM users
                WHERE nom = '$login' AND mot_de_passe = '$hash'";

        $rows = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($rows)) {
            // Au moins une ligne -> connecté (identifiants valides OU bypass par injection)
            $_SESSION['user'] = [
                'nom'    => $rows[0]['nom'],
                'prenom' => $rows[0]['prenom'],
            ];
            header('Location: /espace.php');
            exit;
        }

        $erreur = 'Identifiants invalides.';

    } catch (PDOException $e) {
        // Erreurs SQL affichées : utile pour l'injection basée sur l'erreur.
        $erreur = 'Erreur SQL : ' . $e->getMessage();
    }
}

include '_header.php';
?>
<style>
.login-box{max-width:400px;margin:3rem auto;text-align:center}
.login-box label{display:block;text-align:left;margin:.7rem 0 .25rem;font-size:.9rem;opacity:.8}
.login-box input{width:100%;padding:.72rem .8rem;border-radius:8px;border:1px solid #ccc;box-sizing:border-box}
.login-box button{margin-top:1.3rem;width:100%;background:#27ae60;color:#fff;font-weight:600;
  padding:.8rem;border:none;border-radius:8px;font-size:1rem;cursor:pointer}
.login-box button:hover{background:#219150}
.erreur{margin-top:1rem;padding:12px;background:#fdeaea;color:#c0392b;border-radius:8px;
  text-align:left;overflow-wrap:anywhere;font-size:.9rem}
</style>

<div class="card login-box">
  <h1>🔐 Connexion</h1>
  <p>Espace réservé au personnel de Mamma Byte.</p>

  <form method="POST">
    <label for="login">Login</label>
    <input type="text" id="login" name="login" autofocus
           value="<?= htmlspecialchars($_POST['login'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password">

    <button type="submit">Se connecter</button>
  </form>

  <?php if ($erreur !== ''): ?>
    <div class="erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
</div>
<?php include '_footer.php'; ?>
