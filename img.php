<?php

$host = "localhost";
$user = "root";
$pass = "root";
$db   = "ian";

$conn = new mysqli($host, $user, $pass, $db);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT imagem FROM produtos WHERE id_produto = $id LIMIT 1";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
        header("Content-Type: image/jpeg");
        echo $row['imagem'];
    } else {
        // Imagem padrão ou mensagem de erro
        header("Content-Type: image/jpeg");
        readfile("img/default.jpg");
    }