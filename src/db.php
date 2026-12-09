<?php

// Base déplacée hors du webroot (non téléchargeable par HTTP)
$db_path = '/data/mamma.db';

try {
    $conn = new PDO('sqlite:' . $db_path);

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $conn->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die("Erreur SQLite : " . htmlspecialchars($e->getMessage()));

}
