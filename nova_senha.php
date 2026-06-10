<?php
session_start();
require_once "config/db.php";

$token = $_GET['token'] ?? '';

if(empty($token)){
    die("Token inválido!");
}

// Verifica token no banco usando MySQLi
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE token_recuperacao = ?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows !== 1){
    die("Token inválido ou expirado!");
}

// Se o POST do formulário chegou, altera senha
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $senha = $_POST['senha'] ?? '';
    $senha_confirm = $_POST['senha_confirm'] ?? '';

    if(empty($senha) || empty($senha_confirm)){
        $msg = "Preencha todos os campos!";
    } elseif($senha !== $senha_confirm){
        $msg = "As senhas não coincidem!";
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE usuarios SET senha = ?, token_recuperacao = NULL WHERE token_recuperacao = ?");
        $update->bind_param("ss", $senha_hash, $token);
        $update->execute();

        $_SESSION['msg'] = "Senha alterada com sucesso!";
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Nova Senha - SIGPA</title>
<style>
body{
    font-family:"Segoe UI",sans-serif;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:#fff;
    padding:30px;
    border-radius:12px;
    width:380px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
}

h2{color:#1e3a8a;margin-bottom:20px;}
input{width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:6px;outline:none;}
input:focus{border-color:#2563eb;box-shadow:0 0 5px rgba(37,99,235,0.3);}
button{width:100%;padding:12px;margin-top:10px;border:none;border-radius:6px;background:#2563eb;color:#fff;font-weight:bold;cursor:pointer;}
button:hover{background:#1e40af;}
.alert{padding:10px;margin-bottom:10px;border-radius:6px;font-size:14px;color:#fff;background:#ef4444;}
</style>
</head>
<body>

<div class="container">
<h2>🔑 Redefinir Senha</h2>

<?php if(!empty($msg)): ?>
<div class="alert"><?= $msg ?></div>
<?php endif; ?>

<form method="POST">
<input type="password" name="senha" placeholder="Nova senha" required>
<input type="password" name="senha_confirm" placeholder="Confirme a senha" required>
<button type="submit">Alterar Senha</button>
</form>

</div>
</body>
</html>