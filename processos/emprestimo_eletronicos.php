<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login'] || !isset($_SESSION['bibliotecaria']) || !$_SESSION['bibliotecaria']) {
    header("Location: login.php");
    exit();
}
date_default_timezone_set('America/Sao_Paulo');
  include '../php/includes/conexao.php';
  try {
    $conn = conectar();
    $sql = "SELECT idCadastroFuncionarios, nome FROM CadastroFuncionarios WHERE idtipoUsuarios = 1 ORDER BY nome ASC";
    $result = $conn->query($sql);
    $professores = [];
    while ($linha = $result->fetch_assoc()) {
      $professores[] = $linha;
    }
    $sql = "SELECT idMaterial, nome AS nomeMaterial FROM Material ORDER BY nome ASC";
    $result = $conn->query($sql);
    $materiais = [];
    while ($linha = $result->fetch_assoc()) {
      $materiais[] = $linha;
    }
    $sql = "SELECT turma FROM Turmas";
    $result = $conn->query($sql);
    $turmas = [];
    while ($linha = $result->fetch_assoc()) {
      $turmas[] = $linha;
    }
    $sql = "SELECT idUsuario, nome FROM CadastroAlunos ORDER BY nome ASC";
    $result = $conn->query($sql);
    $alunos = [];
    while ($linha = $result->fetch_assoc()) {
      $alunos[] = $linha;
    }

    $sql = "SELECT EM.idEmprestimoMaterial, EM.turma, EM.horario_emprestimo, EM.createdAt, EM.idUsuario, EM.idCadastroFuncionarios, C.nome AS nomeAluno, F.nome AS nomeProfessor, MHS.idMaterial, M.nome AS nomeMaterial, I.item AS itens
            FROM emprestimoMaterial EM
            LEFT JOIN CadastroAlunos C ON EM.idUsuario = C.idUsuario
            LEFT JOIN CadastroFuncionarios F ON EM.idCadastroFuncionarios = F.idCadastroFuncionarios
            LEFT JOIN Material_has_EmprestimoMaterial MHS ON EM.idEmprestimoMaterial = MHS.idEmprestimoMaterial
            LEFT JOIN Material M ON MHS.idMaterial = M.idMaterial
            LEFT JOIN itensAcompanham I ON MHS.idMaterial = I.idMaterial
            WHERE EM.horario_devolucao IS NULL
            ORDER BY EM.createdAt ASC";
    $result = $conn->query($sql);
    $emprestimos = [];
    while ($linha = $result->fetch_assoc()) {
      $emprestimos[] = $linha;
    }

    if(!empty($emprestimos)){
      foreach ($emprestimos as &$emprestimo) {
        $emprestimo['createdAt'] = new DateTime($emprestimo['createdAt']);
        $emprestimo['createdAt'] = $emprestimo['createdAt']->format('d/m');
        $emprestimo['horario_emprestimo'] = new DateTime($emprestimo['horario_emprestimo']);
        $emprestimo['horario_emprestimo'] = $emprestimo['horario_emprestimo']->format('H:i');
      }
    }
?>

<?php
include '../php/includes/head_main.php';
?>


<link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
<link rel="stylesheet" href="../css/style_new.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">


<title>Empréstimo de Itens Eletrônicos e Kits</title>

</head>
<body class="body-processo pagina-eletronicos">

<?php
include '../php/includes/header_biblio.php';
?>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-item">BEM VINDO (A) <?php echo isset($_SESSION['nome']) ? $_SESSION['nome'] : ''; ?>!</div>
        <a href="emlivro.php" class="sidebar-item">EMPRÉSTIMO DE LIVRO</a>
        <a href="emprestimo_eletronicos.php" class="sidebar-item active">EMPRÉSTIMO DE ITENS ELETRÔNICOS E KITS</a>
        <a href="devolucao.php" class="sidebar-item">DEVOLUÇÃO DE LIVRO</a>
        <a href="verificar_pendencias.php" class="sidebar-item">PENDÊNCIAS DE ALUNO</a>
    </aside>

    <main class="admin-content">
        <h2 class="page-title" style="margin-bottom: 25px;">Empréstimo e devolução de itens eletrônicos e kits</h2>

        <form action="../php/processos/emprestar_material.php" method="POST" class="form-container-processo">
            <input type="hidden" id="tabela" name="tabela" value="emprestimoMaterial">

            <div class="row mb-1">
                <label class="col-sm-3 col-form-label" for="input_material">Material</label>
                <div class="col-sm-9">
                    <div id="tags-material" class="tags-container-inline"></div>
                    <input type="text" id="input_material" class="form-control" list="materiais-list" autocomplete="off" aria-required="true">
                    <datalist id="materiais-list">
                        <option value="">Selecione um material</option>
                        <?php foreach ($materiais as $material): ?>
                            <option data-id="<?= $material['idMaterial'] ?>" value="<?= htmlspecialchars($material['nomeMaterial'], ENT_QUOTES, 'UTF-8') ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>
                <input type="hidden" id="idCadastroFuncionarios" name="idCadastroFuncionarios">
            <div class="row mb-1">
                <label class="col-sm-3 col-form-label">Professor</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" id="professor" list="professores-list" autocomplete="off" required>

                    <datalist id="professores-list">
                        <option value="">Selecione um professor</option>
                            <?php foreach ($professores as $professor): ?>
                        <option data-id="<?= $professor['idCadastroFuncionarios'] ?>" value="<?= htmlspecialchars($professor['nome'], ENT_QUOTES, 'UTF-8') ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>

            <div class="row mb-1">
                <label class="col-sm-3 col-form-label">Aluno</label>
                <div class="col-sm-9">
                    <input type="text" id="aluno" class="form-control" list="alunos-list" autocomplete="off">
                    <datalist id="alunos-list">
                        <?php foreach ($alunos as $aluno): ?>
                        <option data-id="<?= $aluno['idUsuario'] ?>" value="<?= htmlspecialchars($aluno['nome']) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>

        <input type="hidden" id="idUsuario" name="idUsuario">

            <div class="row mb-1">
                <label class="col-sm-3 col-form-label">Turma</label>
                <div class="col-sm-6">
                    <select class="form-select" id="turma" name="turma">
                        <option value=""></option>
                        <?php foreach ($turmas as $turma): ?>
                            <option value="<?= $turma['turma'] ?>"><?= htmlspecialchars($turma['turma']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

        <div class="row mb-3">
            <label class="col-sm-3 col-form-label">Horário de Entrega</label>
            <div class="col-sm-3">
                <input type="time" id="horario_emprestimo" name="horario_emprestimo" class="form-control" readonly value="<?= htmlspecialchars(date('H:i')) ?>">
            </div>
        </div>

        <div class="action-buttons">
            <button type="button" class="btn-cancel">Cancelar</button>
            <button type="submit" class="btn-submit">Salvar</button>
        </div>
    </form>

    <div class="table-box tabela-eletronicos">
        <div class="table-header">
          <span>Data</span>
          <span>Professor(a)</span>
          <span>Aluno</span>
          <span>Turma</span>
          <span>Horário de Entrega</span>
          <span>Material</span>
          <span>Devolução</span>
        </div>
        <div class="table-body">
          <?php if (!empty($emprestimos)): ?>
            <?php foreach ($emprestimos as $emprestimo): ?>
              <div class="table-row">
                <span><?= $emprestimo['createdAt'] ?></span>
                <span><?= $emprestimo['nomeProfessor'] ?></span>
                <span><?= $emprestimo['nomeAluno'] ?? '-'?></span>
                <span><?= $emprestimo['turma'] ?? '-' ?></span>
                <span><?= $emprestimo['horario_emprestimo'] ?></span>
                <span><?= $emprestimo['nomeMaterial'] /*. '(' . $emprestimo['itens'] . ')'*/ ?></span>
                <span>
                  <form action="../php/processos/devolver_material.php" method="POST" class="devolucao-form">
                    <input type="hidden" name="idEmprestimoMaterial" value="<?= $emprestimo['idEmprestimoMaterial'] ?>">
                    <button type="submit" class="btn-blue">Confirmar</button>
                  </form>
                </span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
  </main>
</div>
<?php
$conn->close();
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>

<?php

include '../php/includes/footer_main.php';
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<script>
  document.querySelector('.btn-cancel').addEventListener('click', function() {
    window.location.href = '../index_01.php';
  });

  function sincronizarDatalist(inputId, hiddenId, datalistId) {
    const input = document.getElementById(inputId);
    const hidden = document.getElementById(hiddenId);
    const datalist = document.getElementById(datalistId);

    input.addEventListener('input', function() {
      const option = Array.from(datalist.options)
        .find(item => item.dataset.id && item.value === this.value.trim());
      hidden.value = option ? option.dataset.id : '';
    });
  }

  function sincronizarMultiplasSelecoes(inputId, datalistId, containerId, fieldName) {
    const input = document.getElementById(inputId);
    const datalist = document.getElementById(datalistId);
    const container = document.getElementById(containerId);

    function atualizarValidacao() {
      const textoDigitado = input.value.trim();
      const opcaoValida = Array.from(datalist.options)
        .some(opcao => opcao.dataset.id && opcao.value === textoDigitado);
      const possuiSelecao = container.querySelector('input[type="hidden"]') !== null;

      if (textoDigitado && !opcaoValida) {
        input.setCustomValidity('Selecione um material disponível na lista.');
      } else if (!possuiSelecao) {
        input.setCustomValidity('Selecione pelo menos um material.');
      } else {
        input.setCustomValidity('');
      }
    }

    input.addEventListener('input', function() {
      const option = Array.from(datalist.options)
        .find(item => item.dataset.id && item.value === this.value.trim());

      if (option) {
        const id = option.dataset.id;
        const nome = option.value;
        const jaSelecionado = Array.from(container.querySelectorAll('input[type="hidden"]'))
          .some(campo => campo.value === id);

        this.value = '';

        if (!jaSelecionado) {
          const tag = document.createElement('span');
          tag.className = 'tag-item';
          tag.appendChild(document.createTextNode(nome));

          const remover = document.createElement('button');
          remover.type = 'button';
          remover.className = 'btn-remove-tag';
          remover.setAttribute('aria-label', `Remover ${nome}`);
          remover.textContent = '\u00d7';
          remover.addEventListener('click', function() {
            tag.remove();
            atualizarValidacao();
          });

          const campoOculto = document.createElement('input');
          campoOculto.type = 'hidden';
          campoOculto.name = `${fieldName}[]`;
          campoOculto.value = id;

          tag.append(remover, campoOculto);
          container.appendChild(tag);
        }
      }

      atualizarValidacao();
    });

    atualizarValidacao();
  }

  sincronizarDatalist('professor', 'idCadastroFuncionarios', 'professores-list');
  sincronizarDatalist('aluno', 'idUsuario', 'alunos-list');
  sincronizarMultiplasSelecoes('input_material', 'materiais-list', 'tags-material', 'idMaterial');

  document.getElementById('professor').addEventListener('change', function(event) {
    const inputProfessor = document.getElementById('professor');
    const textoDigitado = inputProfessor.value.trim();

    if (textoDigitado !== '' && !document.getElementById('idCadastroFuncionarios').value) {
      inputProfessor.setCustomValidity('Selecione um professor válido a partir da lista de sugestões.');
    } else {
      inputProfessor.setCustomValidity('');
    }
  });

  document.getElementById('professor').addEventListener('input', function() {
    this.setCustomValidity('');
  });

  document.getElementById('aluno').addEventListener('change', function() {
    const aluno = document.getElementById('idUsuario').value;
    const textoDigitado = this.value.trim();

    if (textoDigitado !== '' && !aluno) {
      this.setCustomValidity('Selecione um aluno válido a partir da lista de sugestões.');
      document.getElementById('turma').required = false;
    } else {
      this.setCustomValidity('');
      document.getElementById('turma').required = aluno !== '';
    }
  });
</script>

</body>
</html>