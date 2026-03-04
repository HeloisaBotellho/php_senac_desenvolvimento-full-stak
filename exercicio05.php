<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=], initial-scale=1.0">
    <title>Exercicio 05</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 05</h1>
    <h2>05. informe o dia da semana</h2>
    <form method ="POST">
        <label> informe o dia</label>
        <input type="number" name="dia" id="diaDaSemana"/>
        <br>
        <button type="number">calcular</button>
        <?php
            $ano = $_POST['dia'];
            $resultado = diaDaSemana($ano);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?> 
        <button><a href="index.php">Voltar</a></button> 
</body>
</html>