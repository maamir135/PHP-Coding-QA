<?php 
// // ****************************** Swap two numbers without third variable ******************************
// function swap($a, $b){
//     [$a, $b] = [$b, $a];
//     return $a. $b;
// }
// $a=10; $b=20;
// echo swap($a,$b);

// ****************************** Check if a number is even or odd ******************************

// function evenOdd($num){
//     // return ["even", "odd"][$num % 2];
//     if($num % 2 == 0){
//         return "even";
//     } else {return "odd";}
// }

// echo evenOdd(7);


// ****************************** Find largest number from array ******************************
// function large($numbers){
//     $max = $numbers[0];
//     for($i=0; $i<=count($numbers)-1; $i++){
//         if($numbers[$i] > $max){
//             $max = $numbers[$i];
//         }
//     }
//     return $max;
// }

// echo large([1,2,3,4,5,6]);

// ****************************** Find Minimum Without Conditional Statements ******************************

// function minvalue($a, $b){
//     return ($a+$b - abs($a-$b)) / 2;
// }

// echo minvalue(2,3);


// ****************************** Add two numbers without using the addition operator ******************************
// function add($a, $b){
//     while ($b != 0){
//         $carry = $a & $b;
//         $a = $a ^ $b;
//         $b = $carry << 1;
//     }
//     return $a;
//     // while($a > 0){
//     //     $b++;
//     //     $a--;
//     // }
//     // return $b;
// }
// echo add(3,4);




// function prime($num){
//     for($i=2; $i<=sqrt($num); $i++){
//         if($num % $i == 0){
//             return false;
//         } 
//     }
//     return true;;
// }
// $count = 0;
// $num = 2;
// while($count < 10){
//     if (prime($num)){
//         echo $num;
//         $count++;
//     }
//     $num++;
// }


// function num($n){
//     for($i=$n; $i > 0; $i--){
//         echo $i;
//     }
// }
// echo num(10);

// function fibonacciSeries($n){
//     $num1 = 0;
//     $num2=1;
//     for($i=0; $i<$n; $i++){
//         echo $num1;
//         $num3=$num1+$num2;
//         $num1 = $num2;
//         $num2 = $num3;
//     }
// }
// echo fibonacciSeries(10);


// emove duplicates from array
// $numbers = [1,2,3,4,5,6,6];
// $temp = [];
// $temp1 = [];

// for($i=0; $i<count($numbers); $i++){
//     if(!in_array($numbers[$i], $temp)){
//         $temp[] = $numbers[$i];
//     } else{
//         $temp1=  $numbers[$i];
//     }
// }
// var_dump($temp1);


$a = 10;
$b = 20;
// function add($a, $b){
//     return $a - (-$b);
// }

// function add($a, $b){
//     while($b > 0){
//         $a++;
//         $b--;
//     }
//     return $b;
// }

// echo add($a, $b);

$num = [1,2,4,55,6];
$max = $num[0];
$second = null;
foreach ($num as $n) {
   if($n > $max) {
       $second = $max;
       $max = $n;
   } else if($n > $second && $n != $max) {
       $second = $n;
   }
}
echo $second;

?>