<?php
echo "<h2>Part 1: Functions</h2>";

// Exercise 1.1
function greetUser($name) {
    return "Hello, $name! Welcome to PHP.";
}
echo greetUser("Pramisha") . "<br><br>";

// Exercise 1.2
function calculateArea($length, $width) {
    return $length * $width;
}
echo "Area (5x10): " . calculateArea(5, 10) . "<br><br>";

// Exercise 1.3
$globalVar = "I am global";

function testScope1() {
    echo "Without global: ";
    echo $GLOBALS['globalVar']; // alternative safe way
}
function testScope2() {
    global $globalVar;
    echo "With global: $globalVar";
}
testScope1();
echo "<br>";
testScope2();
echo "<br><br>";


// ------------------------------------------------------------
echo "<h2>Part 2: String Handling</h2>";

// Exercise 2.1
$text = "Full Stack Development with PHP";

echo "Length: " . strlen($text) . "<br>";
echo "Word Count: " . str_word_count($text) . "<br>";
echo "Reversed: " . strrev($text) . "<br>";
echo "Position of PHP: " . strpos($text, "PHP") . "<br>";
echo "Replace: " . str_replace("PHP", "JavaScript", $text) . "<br><br>";

// Exercise 2.2
$fruits = "apple,banana,grape,orange";
$fruitArray = explode(",", $fruits);

foreach ($fruitArray as $fruit) {
    echo $fruit . "<br>";
}

echo "Imploded: " . implode(" | ", $fruitArray) . "<br><br>";

// Exercise 2.3
$userInput = "<script>alert('hack');</script> Welcome";
$safeInput = htmlspecialchars($userInput);

echo "Safe Output: $safeInput <br><br>";

$raw = "  Hello World  ";
echo "Before Trim: '$raw'<br>";
echo "After Trim: '" . trim($raw) . "'<br><br>";


// ------------------------------------------------------------
echo "<h2>Part 3: File Handling</h2>";

// Exercise 3.1
$file = fopen("note.txt", "w");
fwrite($file, "This is line one.\n");
fwrite($file, "This is line two.\n");
fclose($file);

// Exercise 3.2
$file = fopen("note.txt", "r");
echo "<b>Reading note.txt:</b><br>";
echo nl2br(fread($file, filesize("note.txt")));
fclose($file);
echo "<br>";

// Exercise 3.3
$file = fopen("note.txt", "r");
echo "<b>Line by Line:</b><br>";
while (!feof($file)) {
    echo fgets($file) . "<br>";
}
fclose($file);
echo "<br>";

// Exercise 3.4
$file = fopen("note.txt", "a");
fwrite($file, "Appended via PHP tutorial.\n");
fclose($file);

echo "<b>Updated File Content:</b><br>";
echo nl2br(file_get_contents("note.txt"));
echo "<br><br>";


// ------------------------------------------------------------
echo "<h2>Part 4: Includes & Error Handling</h2>";

// Exercise 4.1 (Simulated inside same file)
echo "<h3>HEADER: Welcome to PHP Tutorial</h3>";
echo "<p>This is the main content between header and footer.</p>";
echo "<p>FOOTER: © 2025 Tutorial Session</p><br>";

// Exercise 4.2
echo "<b>Testing require with die():</b><br>";
// require("config.php") or die("Required file not found. Contact admin.<br><br>");
// (Commented to prevent stopping script)

echo "Simulated missing file handling done.<br><br>";

// Exercise 4.3
try {
    $a = 10;
    $b = 0;
    if ($b == 0) {
        throw new Exception("Cannot divide by zero!");
    }
    echo $a / $b;
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
echo "<br><br>";


// ------------------------------------------------------------
echo "<h2>Bonus: Contact Form Logger</h2>";

$name = "John Doe";
$email = "john@example.com";
$message = "Hello there!";

$name = htmlspecialchars(trim($name));
$email = htmlspecialchars(trim($email));
$message = htmlspecialchars(trim($message));

$record = "$name,$email,$message," . date("Y-m-d H:i:s") . "\n";

file_put_contents("contacts.csv", $record, FILE_APPEND);

echo "<b>Saved into contacts.csv<br><br></b>";

$rows = file("contacts.csv");

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Name</th><th>Email</th><th>Message</th><th>Timestamp</th></tr>";

foreach ($rows as $line) {
    $cols = explode(",", $line);
    echo "<tr>";
    foreach ($cols as $c) {
        echo "<td>$c</td>";
    }
    echo "</tr>";
}
echo "</table>";

?>
