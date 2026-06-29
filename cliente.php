<?php

include "conexao.php";

$sql = "SELECT
ClienteID,
Nome,
Empresa,
Email,
Telefone,
Cidade,
Estado
FROM clientes
ORDER BY Empresa";

$resultado = mysqli_query($conexao,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="css/style.css">
<title>Clientes</title>
</head>

<body>

<?php include "componentes/header.php"; ?>

<main class="container">

<table class="tabela-dados">

<tr>
<th>ID</th>
<th>Empresa</th>
<th>Contato</th>
<th>Email</th>
<th>Telefone</th>
<th>Cidade</th>
<th>UF</th>
</tr>

<?php while($cliente = mysqli_fetch_assoc($resultado)){ ?>

<tr>
<td><?php echo $cliente["ClienteID"]; ?></td>
<td><?php echo $cliente["Empresa"]; ?></td>
<td><?php echo $cliente["Nome"]; ?></td>
<td><?php echo $cliente["Email"]; ?></td>
<td><?php echo $cliente["Telefone"]; ?></td>
<td><?php echo $cliente["Cidade"]; ?></td>
<td><?php echo $cliente["Estado"]; ?></td>
</tr>

<?php } ?>

</table>

</main>

</body>
</html>