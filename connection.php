<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "slms_db";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
  die("Connection Failed: " . $conn->connect_error);
}
//  else {
//   echo "Database Connection Successfully";
// }
?>
