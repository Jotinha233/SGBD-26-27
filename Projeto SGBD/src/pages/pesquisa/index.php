<?php
session_start();
$pageTitle = "Pesquisa";
$activePage = "pesquisa";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/pesquisa.php";

require_once __DIR__ . "/../../includes/footer.php";
