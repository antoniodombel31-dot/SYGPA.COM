<?php
session_start();
$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['msg']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Recuperar Senha - SIGPA</title>
<style>
body{
    margin:0;
    padding:0;
    font-family:"Segoe UI",sans-serif;
    background: linear-gradient(135deg,#1e3a8a,#2563eb);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login-container{
    background:#fff;
    padding:30px;
    border-radius:12px;
    width:380px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
    animation:fadeIn 0.5s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h2{
    color:#1e3a8a;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

input:focus{
    border-color:#2563eb;
    box-shadow:0 0 5px rgba(37,99,235,0.3);
}

button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:6px;
    background:#2563eb;
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e40af;
}

.alert{
    padding:10px;
    margin-bottom:10px;
    border-radius:6px;
    font-size:14px;
}

.success{ background:#dcfce7; color:#166534; }
.error{ background:#fee2e2; color:#991b1b; }

.loader{
    display:none;
    margin-top:10px;
    font-size:13px;
    color:#555;
}

.extra-links{
    margin-top:15px;
}

.extra-links a{
    color:#2563eb;
    text-decoration:none;
}

.extra-links a:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="login-container">
<h2>🔑 Recuperar Senha</h2>

<?php if($msg): ?>
<div class="alert <?= strpos($msg,'sucesso')!==false ? 'success':'error' ?>"><?= $msg ?></div>
<?php endif; ?>

<form method="POST" action="enviar_recuperacao.php" onsubmit="mostrarLoader()">
<input type="email" name="email" id="email" placeholder="Digite seu email" required>
<button type="submit">Enviar Link</button>
<div class="loader" id="loader">Enviando...</div>
</form>

<div class="extra-links">
<a href="login.php">← Voltar ao Login</a>
</div>
</div>

<script>
function mostrarLoader(){
    document.getElementById("loader").style.display = "block";
}
</script>

</body>
</html>