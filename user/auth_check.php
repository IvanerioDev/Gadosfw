<?php
session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'usuario') {
    header("Location: ../index.php");
    exit();
}
?>