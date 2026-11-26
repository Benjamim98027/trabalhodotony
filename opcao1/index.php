<?php
// Inicia a sessão logo na primeira linha do arquivo (antes de qualquer HTML)
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // precinhos e kmzinhos
    $kmRaw = str_replace(',', '.', trim($_POST["km"] ?? ""));
    $precoRaw = str_replace(',', '.', trim($_POST["preco"] ?? ""));
    $tipo = $_POST['tipos'] ?? '';

    // valida se são números válidos e maiores que zero
    $km = filter_var($kmRaw, FILTER_VALIDATE_FLOAT);
    $preco = filter_var($precoRaw, FILTER_VALIDATE_FLOAT);

    if ($km === false || $preco === false || $km < 0 || $preco <= 0) {
        $_SESSION['mensagem'] = "<p>Preencha uma distância e um preço válidos</p>";
    } elseif ($tipo !== 'Gasolina' && $tipo !== 'Etanol') {
        $_SESSION['mensagem'] = "<p>Por favor, selecione uma opção válida</p>";
    } else {
        ////////////////
        /// CÁLCULOS ///
        ////////////////
        $consumoMedio = ($tipo === 'Gasolina') ? 12 : 8.5;
        $litros = $km / $consumoMedio;
        $total = $litros * $preco;

        // Salva o HTML do resultado na sessão
        $_SESSION['mensagem'] = 
            "<p>Total de litros necessários: " . number_format($litros, 2, ',', '.') . " L</p>" .
            "<p>Valor final estimado: R$ " . number_format($total, 2, ',', '.') . "</p>";
    }

    // Redireciona para a mesma página via GET (isso limpa o histórico do POST)
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opção 1 site</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="index.php" method="post">
        <label for="km">km:</label>
        <input type="number" id="km" name="km" step="any" required>

        <label for="preco">preço do litro do combustível:</label>
        <input type="number" id="preco" name="preco" step="any" required>

        <label for="tipos">Tipo de combustível:</label>
        <select name="tipos" id="tipos">
            <option value="Gasolina">Gasolina</option>
            <option value="Etanol">Etanol</option>
        </select>

        <button type="submit">Enviar</button>
    </form>

    <?php
    // Se existir uma mensagem salva na sessão, exibe e apaga logo em seguida
    if (isset($_SESSION['mensagem'])) {
        echo $_SESSION['mensagem'];
        unset($_SESSION['mensagem']); // Isso garante que no próximo F5 não apareça nada!
    }
    ?>
</body>
</html>
