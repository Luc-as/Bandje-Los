<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$rol = $_SESSION["rol"] ?? "";

if ($rol === "coordinator") {
    header("Location: coordinator.php");
    exit;
}

if ($rol === "monteur") {
    header("Location: monteur.php");
    exit;
}

session_destroy();
header("Location: login.php");
exit;