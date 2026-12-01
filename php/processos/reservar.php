<?php
include("../includes/inserir.php");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $dados = $_GET;

    session_start();
    if(!isset($_SESSION['login']) || !$_SESSION['login']){
        header("Location: ../../processos/login.php");
        exit;
    } 

    if (isset($_SESSION['aluno']) && $_SESSION['aluno']) {
        $dados['idUsuario'] = $_SESSION['idUsuario'];
    } elseif (isset($_SESSION['funcionario']) && $_SESSION['funcionario']) {
        $dados['idCadastroFuncionarios'] = $_SESSION['idFuncionario'];
    } elseif (isset($_SESSION['bibliotecaria']) && $_SESSION['bibliotecaria']) {
        $dados['idCadastroBibliotecarias'] = $_SESSION['idBibliotecaria'];
    } else {
        $_SESSION['login'] = false;
        header("Location: ../../processos/login.php");
        exit;
    }

    $tabela = "Historico_Usuario_Livros";

    $dados['tipo_interacao'] = 'Reservado';
    $dados['createdAt'] = date('Y-m-d H:i:s');


    $colunas = array_keys($dados);
    $valores = array_values($dados);

    $resultado = funcao_insert($colunas, $valores, $tabela);
    if ($resultado !== false) {
        header("Location: ../../retornos/reserva_sucesso.php");
        exit();
    } else {
        header("Location: ../../retornos/reserva_falhou.php");
        exit();
    }
   
} else {
    http_response_code(405);
    exit("Método inválido.");
}
