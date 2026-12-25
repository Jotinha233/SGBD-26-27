<?php
session_start();
$pageTitle = "Gestão de Itens";
$activePage = "itens";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/gestao-de-itens.php";

require_once __DIR__ . "/../../includes/footer.php";
