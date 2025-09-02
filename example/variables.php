<?php
$name = 'Mike';
$isActive = true;
$number = 25;
$amount = 99.95;
$fruits = ['orange', 'apple', 'banana'];

const MAX_USERS = 50;

$name1 = 'Mike';
$name2 = &$name1;

$age = (int) 30;
echo 'Your age is ' . (string)$age . "<br>";

echo gettype($age) . "<br>";
echo is_int($age) ? 'true':'false';