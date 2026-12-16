<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Devolução de Livro</title>
  <link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="body-processo">
<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login'] || !isset($_SESSION['bibliotecaria']) || !$_SESSION['bibliotecaria']) {
    header("Location: login.php");
    exit();
}
include '../php/includes/conexao.php';
try {
    $conn = conectar();
    $sql = "SELECT idUsuario, nome FROM CadastroAlunos ORDER BY nome ASC";
    $result = $conn->query($sql);
    $alunos = [];
    while ($linha = $result->fetch_assoc()) {
        $alunos [] = $linha;
    }
    $conn->close();
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
<header>
  <div class="header-left">
    <img src="../imgs/Ellipse%203.png" alt="Logo EEMLMB" class="logo">
    <h1>EEMLMB</h1>
  </div>
  <nav>
    <a href="../index_01.php">INÍCIO</a>
    <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE</a>
    <a href="../cadastros/cadastro_livro.php">CADASTROS</a>
    <a href="emprestimo_livro.php">EMPRÉSTIMOS</a>
  </nav>
  <div class="header-right">
    <div class="user-icon">
      <a href="../php/processos/logout.php" title="Sair" aria-label="Sair" onclick="return confirm('Deseja realmente sair?')">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
          <polyline points="16 17 21 12 16 7"></polyline>
          <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
      </a>
    </div>
    <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank"><img src="../imgs/instagram%20(1).png" alt="Instagram" class="header-insta"></a>
  </div>
</header>

<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="sidebar-item">BEM VINDO (A) <?php echo isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?>!</div>
    <a href="emprestimo_livro.php" class="sidebar-item">EMPRÉSTIMO DE LIVRO</a>
    <a href="emprestimo_eletronicos.php" class="sidebar-item">EMPRÉSTIMO DE ITENS ELETRÔNICOS E KITS</a>
    <a href="devolucao.php" class="sidebar-item active">DEVOLUÇÃO DE LIVRO</a>
    <a href="verificar_pendencias.php" class="sidebar-item">PENDÊNCIAS DE ALUNO</a>
  </aside>

  <main class="admin-content">
    <h2 class="page-title" style="margin-bottom: 25px;">Devolução de Livro</h2>
    
    <form action="../php/processos/devolver.php" method="POST" class="form-container-processo">
       <input type="hidden" id="tabela" name="tabela" value="emprestimoLivro">
      <div class="form-inline-row">
        <label class="cad-label">Nº Registro</label>
        <input type="text" class="cad-input" id="numero" style="width: 100px;" required>
        
        <label class="cad-label" style="margin-left: 10px;">Livro</label>

        <input type="text" id="titulo" class="cad-input" style="flex: 1; readonly" readonly>
      </div>

      <div class="form-inline-row">
          <label class="cad-label">Aluno</label>
          <input type="text" id="aluno" class="cad-input" style="flex: 1;" list="alunos-list" autocomplete="off">
          <datalist id="alunos-list">
              <?php foreach ($alunos as $aluno): ?>
                    <option data-id="<?= $aluno['idUsuario'] ?>" value="<?= htmlspecialchars($aluno['nome']) ?>"></option>
              <?php endforeach; ?>
          </datalist>
          <input type="hidden" id="idUsuario" name="idUsuario">
      </div>

      <div class="form-inline-row">
        <label class="cad-label">Data Devolução Real</label>
        <input type="date" id="data_devolucao_real" name="data_devolucao_real" class="cad-input date-input" readonly value="<?= date('Y-m-d') ?>">
        
        <label class="cad-label" style="margin-left: 10px;">Situação</label>
        <input type="text" class="cad-input" id="status_emprestimo" name="status_emprestimo" style="flex: 1;" readonly
        value="
        <?php if (($_GET['devolucao'] ?? '') === 'sucesso'): ?>
        <?= htmlspecialchars('Devolvido') ?>
        <?php elseif (($_GET['devolucao'] ?? '') === 'renovado'): ?>
        <?= htmlspecialchars('Renovado') ?>
        <?php elseif (($_GET['devolucao'] ?? '') === 'falhou'): ?>
        <?= htmlspecialchars('Não foi possível registrar a devolução') ?>
        <?php endif; ?>">
      </div>

      <div class="action-buttons">
        <button type="button" id="btn-cancel" class="btn-cancel">Cancelar</button>
        <button type="submit" id="btn-renovar" class="btn-blue" formaction="../php/processos/renovar.php">Renovar</button>
        <button type="submit" class="btn-submit">Confirmar Devolução</button>
      </div>

      <input type="hidden" id="idEmprestimoLivro" name="idEmprestimoLivro">
    </form>
  </main>
</div>

<footer>
  <div class="footer-content-wrapper">
    <h4>Escola Estadual Maria Luiza Miranda Bastos</h4>
    <div class="footer-links">
      <a href="../index_01.php">INÍCIO</a>
      <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE A ESCOLA</a>
    </div>
    <div class="footer-info">
      Rua São José do Jacuri, 60 - Planalto - Belo Horizonte - MG | CEP 31720-370 | (31) 3443 7477<br>
      ©2026 E.E. MLMB. Todos os direitos reservados.
    </div>
  </div>
  <div class="footer-social">
    <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank" rel="noopener noreferrer"><img src="../imgs/instagram%20(1).png" alt="Instagram"></a>
    <a href="https://www.facebook.com/pages/Escola-Estadual-Maria-Luiza-Miranda-Bastos/196619360362700" target="_blank" rel="noopener noreferrer"><img src="../imgs/facebook.png" alt="Facebook"></a>
    <a href="https://api.whatsapp.com/send?phone=553134437477" target="_blank" rel="noopener noreferrer"><img src="../imgs/whastapp.png" alt="WhatsApp"></a>
  </div>
</footer>
<script>
  document.querySelector('.btn-cancel').addEventListener('click', function() {
      window.location.href = '../index_01.php';
  });

  document.getElementById('aluno').addEventListener('input', function(event) {
      const inputAluno = event.target;
      const selectedOption = Array.from(document.getElementById('alunos-list').options).find(option => option.value === inputAluno.value);
      const idUsuarioInput = document.getElementById('idUsuario');

      if (selectedOption) {
          idUsuarioInput.value = selectedOption.dataset.id;
      } else {
          idUsuarioInput.value = '';
      }
  });

  document.getElementById('numero').addEventListener('change', function() {
      const numero = this.value.trim();
      const inputTitulo = document.getElementById('titulo');

      if (!numero) {
          inputTitulo.value = '';
          return;
      }

      fetch(`../php/buscas/buscar_livro.php?id=${encodeURIComponent(numero)}`)
          .then(response => response.json())
          .then(data => {
              if (data.sucesso) {
                  inputTitulo.value = data.titulo;
              } else {
                  inputTitulo.value = '';
                  alert(data.mensagem);
              }
          })
          .catch(error => {
              console.error('Erro na requisição:', error);
              inputTitulo.value = '';
          });
  });

  document.querySelector('.form-container-processo').addEventListener('submit', function(event) {
      const idUsuario = document.getElementById('idUsuario').value;
      if (!idUsuario) {
          event.preventDefault();
          alert('Selecione um aluno válido a partir da lista de sugestões.');
      }
  });

  function buscarEmprestimo() {
      const numero = document.getElementById('numero').value.trim();
      const idUsuario = document.getElementById('idUsuario').value;
      const inputEmprestimo = document.getElementById('idEmprestimoLivro');

      if (numero && idUsuario) {
          fetch(`../php/buscas/buscar_emprestimo.php?numero=${encodeURIComponent(numero)}&idUsuario=${encodeURIComponent(idUsuario)}`)
              .then(response => response.json())
              .then(data => {
                  if (data.sucesso) {
                      inputEmprestimo.value = data.idEmprestimoLivro;
                  } else {
                      inputEmprestimo.value = '';
                      alert(data.mensagem);
                  }
              })
              .catch(error => console.error('Erro na requisição:', error));
      }
  }

  document.getElementById('numero').addEventListener('change', buscarEmprestimo);
  document.getElementById('aluno').addEventListener('input', function(event) {
      const inputAluno = event.target;
      const selectedOption = Array.from(document.getElementById('alunos-list').options).find(option => option.value === inputAluno.value);
      const idUsuarioInput = document.getElementById('idUsuario');

      if (selectedOption) {
          idUsuarioInput.value = selectedOption.dataset.id;
          buscarEmprestimo();
      } else {
          idUsuarioInput.value = '';
      }
  });

  document.querySelector('.form-container-processo').addEventListener('submit', function(event) {
      const idEmprestimo = document.getElementById('idEmprestimoLivro').value;
      if (!idEmprestimo) {
          event.preventDefault();
          alert('Selecione um aluno e número de livro válidos com empréstimo ativo antes de confirmar.');
      }
  });


</script>

</body>
</html>