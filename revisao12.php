<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 21</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 12</h1>
    <h2>12.informe o codigo do produto</h2>
    <form method ="POST">
        <label> informe o codigo</label>
        <input type="number" name="codigo" id="diaDaSemana"/>
        <br>
        <button type="number">calcular</button>
        <?php
            $ano = $_POST['codigo'];
            $resultado = codigoMercado($ano);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
   
</body>
</html>