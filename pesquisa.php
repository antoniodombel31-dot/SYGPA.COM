<?php
include("config/db.php");

$busca = $_GET['busca'] ?? '';

$result = $conn->query("
SELECT p.id, p.titulo, c.nome as curso, d.nome as orientador, p.ano_letivo, p.pdf_projeto
FROM projetos p
LEFT JOIN cursos c ON p.curso_id=c.id
LEFT JOIN docentes d ON p.orientador_id=d.id
WHERE p.titulo LIKE '%$busca%' OR c.nome LIKE '%$busca%' OR d.nome LIKE '%$busca%'
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Pesquisa de Projetos</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/scripts.js"></script>
</head>
<body>
<h1>Pesquisa de Projetos</h1>
<form method="GET">
<input type="text" name="busca" value="<?php echo $busca; ?>" placeholder="Pesquisar por título, curso ou orientador">
<button type="submit">Buscar</button>
</form>
<table border="1">
<tr><th>Título</th><th>Curso</th><th>Orientador</th><th>Ano</th><th>Download</th></tr>
<?php while($p = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $p['titulo']; ?></td>
<td><?php echo $p['curso']; ?></td>
<td><?php echo $p['orientador']; ?></td>
<td><?php echo $p['ano_letivo']; ?></td>
<td><a href="uploads/<?php echo $p['pdf_projeto']; ?>" download>Download PDF</a></td>
</tr>
<?php } ?>
</table>
</body>
</html>