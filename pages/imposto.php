<?php
$Renda = filter_input(INPUT_GET, "Renda", FILTER_VALIDATE_FLOAT);
$Nome = filter_input(INPUT_GET, "Nome", FILTER_UNSAFE_RAW);
if ($Renda === false ) {
    $mensagem = "ERRO: valores inválidos!!!";
} else{
 
  $imposto = ($Renda * 0.0075);
$mensagem = "<p> Renda: " . $_GET["Renda"] . "</p>".
"<p> Nome: " . $_GET["Nome"] . "</p>".
"<p> Imposto a ser pago: " . $imposto;
     
}
 
 
 
 
 
?>
 
 
<!DOCTYPE html>
<html lang="pt-BR">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valor do Imposto</title>
    <link rel="stylesheet" href="./../css/style.css">
   
</head>
 
<body>
   
    <h1>Imposto</h1>
    <div id="resultado">
 
       
 
        <p><?= $mensagem ?></p>
    </div>
 
</body>
 
</html>