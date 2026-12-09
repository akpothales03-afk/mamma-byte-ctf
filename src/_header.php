<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mamma Byte · Pizzeria Napolitaine</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
<div class="flagbar"></div>
<header>
  <a href="/" class="logo">Mamma <span>Byte</span> 🍕</a>
  <nav>
    <a href="/#pizzas">Nos pizzas</a>
    <a href="/#salle">La salle</a>
    <a href="/menu.php?page=margherita.php">Le menu</a>
    <a href="/cuisine.php">Cuisine <small>staff</small></a>
  </nav>
</header>
