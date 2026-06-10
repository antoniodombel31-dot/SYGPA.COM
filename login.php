<?php
session_start();
$erro = $_SESSION['erro'] ?? null;
unset($_SESSION['erro']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login SIGPA-IPK</title>
<style>
/* RESET */
* { margin:0; padding:0; box-sizing:border-box; font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }

/* BODY */
body {
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #001f3f, #003f88); /* Azul escuro oficial */
}

/* CONTAINER LOGIN */
.login-form {
    position:relative;
    width:360px;
    background-image: url('assets/images/IPK.jpg');
    background-size: cover;
    background-position: center;
    border-radius:12px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    padding:40px 30px;
    color:#fff;
    text-align:center;
    overflow:hidden;
}

/* OVERLAY */
.login-form::before {
    content:'';
    position:absolute;
    top:0; left:0; right:0; bottom:0;
    background: rgba(0,0,0,0.5); /* Sobreposição escura */
    border-radius:12px;
    z-index:0;
}

/* CONTEÚDO SOBREPOSTO */
.login-form * { position:relative; z-index:1; }

/* LOGO */
.login-form img {
    width:80px;
    height:80px;
    border-radius:12px;
    margin-bottom:15px;
    border: 2px solid #ff8c00; /* Laranja oficial */
}

/* TÍTULO */
.login-form h2 {
    margin-bottom:25px;
    font-size:24px;
    font-weight:700;
    color:#ff8c00; /* Laranja oficial IPK */
}

/* ALERTAS */
.alert {
    background-color: rgba(255,0,0,0.7);
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:14px;
}

/* INPUTS COM ÍCONES */
.input-group {
    position:relative;
    margin-bottom:20px;
}

.input-group input {
    width:100%;
    padding:12px 40px 12px 15px;
    border-radius:8px;
    border:none;
    font-size:14px;
    outline:none;
    background-color: rgba(255,255,255,0.9);
    color:#001f3f; /* Texto azul escuro */
    transition:0.3s;
}

.input-group input:focus {
    box-shadow: 0 0 6px rgba(255,140,0,0.6); /* Laranja no foco */
}

.input-group span {
    position:absolute;
    right:12px;
    top:50%;
    transform: translateY(-50%);
    font-size:16px;
    color:#666;
}

/* BOTÃO */
button {
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff8c00; /* Laranja oficial */
    color:#fff;
    font-weight:bold;
    cursor:pointer;
    font-size:16px;
    transition: all 0.3s ease;
}

button:hover {
    background:#e67300;
    transform: translateY(-2px);
}

/* LINKS */
.extra-links {
    margin-top:15px;
}
.extra-links a {
    color:#ff8c00;
    font-size:13px;
    text-decoration:none;
}
.extra-links a:hover { text-decoration:underline; }

/* RESPONSIVO */
@media(max-width:400px){
    .login-form { width:90%; padding:20px; }
    .login-form h2 { font-size:20px; }
    button { font-size:14px; }
}

/* PLACEHOLDER */
input::placeholder {
    color:#666;
    font-weight:500;
}
</style>
</head>
<body>

<form class="login-form" method="POST" action="autenticar.php">
    <img src="assets/images/IG.jpg" alt="Logo SIGPA">
    <h2>Login SIGPA-IPK</h2>

    <?php if($erro): ?>
        <div class="alert"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
        <span>📧</span>
    </div>

    <div class="input-group">
        <input type="password" name="senha" placeholder="Senha" required>
        <span>🔒</span>
    </div>

    <button type="submit">Entrar</button>

    <div class="extra-links">
        <a href="recuperar.php">Esqueceu a senha?</a>
    </div>
</form>

</body>
</html>