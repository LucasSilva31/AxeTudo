
<?php

session_start();

include "../app/cons.php";
require_once "../app/DLL.php";

if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../login.php");
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

// Buscar dados do cliente
$consulta = "SELECT usuarios.nome, usuarios.cpf,
                    usuarios.endereco, usuarios.bairro,
                    usuarios.cep, usuarios.cidade,
                    usuarios.estado, logins.email
             FROM usuarios, logins
             WHERE usuarios.id_usuario = logins.id_usuario
             AND usuarios.id_usuario = '$id_usuario'";

$resultado = banco($server, $user, $password, $db, $consulta);
$cliente = $resultado->fetch_assoc();

// Buscar carrinho
$consulta = "SELECT id_carrinho FROM carrinhos
             WHERE id_usuario = '$id_usuario'";

$resultado = banco($server, $user, $password, $db, $consulta);
$carrinho = $resultado->fetch_assoc();

if (!$carrinho) {
    die("Carrinho não encontrado.");
}

$id_carrinho = $carrinho['id_carrinho'];

// Buscar produtos
$consulta = "SELECT produtos.nome, produtos.preco,
                    itens_carrinho.quantidade
             FROM produtos, itens_carrinho
             WHERE produtos.id_produto = itens_carrinho.id_produto
             AND itens_carrinho.id_carrinho = '$id_carrinho'";

$resultado = banco($server, $user, $password, $db, $consulta);

$produtos = [];
$total = 0;

while ($produto = $resultado->fetch_assoc()) {
    $produtos[] = $produto;
    $total += $produto['preco'] * $produto['quantidade'];
}

if (count($produtos) == 0) {
    die("Carrinho vazio.");
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Confirme seus dados</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="confirmacao-body">

    <div class="confirmacao-box">

        <h1>CONFIRMAR COMPRA</h1>

        <h2>Seus dados</h2>

        <div class="info-compra">

            <p><strong>Nome:</strong> <?= $cliente['nome'] ?></p>
            <p><strong>CPF:</strong> <?= $cliente['cpf'] ?></p>
            <p><strong>E-mail:</strong> <?= $cliente['email'] ?></p>
            <p><strong>Endereço:</strong> <?= $cliente['endereco'] ?></p>
            <p><strong>Bairro:</strong> <?= $cliente['bairro'] ?></p>
            <p><strong>CEP:</strong> <?= $cliente['cep'] ?></p>
            <p><strong>Cidade:</strong> <?= $cliente['cidade'] ?></p>
            <p><strong>Estado:</strong> <?= $cliente['estado'] ?></p>

        </div>

        <h2>Resumo do pedido</h2>

        <div class="info-compra">

            <?php foreach ($produtos as $produto) { ?>

                <p>
                    <?= $produto['nome'] ?>
                    (<?= $produto['quantidade'] ?>x)
                    - R$ <?= number_format($produto['preco'] * $produto['quantidade'], 2, ',', '.') ?>
                </p>

            <?php } ?>

            <p>
                <strong>Total:</strong>
                R$ <?= number_format($total, 2, ',', '.') ?>
            </p>

        </div>

        <form action="salvar_venda.php" method="POST">

            <h2>Forma de pagamento</h2>

            <input type="radio" name="forma_pagamento" value="Pix" required>
            Pix

            <br>

            <input type="radio" name="forma_pagamento" value="Cartão de crédito">
            Cartão de crédito

            <br>

            <input type="radio" name="forma_pagamento" value="Cartão de débito">
            Cartão de débito

            <br>

            <input type="radio" name="forma_pagamento" value="Dinheiro">
            Dinheiro

            <br><br>

            <button type="submit" class="voltar">
                Confirmar compra
            </button>

        </form>

        <br>

        <a class="cancelar" href="ver_carrinho.php">
            Voltar ao carrinho
        </a>

    </div>

</body>
</html>
