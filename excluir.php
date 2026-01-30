<?php
include_once("conexao.php");

$id = $_GET['id']; //pegar id pela URL

$sql = "delete from alunos where id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: lista.php");
} else {
    echo "Erro ao excluir aluno";
}
?>