<?php
require '../db.php';
session_start();
if (!$_SESSION['admin']) die('403');

$id = $_GET['id'];
$pdo->exec("DELETE FROM exhibits WHERE id=$id");
header('Location: index.php');