<?php

// ***** reverse string *******
// $a = "Hello";
// for($i=strlen($a) -1; $i>=0; $i--){
//     echo $a[$i];
// }


// ***** search element in array *******
$num = [1,2,3,4,5,5,7];
$a=5;
for($i=0; $i<count($num); $i++){
    if($a == $num[$i]){
        echo $i;
    }
}

?>