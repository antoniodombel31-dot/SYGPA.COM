<?php
session_start();
require_once "config/db.php";

if(isset($_POST['atualizar'])){

    $token = $_POST['token'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = $conn->prepare("UPDATE usuarios SET senha=?, token_recuperacao=NULL WHERE token_recuperacao=?");
    $sql->execute([$senha, $token]);

    $_SESSION['msg'] = "Senha atualizada com sucesso!";
    header("Location: login.php");
    exit;
}