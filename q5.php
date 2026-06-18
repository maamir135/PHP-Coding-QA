<?php 
// ------------------ Coding puzzle ---------------- 
// Add two numbers without using the addition operator.

// function add($a, $b){
//     return $a - (-$b);
// }
// echo add(10,10);


// function add($a, $b){
//     while($b !== 0){
//         $carry = $a & $b;
//         $a = $a ^ $b;
//         $b = $carry < 1;
//     }
//     return $a;
// }
// echo add(10,10);

// function add($a, $b){
//     while($b > 0){
//         $a++;
//         $b--;
//     }
//     return $a;
// }
// echo add(10,10);
// if(!printf("Hello")){
//     printf("Hello ");
// } else {printf("World");}

// $a = 8;
// $b = 10;

// function swap($a, $b){
//     [$a, $b] = [$b, $a];
//     return $a. $b;
// }   

// echo swap($a, $b);

// function printNumbers(int $n): void {
//     if ($n <= 0) return;
//     printNumbers($n - 1);   // go down first
//     echo $n . "\n";         // print on way back up
// }
// echo printNumbers(5);

// function isEqual($a, $b){
//     if(($a ^ $b) === 0){
//         echo "Equal";
//     } else {echo "Not";}
// }
// echo isEqual(1,5);

// function minValue($a, $b){
//     return ($a + $b - abs($a - $b)) / 2;
// }

// echo minValue(10, 30);
// $numbers =  [1, 2, 4, 5, 6];
// function findMissingNumber($numbers){
//     for($i=1; $i<=count($numbers); $i++){
//         if(!in_array($i, $numbers)){
//             echo $i;
//         }
//     }
// }
// echo findMissingNumber($numbers);

?>