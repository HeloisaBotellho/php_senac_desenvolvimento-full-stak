<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 03</title>
</head>
<body>
<?php  include('funcoes.php');  ?>
    <h1>Exercício 03</h1>
    <br>
    <h2>verifique se um numero esta entre 100 e 200</h2>
    <br><br>
    <form method="POST">
        <label>Primeiro Número: </label>
        <input type="number" name="primeiroNumero" id="primeiroNumero"/>
        <br><br>
        <label>Segundo Número: </label>
        <input type="number" name="segundoNumero" id="segundoNumero"/>
        <label>numero de busca: </label>
        <input type="number" name="terceiroNumero" id="terceiroNumero"/>
        <br><br>
        <button type="submit">Calcular
            <?php    
                $primeiroNumero = $_POST["primeiroNumero"];
                $segundoNumero = $_POST["segundoNumero"];
                $terceiroNumero = $_POST["terceiroNumero"];
                //Fazer a operação
                $resultado = verificarnumero($primeiroNumero, $segundoNumero,$numero);
               
            ?>
        </button>
        <?php
            if($resultado == true){
                echo "o $numero esta no intervalo entre $primeiroNumero e $segundosNumero";
            }else{
                echo "o $numero nao esta no intervalo entre $primeiroNumero e $segundoNumero";
        }
        ?>
    </form>
    <br><br>
    <button><a href="index.php">Voltar</a></button> 
    
</body>
</html>