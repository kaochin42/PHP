<?php
function addNumber ($score1, $score2, $score3)
{
    $add = $score1 + $score2 + $score3;
    return $add;
}

$total = addNumber(20,100,150);

if ($total >=210) {
    echo '合計点は' . $total . 'なので合格です';
}else{
    echo '合計点は' . $total . 'なので不合格です';
}