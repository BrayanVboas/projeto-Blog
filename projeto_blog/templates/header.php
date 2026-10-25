<?php
include_once(__DIR__ . "/../helpers/uri.php");
include_once(__DIR__ . "/../data/posts.php");
include_once(__DIR__ . "/../data/categoria.php");
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width,initial-scale=1.0">
    <title>Blog Codar</title>
    <link rel="stylesheet" href="CSS/styles.css">
</head>
<body>

<header>
    <a href="<?= $BASE_URL ?>" id="logo">

        <img src="<?= $BASE_URL?>img/logo.svg" alt="Blog Codar">
    </a>

    <nav id="navbar">
        <ul>
            <li><a href="<?= $BASE_URL?>" class="nav-link">HOME</a></li>
            <li><a href="#" class="nav-link">Categorias</a></li>
            <li><a href="#" class="nav-link">Sobre</a></li>
            <li><a href="<?= $BASE_URL?>contato.php" class="nav-link">Contado</a></li>
        </ul>
    </nav>
</header>
