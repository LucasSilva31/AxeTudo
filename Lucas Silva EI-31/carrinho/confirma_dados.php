<?php

session_start();

include "../app/cons.php";
require_once "../app/DLL.php";

if (!isset($_SESSION['id_usuario'])){
    header("location: ../login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

$consulta = "SELECT usuarios.nome, usuarios.cpf, usuarios.endereco, usuarios.bairro, usuarios.cep, usuarios.cidade,         usuarios.estado, logins.email
            FROM usuarios
            INNER JOIN logins
            ON usuarios.id_usuario = logins.id_usuario
            WHERE usuarios.id_usuario = 'id_usuario'";

$resultado = banco($server, $user, $password, $db, $consulta);
$cliente = $resultado->fetch_assoc();

if (!$cliente){
    header("location:../login.php");
    exit;
}

$consulta = "SELECT id_carrinho FROM carrinhos
             WHERE id_usuario = '$id_usuario'";

$resultado = banco($server, $user, $password, $db, $consulta);
$carrinho = $resultado->fetch_assoc();

if (!$carrinho){
    header("location:../ver_carrinho.php");
    exit;
}
$id_carrinho = $carrinho['id_carrinho'];

$consulta = "SELECT produtos.nome, produtos.preco,
                    itens_carrinho.quantidade
             FROM itens_carrinho
             INNER JOIN produtos
             ON itens_carrinho.id_produto = produtos.id_produto
             WHERE itens_carrinho.id_carrinho = '$id_carrinho'";

$resultado = banco($server, $user, $password, $db, $consulta);

$produtos = [];
$total = 0;

while ($produto = $resultado->fetch_assoc()) {
    $produtos[] = $produto;
    $total += $produto['preco'] * $produto['quantidade'];
}

if (count($produtos) == 0) {
    header("location:../ver_carrinho.php");
    exit;
}
?>

?>