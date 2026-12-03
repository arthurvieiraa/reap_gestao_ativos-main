<?php
session_start();

// caminho completo porque as páginas da pasta model também usam este arquivo
// se não fez login volta pro login
if (!isset($_SESSION["conectado"]) || $_SESSION["conectado"] !== true) {
    header("Location: /sistema/index.php");
    exit;
}

// 5 minutos (300 segundos) sem mexer no sistema a sessão expira
if (time() - $_SESSION["ultimo_acesso"] > 300) {
    session_unset();
    session_destroy();
    header("Location: /sistema/index.php?expirada=1");
    exit;
}

$_SESSION["ultimo_acesso"] = time(); // renova o tempo a cada acesso

// Maria Souza e Joao Lima não podem editar nem excluir registros
$email = strtolower(trim($_SESSION["email"] ?? ""));
$nome = strtolower(trim($_SESSION["nome"] ?? ""));
$usuarios_sem_permissao = ["maria@pontocerto.com", "joao@pontocerto.com"];
$nomes_sem_permissao = ["maria souza", "joao lima"];

$_SESSION["pode_editar_excluir"] = !in_array($email, $usuarios_sem_permissao, true)
    && !in_array($nome, $nomes_sem_permissao, true);
?>
