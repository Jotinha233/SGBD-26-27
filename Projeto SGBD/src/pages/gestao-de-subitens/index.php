<?php
session_start();
$pageTitle = "Gestão de Subitens";
$activePage = "subitens";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/gestao-de-subitens.php";

require_once __DIR__ . "/../../includes/footer.php";
