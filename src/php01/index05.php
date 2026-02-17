<?php
$a = 5;
if( $a === 5){
    echo '$aは5です';
}else{
    echo '$aは5ではありません';
}

echo "<br/>";

$a = 1;
if($a === 7) {
    echo '$aは7です';
} elseif($a > 7) {
    echo '$aは7より大きい';
} else {
    echo '$aより7の方が大きい';
}

echo "<br/>";

$people = 'Saburo';

switch ($people) {
    case 'Ichiro':
        echo '一郎です';
        break;
    case 'Saburo':
        echo '三郎です';
        break;
    default:
        echo '一郎でも三郎でもない';
        break;
}

echo "<br/>";

$a = 7;
echo $result = ($a === 7) ? 'TRUE' : 'FALSE';

echo "<br/>";
