<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Rifas</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class = "container">
      <h1>🎟️ Gerador de Rifas</h1>
      <form action="js.php" method = "POST">
      <div class="campo">
      <label>Nome da Rifa:</label>
      <input type="text" name="titulo">
      </div>

      <div class="campo">
      <label>Prêmio(s):</label>
      <input type="text" name="premio">
      </div>

      <div class="campo">
      <label>Valor:</label>
      <input type="number" name="valor">
      </div>

      <div class="campo">
      <label>Quantidade:</label>
      <input type="number" name="quantidade">
      </div>
      <button type="submit" class="btn gerar">
        Gerar Bilhetes
      </button>
      </form>
    </div>
</body>
</html>