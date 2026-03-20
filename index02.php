<?php
session_start();

// iniciar placar
if (!isset($_SESSION['vitorias'])) {
    $_SESSION['vitorias'] = 0;
    $_SESSION['derrotas'] = 0;
    $_SESSION['empates'] = 0;
}

// nomes das jogadas
$nomes = [
    1 => "🪨 Pedra",
    2 => "📄 Papel",
    3 => "✂️ Tesoura"
];

// função resultado
function verificarResultado($jogador, $computador) {
    if ($jogador == $computador) {
        return "Empate!";
    } elseif (
        ($jogador == 1 && $computador == 3) ||
        ($jogador == 2 && $computador == 1) ||
        ($jogador == 3 && $computador == 2)
    ) {
        return "Você venceu!";
    } else {
        return "Você perdeu!";
    }
}

$resultado = "";
$jogador = null;
$computador = null;

// processar jogada
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['jogada'])) {
        $jogador = (int) $_POST['jogada'];
        $computador = rand(1, 3);

        $resultado = verificarResultado($jogador, $computador);

        if ($resultado == "Você venceu!") {
            $_SESSION['vitorias']++;
        } elseif ($resultado == "Você perdeu!") {
            $_SESSION['derrotas']++;
        } else {
            $_SESSION['empates']++;
        }
    }

    if (isset($_POST['resetar'])) {
        session_destroy();
        header("Location: index02.php");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Jokempô</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #3a86ff, #8338ec);
    color: white;
    text-align: center;
    padding: 40px;
}

.container {
    background: white;
    color: black;
    border-radius: 20px;
    padding: 30px;
    max-width: 450px;
    margin: auto;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

h1 {
    margin-bottom: 20px;
}

button {
    margin: 10px;
    padding: 12px 20px;
    font-size: 18px;
    border-radius: 12px;
    cursor: pointer;
    border: none;
    background: #3a86ff;
    color: white;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.1);
    background: #265df2;
}

.resultado {
    margin-top: 20px;
}

.vitoria {
    color: green;
    font-weight: bold;
}

.derrota {
    color: red;
    font-weight: bold;
}

.empate {
    color: orange;
    font-weight: bold;
}

.placar {
    margin-top: 20px;
    padding: 15px;
    border-radius: 10px;
    background: #f1f5ff;
    font-weight: bold;
}

.gif {
    margin-top: 15px;
}
</style>
</head>

<body>

<div class="container">
    <h1>🎮 Jokempô</h1>

    <form method="POST">
        <button name="jogada" value="1">🪨 Pedra</button>
        <button name="jogada" value="2">📄 Papel</button>
        <button name="jogada" value="3">✂️ Tesoura</button>
        <br>
        <button name="resetar">🔄 Resetar</button>
    </form>

    <div class="resultado">
        <?php if ($resultado): 
        
            $classe = "";
            $gif = "";

            if ($resultado == "Você venceu!") {
                $classe = "vitoria";
                $gif = "https://media.giphy.com/media/111ebonMs90YLu/giphy.gif";
            } elseif ($resultado == "Você perdeu!") {
                $classe = "derrota";
                $gif = "https://media.giphy.com/media/9Y5BbDSkSTiY8/giphy.gif";
            } else {
                $classe = "empate";
                $gif = "https://media.giphy.com/media/l0MYt5jPR6QX5pnqM/giphy.gif";
            }
        ?>

            <p>Você: <strong><?= $nomes[$jogador] ?></strong></p>
            <p>Computador: <strong><?= $nomes[$computador] ?></strong></p>

            <h2 class="<?= $classe ?>"><?= $resultado ?></h2>

            <div class="gif">
                <img src="<?= $gif ?>" width="120">
            </div>

        <?php endif; ?>
    </div>

    <div class="placar">
        🏆 <?= $_SESSION['vitorias'] ?> |
        ❌ <?= $_SESSION['derrotas'] ?> |
        🤝 <?= $_SESSION['empates'] ?>
    </div>

</div>

</body>
</html>