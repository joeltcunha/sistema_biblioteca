<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login'] || !isset($_SESSION['bibliotecaria']) || !$_SESSION['bibliotecaria']) {
    header("Location: ../../processos/login.php");
    exit();
}

include '../includes/conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dados = $_POST;


    $tabela = "emprestimoMaterial";


    $dados['updatedAt'] = date('Y-m-d H:i:s');
    $dados['horario_devolucao'] = date('H:i:s');
    $dados['idCadastroBibliotecarias'] = $_SESSION['idBibliotecaria'];


    try{
        $conn = conectar();
        $sql = "UPDATE $tabela SET  updatedAt = ?, horario_devolucao = ?, idCadastroBibliotecarias = ? WHERE idEmprestimoMaterial = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssii",
            $dados['updatedAt'],
            $dados['horario_devolucao'],
            $dados['idCadastroBibliotecarias'],
            $dados['idEmprestimoMaterial']
        );
        $stmt->execute();
        $stmt->close();
        $conn->close();
        header('Location: ../../processos/emprestimo_eletronicos.php');
        exit;
    }catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }

    

} else {
    http_response_code(405);
    exit("Método inválido.");
}
