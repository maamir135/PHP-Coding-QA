
<?php
$nested = [1, [2, 3], 4, [5, 6], 7];
$temp = [];
for ($i = 0; $i < count($nested); $i++) {
    if (is_array($nested[$i])) {
        for ($j = 0; $j < count($nested[$i]); $j++) {
            $temp[] = $nested[$i][$j];
        }
    } else {
        $temp[] = $nested[$i];
    }
}
print_r($temp); //output 1,2,3,4,5,6,7
?>