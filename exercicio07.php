<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 07</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 07</h1>
    <h2>indique o maior horario </h2>
    <form method ="POST">
        <label> informe um horario:</label>
        <input type="number" name="primeirohoras" id="horario"/>
        <br><br>
        <label> informe um segundo horario:</label>
        <input type="number" name="segundohoras" id="horario1"/>
        <br>
        <button type="submit">calcular</button>
        <?php
            $horario = $_POST['primeirohoras'];
            $horario1 = $_POST['segundohoras'];
            $resultado = verificarHorario ($horario,$horario1);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
</body>
</html>