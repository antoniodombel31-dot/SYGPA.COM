<?php
session_start();
include("config/db.php");


$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND status='ativo'";
$result = $conn->query($sql);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    if(password_verify($senha,$user['senha'])){

        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nome'] = $user['nome'];

        header("Location: admin/dashboard.php");
        exit;

    }else{
        header("Location: login.php?erro=1");
    }

}else{
    header("Location: login.php?erro=1");
}
?>