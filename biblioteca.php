<?php
include("config/db.php");

// Buscar todos os projetos com vinculação a pessoas, cursos e orientadores
$sql = "
SELECT p.*, c.nome as curso_nome, d.nome as orientador_nome
FROM projetos p
LEFT JOIN cursos c ON p.curso_id=c.id
LEFT JOIN docentes d ON p.orientador_id=d.id
ORDER BY p.ano_letivo DESC, p.titulo ASC
";
$result = $conn->query($sql);

$projetos = [];
while($row = $result->fetch_assoc()){
    // Buscar alunos vinculados a este projeto
    $alunos_res = $conn->query("SELECT nome FROM estudantes WHERE id IN (SELECT estudante_id FROM projeto_alunos WHERE projeto_id={$row['id']})");
    $alunos = [];
    while($a = $alunos_res->fetch_assoc()){
        $alunos[] = $a['nome'];
    }
    $row['aluno_nome'] = implode(", ", $alunos); // string com todos os alunos
    $projetos[] = $row;
}

// Buscar cursos e anos para filtros
$cursosList = $conn->query("SELECT id, nome FROM cursos ORDER BY nome ASC");
$anosList = $conn->query("SELECT DISTINCT ano_letivo FROM projetos ORDER BY ano_letivo DESC");
$orientadoresList = $conn->query("SELECT id, nome FROM docentes ORDER BY nome ASC");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Biblioteca Avançada - SIGPA</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Roboto',sans-serif;}
body{background:#e0f2ff;padding:20px;color:#333;}
.container{max-width:1400px;margin:auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 15px 40px rgba(0,0,0,0.2);}
header{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;}
header h1{color:#0d47a1;font-size:28px;flex:1;}
.search-box{position:relative;flex:1;max-width:400px;margin-top:10px;}
.search-box input{width:100%;padding:12px 40px 12px 15px;border-radius:8px;border:1px solid #ccc;font-size:15px;outline:none;transition:0.3s;}
.search-box input:focus{border-color:#1565c0;box-shadow:0 0 8px rgba(21,101,192,0.3);}
.search-box::after{content:"🔍";position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:18px;color:#555;pointer-events:none;}
.filters{display:flex;gap:15px;margin-bottom:20px;flex-wrap:wrap;}
.filters select{padding:10px 12px;border-radius:8px;border:1px solid #ccc;font-size:14px;outline:none;transition:0.3s;}
.filters select:focus{border-color:#1565c0;box-shadow:0 0 6px rgba(21,101,192,0.2);}
.cards-container{display:flex;flex-wrap:wrap;gap:20px;}
.card{background:#fff;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.12);flex:1 1 calc(33% - 20px);padding:20px;transition:0.4s;position:relative;cursor:pointer;}
.card:hover{box-shadow:0 12px 35px rgba(0,0,0,0.2);transform:translateY(-3px);}
.card h4{color:#0d47a1;margin-bottom:8px;transition:0.3s;}
.meta{font-size:14px;color:#555;margin-bottom:10px;}
.resumo{font-size:15px;color:#333;max-height:60px;overflow:hidden;text-overflow:ellipsis;cursor:pointer;transition:0.3s;}
.resumo:hover{color:#0d47a1;}
.download-btn{display:inline-block;padding:8px 14px;background:#0288d1;color:#fff;text-decoration:none;border-radius:6px;font-size:14px;margin-top:5px;transition:0.3s;}
.download-btn:hover{background:#01579b;}
.badge{position:absolute;top:15px;right:15px;background:#f59e0b;color:#fff;padding:5px 8px;font-size:12px;border-radius:6px;font-weight:bold;}
.voltar{display:inline-block;padding:8px 15px;margin-top:20px;background:#1976d2;color:white;border-radius:6px;text-decoration:none;font-weight:bold;transition:0.3s;}
.voltar:hover{background:#0d47a1;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);justify-content:center;align-items:center;z-index:1000;animation:fadeIn 0.3s;}
.modal-content{background:#fff;padding:30px;border-radius:12px;max-width:600px;max-height:80vh;overflow-y:auto;position:relative;}
.modal-close{position:absolute;top:15px;right:15px;font-size:18px;cursor:pointer;color:#555;}
.highlight{background:#fff176;}
@media(max-width:1000px){.card{flex:1 1 calc(50% - 20px);}}
@media(max-width:600px){.card{flex:1 1 100%;}}
@keyframes fadeIn{from{opacity:0;}to{opacity:1;}}
</style>
</head>
<body>
<div class="container">
<header>
<h1>📚 Biblioteca Avançada</h1>
<div class="search-box">
<input type="text" id="search" placeholder="Digite título, curso, orientador ou aluno...">
</div>
</header>

<div class="filters">
<select id="filterCurso"><option value="">Todos os Cursos</option>
<?php while($c=$cursosList->fetch_assoc()): ?>
<option value="<?php echo $c['nome']; ?>"><?php echo htmlspecialchars($c['nome']); ?></option>
<?php endwhile; ?>
</select>
<select id="filterAno"><option value="">Todos os Anos</option>
<?php while($a=$anosList->fetch_assoc()): ?>
<option value="<?php echo $a['ano_letivo']; ?>"><?php echo $a['ano_letivo']; ?></option>
<?php endwhile; ?>
</select>
<select id="filterOrientador"><option value="">Todos os Orientadores</option>
<?php while($o=$orientadoresList->fetch_assoc()): ?>
<option value="<?php echo $o['nome']; ?>"><?php echo htmlspecialchars($o['nome']); ?></option>
<?php endwhile; ?>
</select>
</div>

<div class="cards-container" id="cards"></div>
<a href="index.php" class="voltar">← Tela de Início</a>
</div>

<!-- Modal -->
<div class="modal" id="modal">
<div class="modal-content">
<span class="modal-close" id="modalClose">&times;</span>
<h2 id="modalTitle"></h2>
<p id="modalResumo"></p>
<p id="modalAlunos"></p>
<a id="modalPDF" href="#" target="_blank" class="download-btn">Visualizar PDF</a>
</div>
</div>

<script>
// Normaliza strings
function normalizeString(str){return str.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g,"");}

const projetos = <?php echo json_encode($projetos); ?>;
const cardsContainer = document.getElementById('cards');
const searchInput = document.getElementById('search');
const filterCurso = document.getElementById('filterCurso');
const filterAno = document.getElementById('filterAno');
const filterOrientador = document.getElementById('filterOrientador');

// Modal
const modal = document.getElementById('modal');
const modalClose = document.getElementById('modalClose');
const modalTitle = document.getElementById('modalTitle');
const modalResumo = document.getElementById('modalResumo');
const modalAlunos = document.getElementById('modalAlunos');
const modalPDF = document.getElementById('modalPDF');
modalClose.onclick=()=>modal.style.display='none';
window.onclick=e=>{if(e.target===modal)modal.style.display='none';}

// Render cards
function renderCards(filtered, query=''){
    cardsContainer.innerHTML='';
    if(filtered.length===0){
        cardsContainer.innerHTML='<p style="text-align:center;width:100%;font-size:16px;color:#888;">🔎 Nenhum projeto encontrado.</p>';
        return;
    }
    filtered.forEach(p=>{
        const isRecent=p.ano_letivo>=new Date().getFullYear()-1;
        let title=p.titulo;
        if(query){
            const regex=new RegExp('('+query.split(/\s+/).join('|')+')','gi');
            title=title.replace(regex,'<span class="highlight">$1</span>');
        }
        const card=document.createElement('div');
        card.classList.add('card');
        card.innerHTML=`
            <h4>${title}${isRecent?'<span class="badge">Recente</span>':''}</h4>
            <div class="meta">Curso: ${p.curso_nome} | Orientador: ${p.orientador_nome} | Alunos: ${p.aluno_nome || 'Sem alunos'}</div>
            <div class="resumo">${p.resumo}</div>
            <a class="download-btn" href="uploads/${p.pdf_projeto}" target="_blank">Visualizar PDF</a>
        `;
        card.querySelector('.resumo').addEventListener('click',()=>{
            modal.style.display='flex';
            modalTitle.textContent=p.titulo;
            modalResumo.textContent=p.resumo;
            modalAlunos.textContent = "Alunos: " + (p.aluno_nome || 'Sem alunos');
            modalPDF.href='uploads/'+p.pdf_projeto;
        });
        cardsContainer.appendChild(card);
    });
}

// Filtro inteligente incluindo alunos
function filterProjects(){
    const query=normalizeString(searchInput.value);
    const curso=filterCurso.value;
    const ano=filterAno.value;
    const orientador=filterOrientador.value;
    const queryWords=query.split(/\s+/).filter(w=>w);

    const filtered=projetos.filter(p=>{
        const searchable=[p.titulo,p.curso_nome,p.orientador_nome,p.aluno_nome||''].map(normalizeString).join(" ");
        const matchesQuery=queryWords.every(w=>searchable.includes(w));
        const matchesCurso=curso?p.curso_nome===curso:true;
        const matchesAno=ano?p.ano_letivo==ano:true;
        const matchesOrientador=orientador?p.orientador_nome===orientador:true;
        return matchesQuery && matchesCurso && matchesAno && matchesOrientador;
    });
    renderCards(filtered, query);
}

// Inicializa
renderCards(projetos);
searchInput.addEventListener('input',filterProjects);
filterCurso.addEventListener('change',filterProjects);
filterAno.addEventListener('change',filterProjects);
filterOrientador.addEventListener('change',filterProjects);
</script>
</body>
</html>