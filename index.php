<?php
include "conexao.php";

$sqlProdutos = "SELECT COUNT(*) AS total FROM produtos";
$totalProdutos = mysqli_fetch_assoc(mysqli_query($conexao,$sqlProdutos));

$sqlFuncionarios = "SELECT COUNT(*) AS total FROM funcionarios";
$totalFuncionarios = mysqli_fetch_assoc(mysqli_query($conexao,$sqlFuncionarios));

$sqlClientes = "SELECT COUNT(*) AS total FROM clientes";
$totalClientes = mysqli_fetch_assoc(mysqli_query($conexao,$sqlClientes));

$sqlMaiorPreco = "SELECT MAX(Preco) AS maior_preco FROM produtos";
$maiorPreco = mysqli_fetch_assoc(mysqli_query($conexao,$sqlMaiorPreco));

$sqlMaiorSalario = "SELECT MAX(Salario) AS maior_salario FROM funcionarios";
$maiorSalario = mysqli_fetch_assoc(mysqli_query($conexao,$sqlMaiorSalario));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
<title>Dashboard</title>
</head>

<body>

<?php include "componentes/header.php"; ?>

<main class="container">

<section class="hero">
    <h1>Painel Empresarial</h1>
    <p>Resumo geral das consultas.</p>
</section>

<section class="cards-resumo">

<article class="card-resumo">
    <span>Produtos</span>
    <strong><?php echo $totalProdutos["total"]; ?></strong>
</article>

<article class="card-resumo">
    <span>Funcionários</span>
    <strong><?php echo $totalFuncionarios["total"]; ?></strong>
</article>

<article class="card-resumo">
    <span>Clientes</span>
    <strong><?php echo $totalClientes["total"]; ?></strong>
</article>

<article class="card-resumo">
    <span>Maior preço</span>
    <strong>R$ <?php echo number_format($maiorPreco["maior_preco"],2,",","."); ?></strong>
</article>

<article class="card-resumo">
    <span>Maior salário</span>
    <strong>R$ <?php echo number_format($maiorSalario["maior_salario"],2,",","."); ?></strong>
</article>

</section>

</main>

<?php include "componentes/footer.php"; ?>

</body>
</html>