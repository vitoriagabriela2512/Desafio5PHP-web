<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Bilhetes Gerados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php

$titulo = $_POST['titulo'];
$premio = $_POST['premio'];
$valor = $_POST['valor'];
$qtd = $_POST['quantidade'];

echo "
<div class='topo-rifa'>
    <h1>$titulo</h1>
    <p><span>🎁 Prêmio:</span> $premio</p>
    <p><span>💰 Valor:</span> R$ " . number_format($valor, 2, ',', '.') . "</p>
</div>
";

echo "<div class='bilhetes'>";

for ($i = 1; $i <= $qtd; $i++) {

    $numero = str_pad($i, 3, "0", STR_PAD_LEFT);

   echo "
<div class='bilhete'>
    
    <div class='parte principal'>
        <h2>$titulo</h2>
        <p class='numero'>$numero</p>
        <p>$premio</p>
        <p>R$ " . number_format($valor, 2, ',', '.') . "</p>
    </div>

    <div class='parte canhoto'>
        <p>Nº $numero</p>
        <p>$titulo</p>
    </div>

</div>
";
}

echo "</div>";

?>
<div class="botoes">
    <button onclick="window.print()" class="btn imprimir">
        🖨️ Imprimir
    </button>

    <a href="index.php" class="btn voltar">
        ⬅️ Voltar
    </a>
</div>

</body>
</html>