<?php
echo "Digite o primeiro número: ";
 $n1 =(float)trim(fgets(STDIN));
echo "Digite o segundo número: ";
$n2 = (float)trim(fgets(STDIN));
echo "Digite o terceiro: ";
 $n3 =(float)trim(fgets(STDIN));
echo "Digite o quarto ";
$n4 = (float)trim(fgets(STDIN));

echo "Digite o quinto ";
 $n5 =(float)trim(fgets(STDIN));
echo "Digite o sexto ";
$n6 = (float)trim(fgets(STDIN));
echo "Digite o sétimo ";
$n7 = (float)trim(fgets(STDIN));
echo "Digite o oitavo";
$n8 =(float)trim(fgets(STDIN));
echo "Digite o nono ";
$n9 = (float)trim(fgets(STDIN));
echo "Digite o 10";
$nx =(float)trim(fgets(STDIN));

$pares = 0;
$impar = 0;

if($n1 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}

if($n2 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($n3 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}

if($n4 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}

if($n5 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($n6  % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($n7 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($n8  % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($n9 % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}
if($nx  % 2 == 0){
    $pares++;
} 
else {
    $impar++;
}

echo  "total de números pares " . $pares ." e total de números impares". $impar




?>