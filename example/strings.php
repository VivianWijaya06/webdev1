<?php
$name = "Mike";
$text = "Hello Mike Hello David";

echo "Hello $name\n";
echo 'Hello ' . $name . "<br>";
echo strlen($name) . "<br>";
echo trim(" Mike ") . "<br>";
echo strtolower($name) . "<br>";
echo strtoupper($name) . "<br>";
echo ucfirst($name) . "<br>";
echo str_replace('i', 'a', $name) . "<br>";

if (str_contains($name, 'ke')) echo "true<br>";
$pos = strpos($name, 'k');
echo substr($name, 0,$pos)."<br>";