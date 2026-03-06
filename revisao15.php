<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>revisao 24</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
        <h1>revisao 15</h1>
        <h2>13. some os numeros</h2>
        <form method ="POST">
            <label> escrever algo</label>
            <input type="number" name="numero" id="multiploveri"/>
            <br>
            <button type="number">calcular</button>
            <?php
                $numero = $_POST['numero'];
                $resultado = somaDosNum($numero);
            ?>    
            </button>
        </form>
            <?php echo $resultado; ?>
</body>
</html>