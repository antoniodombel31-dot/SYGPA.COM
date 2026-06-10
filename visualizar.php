<?php
include("config/db.php");

if(!isset($_GET['id'])){
    header("Location: biblioteca.php");
    exit();
}

$id = intval($_GET['id']);

/* DOWNLOAD CONTADOR */
if(isset($_GET['download'])){
    $conn->query("UPDATE projetos SET downloads = downloads + 1 WHERE id=$id");
    $pdf = $conn->query("SELECT pdf_projeto FROM projetos WHERE id=$id")->fetch_assoc();
    header("Location: uploads/".$pdf['pdf_projeto']);
    exit();
}

/* BUSCAR PROJETO */
$stmt = $conn->prepare("
SELECT p.*, c.nome as curso_nome, d.nome as orientador_nome 
FROM projetos p
LEFT JOIN cursos c ON p.curso_id=c.id
LEFT JOIN docentes d ON p.orientador_id=d.id
WHERE p.id=?
");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: biblioteca.php");
    exit();
}

$projeto = $result->fetch_assoc();

/* BUSCAR INTEGRANTES */
$integrantes = $conn->query("
SELECT e.nome, pe.nota_individual
FROM projeto_estudantes pe
JOIN estudantes e ON pe.estudante_id=e.id
WHERE pe.projeto_id=$id
");

/* BUSCAR MÉDIA */
$media = $conn->query("
SELECT AVG(nota) as media 
FROM avaliacoes 
WHERE projeto_id=$id
")->fetch_assoc();

$mediaValor = number_format($media['media'],2);
$classeMedia = ($mediaValor >= 16) ? "media-alta" : "media-normal";
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Detalhes do Projeto</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI",sans-serif;}

body{
background:linear-gradient(135deg,#001f3f,#0056b3);
padding:40px;
}

.container{
max-width:1000px;
margin:auto;
background:#fff;
border-radius:15px;
padding:40px;
box-shadow:0 20px 50px rgba(0,0,0,0.3);
}

.header{
border-bottom:2px solid #eee;
padding-bottom:20px;
margin-bottom:30px;
}

.header h1{
color:#001f3f;
font-size:30px;
margin-bottom:10px;
}

.badge{
display:inline-block;
background:#0056b3;
color:#fff;
padding:6px 12px;
border-radius:20px;
font-size:13px;
}

.info-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-bottom:30px;
}

.info-box{
background:#f8f9fa;
padding:15px;
border-radius:10px;
border-left:4px solid #0056b3;
}

.info-box strong{
display:block;
font-size:13px;
color:#666;
margin-bottom:5px;
}

.section-title{
margin-top:30px;
margin-bottom:15px;
color:#001f3f;
font-size:20px;
border-bottom:2px solid #eee;
padding-bottom:8px;
}

.resumo{
background:#f4f6f9;
padding:20px;
border-radius:10px;
line-height:1.6;
color:#444;
}

.integrantes ul{
list-style:none;
}

.integrantes li{
padding:10px;
background:#e6f0ff;
margin-bottom:8px;
border-radius:8px;
display:flex;
justify-content:space-between;
}

.avaliacao{
padding:15px;
border-radius:10px;
font-size:18px;
font-weight:bold;
}

.media-alta{
background:#d4edda;
color:#155724;
border-left:6px solid #28a745;
}

.media-normal{
background:#fff3cd;
color:#856404;
border-left:6px solid #ffc107;
}

.actions{
margin-top:30px;
display:flex;
gap:15px;
}

.btn{
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-weight:600;
font-size:14px;
transition:0.3s;
}

.btn-download{
background:#28a745;
color:#fff;
}

.btn-download:hover{
background:#1e7e34;
}

.btn-voltar{
background:#6c757d;
color:#fff;
}

.btn-voltar:hover{
background:#4e555b;
}

@media(max-width:768px){
.info-grid{grid-template-columns:1fr;}
.actions{flex-direction:column;}
}
</style>
</head>
<body>

<div class="container">

<div class="header">
<h1><?php echo htmlspecialchars($projeto['titulo']); ?></h1>
<span class="badge"><?php echo htmlspecialchars($projeto['ano_letivo']); ?></span>
</div>

<div class="info-grid">
<div class="info-box">
<strong>Curso</strong>
<?php echo htmlspecialchars($projeto['curso_nome']); ?>
</div>

<div class="info-box">
<strong>Orientador</strong>
<?php echo htmlspecialchars($projeto['orientador_nome']); ?>
</div>
</div>

<div class="section-title">Resumo</div>
<div class="resumo">
<?php echo nl2br(htmlspecialchars($projeto['resumo'])); ?>
</div>

<div class="section-title">Integrantes do Grupo</div>
<div class="integrantes">
<ul>
<?php while($row = $integrantes->fetch_assoc()){ ?>
<li>
<span><?php echo htmlspecialchars($row['nome']); ?></span>
<span><strong><?php echo $row['nota_individual']; ?>/20</strong></span>
</li>
<?php } ?>
</ul>
</div>

<div class="section-title">Avaliação</div>
<div class="avaliacao <?php echo $classeMedia; ?>">
Média Final: <?php echo $mediaValor; ?> / 20
</div>

<div class="actions">
<a href="visualizar.php?id=<?php echo $id; ?>&download=1" class="btn btn-download">
📥 Baixar PDF (<?php echo $projeto['downloads']; ?> downloads)
</a>

<a href="biblioteca.php" class="btn btn-voltar">
⬅ Voltar para Biblioteca
</a>
</div>

</div>

</body>
</html>