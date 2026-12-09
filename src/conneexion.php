```php
<?php
$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
}

include '_header.php';
?>

<style>
.login-box {
    max-width: 380px;
    margin: 3rem auto;
    text-align: center;
}

.login-box label {
    display: block;
    text-align: left;
    margin: .6rem 0 .2rem;
    font-size: .9rem;
    opacity: .8;
}

.login-box input {
    width: 100%;
    padding: .7rem .8rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

.login-box button {
    margin-top: 1.2rem;
    width: 100%;
    background: #27ae60;
    color: #fff;
    font-weight: 600;
    padding: .8rem;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
}

.login-box button:hover {
    background: #219150;
}

.bonjour {
    margin-top: 1.5rem;
    padding: 12px;
    background: #e8f8ef;
    color: #219150;
    border-radius: 8px;
    font-weight: 600;
}
</style>

<div class="card login-box">

    <h1>👋 Bienvenue</h1>

    <p>Veuillez saisir votre nom pour continuer.</p>

    <form method="POST">

        <label for="nom">Votre nom</label>

        <input
            type="text"
            id="nom"
            name="nom"
            placeholder="Entrez votre nom"
            value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <button type="submit">Valider</button>

    </form>

    <?php if ($nom !== ''): ?>
        <div class="bonjour">
            Bonjour <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?> ! 👋
        </div>
    <?php endif; ?>

</div>

<?php include '_footer.php'; ?>
```
