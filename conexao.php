<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "escola";

//criar conexão
$conn = mysqli_connect($servidor, $usuario, $senha, $banco);

// testar conexão

if (!$conn) {
    die("A conexão falhou: " . mysqli_connect_error());
}
?>