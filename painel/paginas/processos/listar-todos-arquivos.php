<?php 
$tabela = 'arquivos';
require_once("../../../conexao.php");

$id = $_POST['id'];
$nome = $_POST['nome'];

// Inclui os scripts de listagem
ob_start();
include 'processos/listar-arquivos.php';
$processos = ob_get_clean();

ob_start();
include 'clientes/listar-arquivos.php';
$clientes = ob_get_clean();

echo $processos . $clientes;
?>