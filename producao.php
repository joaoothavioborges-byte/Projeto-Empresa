<?php

include "conexao.php";

$sql = "SELECT
producao.ProducaoID,
produtos.Nome AS Produto,
funcionarios.Nome AS Funcionario,
clientes.Empresa AS Cliente,
producao.DataProducao,
producao.DataEntrega
FROM producao
INNER JOIN produtos
ON producao.ProdutoID = produtos.ProdutoID
INNER JOIN funcionarios
ON producao.FuncionarioID = funcionarios.FuncionarioID
INNER JOIN clientes
ON producao.ClienteID = clientes.ClienteID
ORDER BY producao.DataProducao DESC";

$resultado = mysqli_query($conexao,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
<title>Produção</title>
</head>

<body>

<?php include "componentes/header.php"; ?>

<main class="container">

<table class="tabela-dados">

<tr>
<th>ID</th>
<th>Produto</th>
<th>Funcionário</th>
<th>Cliente</th>
<th>Produção</th>
<th>Entrega</th>
</tr>

<?php while($item = mysqli_fetch_assoc($resultado)){ ?>

<tr>
<td><?php echo $item["ProducaoID"]; ?></td>
<td><?php echo $item["Produto"]; ?></td>
<td><?php echo $item["Funcionario"]; ?></td>
<td><?php echo $item["Cliente"]; ?></td>

<td>
<?php echo date("d/m/Y",strtotime($item["DataProducao"])); ?>
</td>

<td>

<?php

if($item["DataEntrega"] == null){
    echo "Em aberto";
}
else{
    echo date("d/m/Y",strtotime($item["DataEntrega"]));
}

?>

</td>

</tr>

<?php } ?>

</table>

</main>

</body>
</html>