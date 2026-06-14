<?php

session_start();

require_once "classes/Carteira.php";

if (!isset($_SESSION["carteira"])) {
    $_SESSION["carteira"] = serialize(new Carteira());
}

$carteira = unserialize($_SESSION["carteira"]);

$tipo = $_POST["tipo"];
$valor = (float) $_POST["valor"];
$descricao = $_POST["descricao"];
$data = $_POST["data"];

try {

    if ($tipo == "entrada") {

        $transacao = new Receita(
            $valor,
            $descricao,
            $data
        );

    } else {

        $transacao = new Despesa(
            $valor,
            $descricao,
            $data
        );
    }

    $carteira->adicionarTransacao($transacao);

    $_SESSION["mensagem"] = "Transação cadastrada.";

} catch (Exception $e) {

    $_SESSION["mensagem"] = $e->getMessage();
}

$_SESSION["carteira"] = serialize($carteira);

header("Location: index.php");
exit;