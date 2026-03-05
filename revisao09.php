<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 18</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 18</h1>
    <h2>leia idades e mostre a media</h2>
    <form method ="POST">
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="numero1"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="segundo" id="numero2"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="terceiro" id="numero3"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="quarto" id="numero4"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="quinto" id="numero5"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="sexto" id="numero6"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="setimo" id="numero7"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="oitavo" id="numero8"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="nono" id="numero9"/>
        <br><br>
        <label> informe um numero:</label>
        <input type="number" name="dez" id="numero10"/>
        <br><br>
        <button type="submit">calcular</button>
        <?php
            $num1 = $_POST['primeiro'];
            $num2 = $_POST['segundo'];
            $num3 = $_POST['terceiro'];
            $num4 = $_POST['quarto'];
            $num5 = $_POST['quinto'];
            $num6 = $_POST['sexto'];
            $num7 = $_POST['setimo'];
            $num8 = $_POST['oitavo'];
            $num9 = $_POST['nono'];
            $num10 = $_POST['dez'];
            $resultado = lermediaidade ( $num1,$num2,$num3,$num4,$num5,$num6,$num7,$num8,$num9,$num10);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
    
</body>
</html>