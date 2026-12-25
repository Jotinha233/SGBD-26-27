<?php
session_start();
$pageTitle = "Gestão de Valores Permitidos";
$activePage = "valorespermitidos";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/gestao-de-valores-permitidos.php";

require_once __DIR__ . "/../../includes/footer.php";
