<?php 

/*



3 - Defina um array associativo que representa uma conta bancária (com titular e saldo) e exiba suas informações na tela.

4 - Crie um array contendo nomes de familiares seus e após sua criação adicione mais elementos ao array.

*/

//1 - Escreva um programa em PHP que remova os elementos duplicados de um array fornecido como entrada e exiba o array resultante. Por exemplo, se o array for [1, 2, 2, 3, 4, 4, 5], o programa deve exibir [1, 2, 3, 4, 5].

$array = [1, 2, 2, 3, 4, 4, 5];

$arrayunificado = implode(',' ,array_unique($array));

print_r($arrayunificado . "<br>");
    

//2 - Percorra um array de notas (cada uma de 0 a 10) e exiba a nota do aluno em questão com a informação se o aluno foi aprovado ou não.

$notas = [10.5, 5.4, 9.4, 4.5, 2, 1 ,3 ];

foreach ($notas as $nota ){
    $resultado = $nota > 6 ? "Aprovado":"Reprovado";
    
    echo "O aluno foi $resultado com a nota $nota <br>";

}

//3 - Defina um array associativo que representa uma conta bancária (com titular e saldo) e exiba suas informações na tela.

$Conta_Bancaria = [
    "nome" => "Joao",
    "saldo" => 1500000
];

echo "Nome: " . $Conta_Bancaria["nome"] ."<br>";
echo "Saldo: " . $Conta_Bancaria["saldo"] ."<br>";

//4 - Crie um array contendo nomes de familiares seus e após sua criação adicione mais elementos ao array.

$familia = ['Pai', 'Mãe', 'Irmã'];
$familia [] ='Tio'; 

?>