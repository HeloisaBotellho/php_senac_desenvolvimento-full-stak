<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 11</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 09</h1>
    <h2>classifique uma pessoa com base na idade.</h2>
    <form method ="POST">
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="idades"/>
        <button type="submit">enter</button>
        <?php
            $idade = $_POST['primeiro'];
            $resultado = classificaridade ($idade);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
    
</body>
</html>