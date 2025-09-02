<?php
function name($firstName, $lastName = 'default') {
    return "$firstName $lastName";
}

echo name('Mike', 'Taylor') . "<br>";

echo name(lastName: 'Taylor', firstName: 'Mike') . "<br>";

function combine(...$params) {
    return implode(' ', $params);
}
echo combine('Mike', 'Taylor')."<br>";

