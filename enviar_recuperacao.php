<?php
session_start();
require_once "config/db.php"; // Conexão MySQLi

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = $_POST['email'] ?? '';

    if(empty($email)){
        $_SESSION['msg'] = "Digite um email válido!";
        header("Location: recuperar.php");
        exit();
    }

    // Verifica se email existe
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){

        $token = bin2hex(random_bytes(16)); // token seguro
        $update = $conn->prepare("UPDATE usuarios SET token_recuperacao=? WHERE email=?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        // Mensagem com link (para teste, depois pode enviar email)
        $_SESSION['msg'] = "Link gerado com sucesso!<br>
        <a href='nova_senha.php?token=$token'>Clique aqui para redefinir</a>";

    } else {
        $_SESSION['msg'] = "Email não encontrado!";
    }

    header("Location: recuperar.php");
    exit();
}else{
    echo "Acesso inválido!";
}