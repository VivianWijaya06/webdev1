<?php
$names = ['Mike', 'Peter', 'Shawn', 'John'];
echo $names[1] . "<br>";

$names[] = 'Michael';
unset($names[1]);

foreach($names as $name) {
    echo "Hello $name<br>";
}

$person = ['age' => 45, 'genre' => 'men'];
$person['name'] = 'Mike';

foreach($person as $key => $value) {
    echo "$key : $value<br>";
}

echo array_key_exists('age', $person) ? 'true':'false';