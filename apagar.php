<?php 

$host = 'localhost';
$dbName = 'financas';
$dbUser = 'root';
$dbPassword ='';

$pdo = new PDO(
 "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
   $dbUser,
   $dbPassword
);

 $stmt = $pdo->query("DELETE FROM usuarios WHERE id = {$_GET['id']}");
   header("location: dashboard.php");
   exit;
   ?>