<?php
session_start();
$pageTitle = "Gestão de Unidades";
$activePage = "unidades";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/gestao-de-unidades.php";

require_once __DIR__ . "/../../includes/footer.php";
