<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "kisprojekt";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Kapcsolódási hiba: " . $conn->connect_error);

$nev = $_POST['nev'];
$loginnev = $_POST['loginnev'];
$jelszo = password_hash($_POST['jelszo'], PASSWORD_DEFAULT);
$szerepkor = $_POST['szerepkor'];
$auto = isset($_POST['auto']) ? $_POST['auto'] : 0;
$pc = isset($_POST['pc']) ? $_POST['pc'] : 0;
$mobil = $_POST['mobil'];
$email = $_POST['email'];

$sql = "INSERT INTO reg (nev, loginnev, jelszo, szerepkor, auto, pc, mobil, email)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssii ss", $nev, $loginnev, $jelszo, $szerepkor, $auto, $pc, $mobil, $email);

if ($stmt->execute()) {
  echo "<h3>Sikeres regisztráció!</h3>";
} else {
  echo "Hiba történt: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
