<?php
$number = 25;
// Using math functions
echo "Square root of $number is: " . sqrt($number) . "<br>";
echo "Power (5²): " . pow(5, 2) . "<br>";
echo "Absolute value of -10: " . abs(-10) . "<br>";
echo "Ceiling of 4.3: " . ceil(4.3) . "<br>";
echo "Floor of 4.9: " . floor(4.9) . "<br>";
?>
 
<?php
echo "<h3>Using a For Loop:</h3>";
for ($i = 1; $i <= 5; $i++) {
   echo "Number $i<br>";
}
echo "<h3>Using a While Loop:</h3>";
$x = 1;
while ($x <= 3) {
   echo "Count: $x<br>";
   $x++;
}
?>
 
 
<?php
define("SCHOOL_NAME", "TechWorld Institute");
define("PI", 3.1416);
echo "Welcome to " . SCHOOL_NAME . "!<br>";
echo "The value of PI is: " . PI;
?>
 
 
<?php
// Using $_SERVER Superglobal
echo "Current file: " . $_SERVER['PHP_SELF'] . "<br>";
echo "Server name: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Request method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "User agent: " . $_SERVER['HTTP_USER_AGENT'] . "<br>";
?>
 
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $name = $_POST["name"];
   $age = $_POST["age"];
   echo "Hello, $name! You are $age years old.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Simple Form Handling</title>
</head>
<body>
<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
<label>Enter your name:</label><br>
<input type="text" name="name" required><br><br>
<label>Enter your age:</label><br>
<input type="number" name="age" required><br><br>
<input type="submit" value="Submit">
</form>
</body>
</html>