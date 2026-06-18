<?php 
// ---------------- Even Odd ---------------
// function evenOdd($num){
//     // return ["even", "odd"][$num % 2]; // without ternitory operator
//     if($num % 2 == 0){
//         return "Even";
//     }
//     return "Odd";
// }

// echo evenOdd(3);

// ---------------- Prime number ---------------
function isPrime($num){
    if($num < 1){
        return "Not prime";
    }
    for($i=2; $i<=sqrt($num); $i++){
        if($num % $i==0){
            return "Not prime";
        }
    }
    return "Prime";

}

echo isPrime(4);


// ---------------- Print odd numbers ---------------

// function oddNumberrs($num){
//     if($num > 0){
//         for($i=1; $i <=$num; $i++){
//             if($i % 2 != 0){
//                 echo $i."\n";
//             }
//         }
//     }
// }
// echo oddNumberrs(10);

// ---------------- Print odd till any value numbers ---------------

// function oddNumberrs($num){
//     if($num > 0){
//         for($i = 1; $i <= $num * 2; $i++){
//             if($i % 2 != 0){
//                 echo $i . "\n";
//             }
//         }
//     }
// }

// echo oddNumberrs(10);


// ---------------- Max number ---------------

// $numbers = [1,3,4,5,6,7,10];
// function maxNumber($numbers){
//     $max = $numbers[0];
//     foreach($numbers as $number){
//         if($number > $max){
//             $max = $number;
//         }
//     }
//     return $max;
// }

// echo maxNumber($numbers);



// ---------------- Dublicate numbers ---------------

// $numbers = [1,3,4,5,5,7,7,7];
// function maxNumber($numbers){
//     $temp = [];
//     $dublicate = [];
//     foreach($numbers as $number){
//         if(!in_array($number, $temp)){
//             $temp[] = $number;
//         } else {
//             echo $number;
//         }

//     }
// }
// echo maxNumber($numbers);
// print_r(maxNumber($numbers));

// function findDuplicates($numbers){
//     $seen = [];
//     $duplicates = [];

//     foreach($numbers as $number){
//         if(in_array($number, $seen) && !in_array($number, $duplicates)){
//             $duplicates[] = $number;
//         }
//         $seen[] = $number;
//     }
//     return $duplicates;
// }

// print_r(findDuplicates($numbers));


// ---------------- Avg numbers ---------------

// $numbers = [10,10,10,10,10,10,10,10,10,10];
// function avg($numbers){
//     $avg = 0;
//     $count = count($numbers);

//     foreach($numbers as $number){
//         $avg += $number;
//     }
//     return $avg / $count ;
// }

// echo avg($numbers);

?>