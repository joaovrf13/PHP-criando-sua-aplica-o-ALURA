<?php

/*
1 - Escreva um programa em PHP que exiba seu nome na tela.

2 - Crie um programa em PHP que calcule a média de três notas e exiba o resultado.

3 - Elabore um programa em PHP que receba um valor em metros e converta para centímetros.

4 - Desenvolva um programa em PHP que verifique se um ano é bissexto ou não.

5 - Escreva um programa em PHP que converta uma temperatura de Celsius para Fahrenheit.
*/

//1
$nome = "Joao Victor";
echo "Nome: $nome<br>";

//2
$media = (3 + 4 + 8) / 3;
echo "A média de 3, 4 e 8 é: $media<br>";


//3
$metros = 5;
$cm = $metros * 100;
echo "$metros metros equivale a $cm cm<br>";   

//4
$ano = 2024;

if (($ano % 4 == 0 && 100 != 0) || $ano % 400 == 0){
    echo "$ano é bissexto.<br>";
}else{
    echo "$ano não é bissexto<br>";
}

//5

$celsius = 30;
$fahrenheit = ($celsius * 9/5) + 32;

echo "$celsius C° equivale a $fahrenheit fahrenheit";

?>