<?php
$Desconto = 0;
$enviado = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    ////////////////////////////////
    // Pegando o que foi digitado //
    ////////////////////////////////

    /// valor e cupom antes

    $valor = (float) $_POST["total"];
    $cupom = trim($_POST["cupom"] ?? "");

    if ($valor <= 0) {
        echo "Preencha um valor válido";
        exit;
    }

    // validando a entrada contra XSS
    $cupomSeguro = htmlspecialchars($cupom, ENT_QUOTES, "UTF-8");

    /// agora sim o select
    
    $região = $_POST["região"] ?? "";

    // qualquer um pode trocar o HTML pelo site (pelo Burp ou DevTools até), então é melhor o backend mexer nisso
    $regiõesPermitidas = ["Norte", "Nordeste", "Centro-Oeste", "Sudeste", "Sul"];

    if (!in_array($região, $regiõesPermitidas, true)) {
        echo "Escolha uma região válida";
        exit;
    }

    $regiãoFinal = htmlspecialchars($região, ENT_QUOTES, "UTF-8");

    /////////////////////
    // Cálculos gerais //
    /////////////////////

    // frete

    if ($regiãoFinal === "Sul"){
        $frete = 15;
    } elseif ($regiãoFinal === "Sudeste"){
        $frete = 25;
    } else {
        $frete = 40;
    }

    /// CUPOM
    if ($cupomSeguro === "DESCONTO10"){
        $Desconto = ($valor / 10);
        $Resultado = $valor - $Desconto;
        $total = $Resultado + $frete;
    } else {
        $total = $valor + $frete;
    }
    $enviado = true;
} 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>TechStore</title>
</head>
<body>
    <!-- valor total dos produtos, cupom digitado e região de entrega-->
     <div id="pedido">
         <form method="post">
            <label for="total">Valor total dos produtos: </label>
            <input type="number" id="total" name="total" required>
            <label for="cupom">Cupom de desconto: </label>
            <input type="text" id="cupom" name="cupom">
            <label for="região">Região: </label>
            <select name="região" id="região">
                <option value="" disabled selected>Selecione uma região</option>
                <option value="Norte">Norte</option>
                <option value="Nordeste">Nordeste</option>
                <option value="Centro-Oeste">Centro-Oeste</option>
                <option value="Sudeste">Sudeste</option>
                <option value="Sul">Sul</option>
            </select>
         
            <button type="submit">Enviar</button>
         </form>
     </div>

     <?php if ($enviado): ?>
        <div id="resultado">
            <p>O valor inicial era: R$ <?= number_format($valor, 2, ",", ".") ?></p>
            <p>Valor do desconto é: R$ <?= number_format($Desconto, 2, ",", ".") ?></p>
            <p>O custo do frete foi: R$ <?= number_format($frete, 2, ",", ".") ?></p>
            <p>O valor total é: <strong>R$ <?= number_format($total, 2, ",", ".") ?></strong></p>
        </div>
    <?php endif; ?>
</body>
</html>