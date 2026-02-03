
<?php
$servername = "localhost";
$username = "np03cy4a240002";
$password = "58i6GPLIKH";
$dbname = "np03cy4a240002";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // setting the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  // echo "Connected successfully";
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}

?>

