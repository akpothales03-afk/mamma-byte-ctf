<?php include '_header.php'; ?>
<h1 style="text-align:center;">👨‍🍳 Notre équipe</h1>
<p style="opacity:.75;margin-top:-.4rem;text-align:center;">La brigade qui fait vivre Mamma Byte, du four à la salle, selon leur ancienneté.</p>

<style>
.team{display:flex;flex-wrap:wrap;justify-content:center;align-items:flex-start;
  gap:1.6rem 1.2rem;margin:2.5rem 0 1rem;}
.member{width:175px;display:flex;flex-direction:column;align-items:center;text-align:center;}
.member:nth-child(even){transform:translateY(30px);}
.figure{position:relative;width:130px;height:185px;margin-bottom:.9rem;}
.figure .body{position:absolute;bottom:0;left:50%;transform:translateX(-50%);
  width:116px;height:140px;border-radius:58px 58px 22px 22px;}
.figure .head{position:absolute;top:0;left:50%;transform:translateX(-50%);
  width:106px;height:106px;border-radius:50%;object-fit:cover;z-index:2;
  border:5px solid #fff;box-shadow:0 5px 14px rgba(0,0,0,.22);background:#fff;}
.member h4{margin:.15rem 0;font-size:1.02rem;text-transform:uppercase;letter-spacing:.6px;}
.member .role{margin:0 0 .35rem;font-size:.82rem;font-weight:600;opacity:.9;}
.member p.bio{margin:0;font-size:.8rem;opacity:.7;line-height:1.5;}
.member .ordre{margin:.2rem 0 .45rem;width:34px;height:34px;line-height:34px;border-radius:50%;
  background:#1a1410;color:#fff;font-weight:700;font-size:1.05rem;box-shadow:0 4px 10px rgba(0,0,0,.25);}
@media(max-width:640px){.member:nth-child(even){transform:none;}}
</style>

<div class="card">
  <div class="team">

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#e5433d;"></div>
        <img class="head" src="/assets/staff/chef_luigi.jpg" alt="Luigi" style="border-color:#e5433d;">
      </div>
      <div class="ordre">1</div>
      <h4 style="color:#e5433d;">Luigi</h4>
      <p class="role" style="color:#e5433d;">Chef pizzaiolo &amp; patron</p>
      <p class="bio">Fondateur de Mamma Byte, gardien de la recette secrète de la maison.</p>
    </div>

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#ef7d1a;"></div>
        <img class="head" src="/assets/staff/roland.jpg" alt="Roland" style="border-color:#ef7d1a;">
      </div>
      <div class="ordre">3</div>
      <h4 style="color:#ef7d1a;">Roland</h4>
      <p class="role" style="color:#ef7d1a;">Second pizzaiolo</p>
      <p class="bio">Maître du four à bois : 450 °C maîtrisés sans jamais se brûler.</p>
    </div>

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#e0a100;"></div>
        <img class="head" src="/assets/staff/emilie.jpg" alt="Émilie" style="border-color:#e0a100;">
      </div>
      <div class="ordre">4</div>
      <h4 style="color:#c98f00;">Émilie</h4>
      <p class="role" style="color:#c98f00;">Responsable de salle</p>
      <p class="bio">Accueille chaque client comme un membre de la famiglia.</p>
    </div>

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#5aa832;"></div>
        <img class="head" src="/assets/staff/eliane.jpg" alt="Éliane" style="border-color:#5aa832;">
      </div>
      <div class="ordre">2</div>
      <h4 style="color:#4e9a2b;">Éliane</h4>
      <p class="role" style="color:#4e9a2b;">Caisse &amp; comptabilité</p>
      <p class="bio">Rigoureuse jusqu'au centime : aucune commande ne lui échappe.</p>
    </div>

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#2f9bd6;"></div>
        <img class="head" src="/assets/staff/carlos.jpg" alt="Carlos" style="border-color:#2f9bd6;">
      </div>
      <div class="ordre">6</div>
      <h4 style="color:#2f9bd6;">Carlos</h4>
      <p class="role" style="color:#2f9bd6;">Livraisons</p>
      <p class="bio">Vos pizzas livrées encore fumantes, en un temps record.</p>
    </div>

    <div class="member">
      <div class="figure">
        <div class="body" style="background:#8e63c9;"></div>
        <img class="head" src="/assets/staff/loane.jpg" alt="Loane" style="border-color:#8e63c9;">
      </div>
      <div class="ordre">5</div>
      <h4 style="color:#8e63c9;">Loane</h4>
      <p class="role" style="color:#8e63c9;">Apprentie en salle</p>
      <p class="bio">La relève de Mamma Byte, pleine d'énergie et de sourires.</p>
    </div>

  </div>
</div>

<style>
.btn-connexion{display:inline-block;background:#27ae60;color:#fff;font-weight:600;
  padding:.85rem 2.4rem;border-radius:10px;text-decoration:none;font-size:1.05rem;
  box-shadow:0 8px 18px rgba(39,174,96,.35);transition:background .15s,transform .15s}
.btn-connexion:hover{background:#219150;transform:translateY(-1px)}
</style>

<div class="card" style="text-align:center;">
  <h2>🔐 Espace personnel</h2>
  <p>Accès réservé à l'équipe de Mamma Byte.</p>
  <p style="margin:1.4rem 0;">
    <a href="/connexion.php" class="btn-connexion">Se connecter</a>
  </p>
</div>
<?php include '_footer.php'; ?>
