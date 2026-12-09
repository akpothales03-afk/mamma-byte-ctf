<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: /connexion.php');
    exit;
}
$nom = $_SESSION['user']['nom'];

// Emplois du temps par employé (Mamma Byte : fermé le lundi, service 18h–23h)
$plannings = [
    'Luigi'  => ['Mar'=>'17:00 – 23:30','Mer'=>'17:00 – 23:30','Jeu'=>'17:00 – 23:30','Ven'=>'17:00 – 00:00','Sam'=>'17:00 – 00:00','Dim'=>'17:00 – 23:00'],
    'Roland' => ['Mar'=>'17:30 – 23:30','Mer'=>'Repos','Jeu'=>'17:30 – 23:30','Ven'=>'17:30 – 00:00','Sam'=>'17:30 – 00:00','Dim'=>'17:30 – 23:00'],
    'Emilie' => ['Mar'=>'18:00 – 23:00','Mer'=>'18:00 – 23:00','Jeu'=>'Repos','Ven'=>'18:00 – 23:30','Sam'=>'18:00 – 23:30','Dim'=>'18:00 – 23:00'],
    'Eliane' => ['Mar'=>'Repos','Mer'=>'Repos','Jeu'=>'18:00 – 23:00','Ven'=>'18:00 – 23:30','Sam'=>'18:00 – 23:30','Dim'=>'18:00 – 23:00'],
    'Carlos' => ['Mar'=>'18:30 – 23:00','Mer'=>'18:30 – 23:00','Jeu'=>'18:30 – 23:00','Ven'=>'18:30 – 00:00','Sam'=>'18:30 – 00:00','Dim'=>'Repos'],
    'Loane'  => ['Mar'=>'Repos','Mer'=>'Repos','Jeu'=>'Repos','Ven'=>'18:00 – 23:00','Sam'=>'18:00 – 23:00','Dim'=>'18:00 – 23:00'],
];
$jours = ['Mar','Mer','Jeu','Ven','Sam','Dim'];
$planning = $plannings[$nom] ?? null;

// Fragment confié à chaque employé (à réassembler dans l'ordre d'ancienneté)
$morceaux = [
    'Luigi'  => 'fUMSW',
    'Eliane' => 'WWSRq',
    'Roland' => 'txDfq',
    'Emilie' => 'BKDPW',
    'Loane'  => '1ifg',
    'Carlos' => 'Gu8j',
];
$morceau = $morceaux[$nom] ?? null;

include '_header.php';
?>
<style>
.edt{width:100%;border-collapse:collapse;margin-top:1rem}
.edt th,.edt td{padding:.7rem .6rem;text-align:center;border-bottom:1px solid #eee}
.edt th{background:rgba(0,0,0,.04);font-weight:600}
.edt td.repos{color:#b0a99f;font-style:italic}
.badge{display:inline-block;margin-left:.4rem;font-size:.8rem;padding:.15rem .6rem;
  background:rgba(39,174,96,.15);color:#219150;border-radius:20px;vertical-align:middle}
.fragment{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:1.6rem;letter-spacing:.15rem;
  font-weight:700;color:#1a1410;background:rgba(224,169,75,.18);display:inline-block;
  padding:.5rem 1.1rem;border-radius:10px;border:1px dashed var(--or,#c8972b);margin:.4rem 0}
.hint{margin-top:.8rem;opacity:.7;font-size:.9rem;font-style:italic}
</style>

<div class="card">
  <h1>👋 Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?> <span class="badge">connecté</span></h1>
  <p>Bienvenue dans ton espace personnel Mamma Byte.</p>
</div>

<div class="card">
  <h2>🗓️ Ton emploi du temps</h2>
  <?php if ($planning): ?>
  <table class="edt">
    <tr><?php foreach ($jours as $j) echo "<th>$j</th>"; ?></tr>
    <tr>
      <?php foreach ($jours as $j):
        $v = $planning[$j] ?? 'Repos';
        $cls = ($v === 'Repos') ? ' class="repos"' : '';
        echo "<td$cls>" . htmlspecialchars($v) . "</td>";
      endforeach; ?>
    </tr>
  </table>
  <p style="margin-top:1rem;opacity:.7;font-size:.9rem;">Lundi : pizzeria fermée. 🍕</p>
  <?php else: ?>
  <p>Aucun emploi du temps enregistré pour ce compte.</p>
  <?php endif; ?>
</div>

<?php if ($morceau): ?>
<div class="card">
  <h2>🔖 Mémo personnel</h2>
  <p>Le chef m'a confié ce fragment à garder précieusement :</p>
  <div class="fragment"><?= htmlspecialchars($morceau) ?></div>
</div>
<?php endif; ?>

<p style="text-align:center;margin:1.5rem 0;">
  <a href="/deconnexion.php">Se déconnecter</a>
</p>
<?php include '_footer.php'; ?>
