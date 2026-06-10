<?php
include("config/db.php");

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGPA - Sistema de Projetos Acadêmicos</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* ===== Reset básico ===== */
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* ===== Corpo ===== */
body {
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #1e3a8a, #ffcc00);
}

/* ===== Container ===== */
.container {
    background: rgba(255,255,255,0.95);
    padding:40px 50px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    max-width:500px;
    width:100%;
    text-align:center;
    animation: fadeIn 1s ease-in-out;
}

/* ===== Logo ===== */
.container img {
    width:100px;
    height:100px;
    margin-bottom:20px;
}

/* ===== Título ===== */
.container h1 {
    color:#1e3a8a;
    margin-bottom:15px;
    font-size:28px;
}

/* ===== Texto ===== */
.container p {
    font-size:16px;
    color:#333;
    margin-bottom:30px;
}

/* ===== Botões ===== */
.container a {
    display:inline-block;
    margin:10px 15px;
    padding:12px 25px;
    background:#1e3a8a;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.container a:hover {
    background:#2563eb;
}

/* ===== Animação ===== */
@keyframes fadeIn {
    from {opacity:0; transform: translateY(-20px);}
    to {opacity:1; transform: translateY(0);}
}

/* ===== Responsividade ===== */
@media(max-width:600px){
    .container { padding:30px 20px; }
    .container h1 { font-size:24px; }
    .container a { padding:10px 20px; margin:8px; }
}
</style>
</head>
<body>

<div class="container">
    <img src="assets/images/IG.jpg" alt="Logo SIPROK">
    <h1>SIGPA-IPK</h1>
    <p>Consulte projetos acadêmicos já defendidos e acompanhe o progresso acadêmico de forma organizada e profissional.</p>
    <a href="login.php">Login Admin</a>
    <a href="biblioteca.php">Biblioteca Pública</a>
</div>

</body>
</html>