<?php
session_start();
$pageTitle = "Edicao de dados";
$activePage = "subitens";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/edicao-de-dados.php";

require_once __DIR__ . "/../../includes/footer.php";
