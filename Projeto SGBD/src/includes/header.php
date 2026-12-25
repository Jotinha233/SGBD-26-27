<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $pageTitle ?? "Projeto SGBD" ?></title>

    <link rel="stylesheet" href="/css/template/style.css">
    <link rel="stylesheet" href="/css/template/header.css">
    <link rel="stylesheet" href="/css/template/navbar.css">
    <link rel="stylesheet" href="/css/template/footer.css">
</head>

<body>

    <header class="site-header">

        <h1><?= $pageTitle ?? "Projeto SGBD" ?></h1>

        <?php
        require_once __DIR__ . "/navbar.php";
        ?>

    </header>
    <main class="main-content">