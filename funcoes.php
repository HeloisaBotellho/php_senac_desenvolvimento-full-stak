<?php

    function exercicio01($num1, $num2){
        return "A soma é: ".((int)$num1 + (int)$num2);
    }//fim do exercício01  
    
    function subtrair($num1, $num2){
        return "A subtração é: ".((int)$num1 - (int)$num2);
    }//fim do método

    function multiplicacao($num1, $num2){
        return "A multiplicação é: ".((int)$num1 * (int)$num2);
    }//fim da multiplicação

    function divisao($num1, $num2){
        if($num2 == 0){
            return "Impossível dividir por zero!";
        }else if($num1 < 0 || $num2 < 0){
            return "Impossível dividir por número negativo!";
        }else{
            return "A divisão é: ".((int)$num1 / (int)$num2);
        }//fim do if
    }//fim do método

    function potencia($num1,$num2){
        if($num2 < 0){
            return "Impossível calcular a potência!";
        }else{
            return "A potência é: ".pow((int)$num1, (int)$num2);
        }//fim do if
    }//fim do potencia

    function raiz($num1){
        if($num1 < 0){
            return "Impossível calcular raiz de número negativo!";
        }else{
            return "A raiz é: ".sqrt((int)$num1);
        }//fim do if
    }//fim do método

    //1. Verifique se um ano é bissexto. 
    function bissexto($num1){
        if($num1 % 4 == 0 && $num1 % 100 != 0){
            return "O ano é bissexto!";
        }else{
            return "O ano não é bissexto!";
        }
    }//fim do bissexto

    //3. Verificar se um numero esta entre 100 e 200
    function verificarnumero($inicio,$fim,$num){
        for($i=$inicio;$i <= $fim;$i++){
            if($i == (int)$num){
                return true;
            }else{
                return false;
            }
        }
        return false;
        
    }// fim do metodo

    //4. leia a idade e verifique se pode votar
    function podevotar($idade){
        if($idade <= 16 && $idade < 18){
           return "voce pode votar (voto facultativo)";
        }else if ($idade >=18){
            return "voce tem que votar!";
        }else{
            return "voce nao precisa votar";
        }
    }//fim do metodo

    //5.verifique o dia da semana
    function diaDaSemana($num){
        switch($num){
            case 1:
                return "domingo";
                break;
            case 2:
                return "segunda feira";
                break;
            case 3:
                return "terca feira";
                break;
            case 4:
                return "quarta feira";
                break;
            case 5:
                return "quinta feira";
                break;
            case 6:
                return "sexta feira";
                break;
            case 7:
                return "sabado";
                break;
            default:
                return "o numero informado e invalido";
                break;
        }
 
    }

    // 6.verifique se uma senha digitada é valida.
    function verificarSenha($senha){
        $senhabd = 1234;
        if($senhabd == $senha){
            return "senha valida";
        }else{
            return "senha invalida"; 
        }
    }//fim do metodo

    // 7.leia 2 horarios e determine qual é mais tarde.
    function verificarHorario ($horario,$horario1){
        if($horario > $horario1){
            return"O horario $horario é maior que o $horario1";
          }else{
            return"O horario $horario1 é maior que o $horario";
        }   
    }//fim do metodo

    //8. leia 5 numeros e calcule a media
    function lerNumeros ($num1,$num2,$num3,$num4,$num5){
        $media = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5)/5;
        return "A media é $media";
    }// fim do metodo

    // 9.Leia números até que a soma ultrapasse 100.
    function lersoma ($num1,$num2,$num3,$num4,$num5){
        $soma = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5);
        return "A soma é $soma";
    }// fim do metodo

    //11. classifique uma pessoa com base na idade.
    function classificaridade ($idade){
        if($idade <=12){
                return "criança";
        }else if($idade > 12 && $idade <= 18){
            return "adolecente";
        }else if($idade >= 19 && $idade <= 59){
            return "adulto";
        }else if($idade >= 60){
            return "idoso";

        }
    }//fim do metodo

    // 12. verifique se um numero é impar ou par.
    function verificarparimpar ($num){
        if($num % 2 == 0){
            return "par";
        }else{
            return "impar";
        }
    }

    // 01. leia dois numeros e determine o maior deles
    function verificarnum ($num,$num1){
        if($num > $num1){
            return"O maior numero é o $num ";
          }else{
            return"O maior numero é $num1 ";
        }   
    }//fim do metodo 
    
   // 03. imprima 100 numeros com para.

   // 5. verifique se um numero é multiplo de 3 e de 5 ao mesmo tempo.
   function verificarmultiplo ($num){
        if($num % 3 == 0 || $num % 5 == 0){
            return"o numero indicado é $num,multiplo de 3 ou 5";
        }else{
            return"o numero indicado $num,não é multiplo de 3 ou 5";
        }
    }//fim do metodo

   // 6. verifique tres numeros e informe se é triangulo equilatero,isoceles, ou escaleno.
   function triangulo ($num){
        if($num == 3){
            return "o triangulo é equilátero";
        }else if($num == 2){
            return "o triangulo é isósceles";
        }else if($num == 0){
            return "o triangulo é escaleno";
        } 
    }//fim metodo

   // 8. leia idades com enquanto até uma idade negativa ser digitada.
   function leridade ($num1,$num2,$num3,$num4,$num5,$num6,$num7,$num8,$num9,$num10){
        $media = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5+(int)$num6+(int)$num7+(int)$num8+(int)$num9+(int)$num10)/10;
             return "A media é $media";
    }// fim do metodo

    // 9. leia 10 numeros calcule a media,Mostre os que estão acima dela.
    function lermediaidade ($num1,$num2,$num3,$num4,$num5,$num6,$num7,$num8,$num9,$num10){
        $media = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5+(int)$num6+(int)$num7+(int)$num8+(int)$num9+(int)$num10)/10;
            if($num1||$num2||$num3||$num4||$num5||$num6||$num7||$num8||$num9||$num10 > $media ){
                return "os numeros maiores são o $media";
           
                return "A media é $media "; 
            }
    }// fim do metodo

    // 02.crie uma matriz identidade 4x4.
   function mostrarMatriz($matriz){
        for($i=0;$i<=3;$i++){
        for($j=0;$j<=3;$j++){
             echo $matriz[$i][$j]." ";
            }
             echo "<br>";
         }
    }//fim do metodo

    // 11.calcule o fatorial de um numero com enquanto. 
    function fatorial($numero){
        $fatorial = 1;
        $i =1;
       
      while($i <= $numero){
          $fatorial = $fatorial * $i;
          $i++;
      }
          return "$fatorial";
    }//fim do metodo

    //12. insira o codigo e encontre o produto
    function codigoMercado($num){
        switch($num){
            case 1:
                return "leite. corredor 5";
                break;
            case 2:
                return "feijao. corredor 6 ";
                break;
            case 3:
                return "arroz. corredor 2 ";
                break;
            case 4:
                return "shampoo. corredor 67";
                break;
            case 5:
                return "esponja. corredor 1 ";
                break;
                default:
                return "o numero informado e invalido";
                break;
        }
 
    }//fim do metodo

    // 04. leia 10 numeros inteiros e armazene em um vetor só os pares
    function mostrarVetor($vetor){
        for($i=0;$i<count($vetor);$i++){
                echo $vetor[$i];
        }

        foreach($vetor as $valor){
            echo $valor."<br>";
        }

    }//fim do mostrar vetor

    // 07. leia uma matriz 3x3 e leia uma diagonal principal
    function mostrar($matriz){
        for($i=0;$i< 3;$i++){
            for($j=0;$j< 3;$j++){
                if($i==$j){
                echo $matriz[$i][$j]." ";
                }
            }
            echo "<br>";
        }
    }//fim do metodo

    // 15.calcule a soma dos numeros de 1 a N com enquanto
    function somaDosNum(){
            $soma = 0;
        
            for($i=1;$i <= 10; $i++){
                $soma += $i;
            }
            
        return "$soma";
        }
    
    // 20.calcule a media de tres notas e diga se o aluno foi aprovado
    function mediaDoAluno ($num1,$num2,$num3){
        $media = ($num1+$num2+$num3)/3;
        if($media >= 7 ){
            return "voce esta na media";      
        }else{
            return "voce nao esta na media";
        }
    }

    // 10.leia uma matriz 4x4 e exiba a maior linha
    function matrizmostrar($matriz){
       $soma = 0; 
       $maiorLinha = 0;
       $maiorSoma  = 0;
        for($i=0;$i<4;$i++){
            for($j=0;$j<4;$j++){
                $soma = $soma + $matriz[$i][$j];
                if($i == 0){
                    $maiorLinha = 0;
                    $maiorSoma = $soma;
                }
            }
            if($soma > $maiorSoma){
                $maiorSoma = $soma;
                $maiorLinha = $i;
            }
        }

        echo "A maior linha é: $i";
    }//fim do metodo
    


    
   










?>