
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "exploreera";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("DB connect error: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>
