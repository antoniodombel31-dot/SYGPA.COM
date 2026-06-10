<?php
include("config/db.php");

$novaSenha = "123456"; // senha que você quer
$hash = password_hash($novaSenha, PASSWORD_DEFAULT);

$conn->query("UPDATE usuarios SET senha='$hash' WHERE email='admin@siprok.com'");
echo "Senha do admin atualizada com sucesso! Use $novaSenha para login.";
?>