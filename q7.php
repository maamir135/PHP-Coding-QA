<?php 
// ****************************** print prime numbers  ******************************

// function prime($n){
//     if($n < 2) {
//         return false;
//     }
//     for($i=2; $i < sqrt($n); $i++){
//         if($n % $i == 0){
//             return false;
//         }
//     }
//     return true;
// }
// $count=10;
// $num=2;
// while($count > 0){
//     if(prime($num)){
//         echo $num."\n";
        
//         $count --;
//     }
//     $num++;
// }

// function fib($n){
//     $num1 = 0;
//     $num2 = 1;

//     for($i=2; $i< $n; $i++){
//         echo $num1;
//         $num3 = $num1 + $num2;
//         $num1 = $num2;
//         $num2 = $num3;
//     }
// }

// echo fib(10);

// $num = [1,0,2,7,3];
// function getSort($num){
//     $temp = [];
//     for($i=0; $i< count($num); $i++){
//         if($num[$i] <)
//     }
// }

function printNumbers(int $n): void {
    if ($n <= 0) return;
    printNumbers($n - 1);   // go down first
    echo $n . "\n";         // print on way back up
}
echo printNumbers(5);



?>