<?php
session_start();
$pageTitle = "Gestão de Registos";
$activePage = "registos";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";
require_once __DIR__ . "/gestao-de-registos.php";
require_once __DIR__ . "/../../includes/footer.php";
