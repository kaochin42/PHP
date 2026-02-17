<?php
for ($i = 0; $i < 4; $i++) {
    echo $i;
}

echo "<br/>";
echo "<br/>";

for ($a = 2; $a <= 10; $a+=2) {
    echo $a . "<br/>";
}

echo "<br/>";
echo "<br/>";

$i = 0;

while ($i < 3) {
    echo 'i =' . $i . '<br/>';
    $i += 1;
}

echo "<br/>";
echo "<br/>";

$count = 0;

while ($count < 20) {
    $count += 1;
    echo $count . '<br/>';
}

echo "<br/>";
echo "<br/>";

$i = 0;
while ($i < 10) {
    if ($i == 5) {
        break;
    }
    echo $i;
    $i++;
}

echo "<br/>";
echo "<br/>";

$i = 0;
while ($i < 10) {
    if ($i == 5) {
        $i++;
        continue;
    }
    echo $i;
    $i++;
}

echo "<br/>";
echo "<br/>";

$count = 0;
while ($count <=100) {
    if ($count === 20){
        break;
    }
    if ($count%3 === 0 ) {
        $count++;
        continue;
    }
    echo $count . '<br/>';
    $count++;
}

echo "<br/>";
echo "<br/>";

$i = 0;
do {
    echo $i . '<br/>';
    $i++;
} while ($i < 5);

echo "<br/>";
echo "<br/>";

$num = 0;
do {
    echo 'num = ' . $num . '<br/>';
    $num++;
} while ($num < 3 );

echo "<br/>";
echo "<br/>";

for ($i = 1; $i <= 50; $i++) {
    if ($i%15 === 0) {
        echo 'FizzBuzz' . '<br/>';
    } elseif ($i%5 === 0) {
        echo 'Buzz' . '<br/>';
    } elseif ($i%3 === 0) {
        echo 'Fizz' . '<br/>';
    } else {
        echo $i . '<br/>';
    }
}

echo "<br/>";
echo "<br/>";

for($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 5; $j++) {
        echo '●';
    }
    echo '<br/>';
}
