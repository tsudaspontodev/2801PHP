<?php
include_once("conexao.php");

//pegar dados do formulário

$nome = $_POST['nome'];
$email = $_POST['email'];

//comando isnerir banco
$sql = "insert into alunos (nome, email) values('$nome', '$email')";

if(mysqli_query($conn, $sql)) {
    header("location: lista.php");
    echo "<h1>Aluno Cadastrado com sucesso!</h1>";
    echo "<a href = 'index.html'> Voltar</a>";
}

?>

