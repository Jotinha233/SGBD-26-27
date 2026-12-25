<?php
session_start();
$pageTitle = "Inserção de Valores";
$activePage = "insercaovalores";
require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../includes/header.php";

require_once __DIR__ . "/insercao-de-valores.php";

require_once __DIR__ . "/../../includes/footer.php";
