<?php

include "conexao.php";

$busca = "";

if(isset($_GET["busca"])){
    $busca = $_GET["busca"];
}

$sql = "SELECT
produtos.ProdutoID,
produtos.Nome AS Produto,
produtos.Preco,
produtos.Referencia,
produtos.Peso,
categorias.Nome AS Categoria
FROM produtos
INNER JOIN categorias
ON produtos.CategoriaID = categorias.CategoriaID
WHERE produtos.Nome LIKE '%$busca%'
ORDER BY produtos.Nome";

$resultado = mysqli_query($conexao,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
<title>Produtos</title>
</head>

<body>

<?php include "componentes/header.php"; ?>

<main class="container">

<h1>Produtos</h1>

<div class="grid-produtos">

<?php while($produto = mysqli_fetch_assoc($resultado)){ ?>

<div class="card-produto">

<span><?php echo $produto["Categoria"]; ?></span>

<h2><?php echo $produto["Produto"]; ?></h2>

<p>Referência: <?php echo $produto["Referencia"]; ?></p>

<p>Peso: <?php echo $produto["Peso"]; ?> kg</p>

<strong>
R$ <?php echo number_format($produto["Preco"],2,",","."); ?>
</strong>

<br><br>

<a class="botao"
href="produto-detalhe.php?id=<?php echo $produto["ProdutoID"]; ?>">
Ver detalhe
</a>

</div>

<?php } ?>

</div>

</main>

<?php include "componentes/footer.php"; ?>

</body>
</html>