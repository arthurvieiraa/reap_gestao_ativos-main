<?php
require "../sessao.php";
require "../config/conexao.php";

if (!$_SESSION["pode_editar_excluir"]) {
    header("Location: ../ativos.php");
    exit;
}

$id = $_GET["id"];

$stmt = $conn->prepare("DELETE FROM ativo WHERE id_ativo = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../ativos.php");
exit;
?>
