<?php
$host = "data";
$user = "tpuser";
$pass = "tpPass123";
$db   = "testdb";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
  die("Connexion échouée: " . $mysqli->connect_error);
}

/* 1) ÉCRITURE : incrémente le compteur et insère un user unique */
$mysqli->query("UPDATE counter SET n = n + 1 WHERE id = 1");

$ctr = $mysqli->query("SELECT n FROM counter WHERE id = 1")->fetch_assoc()["n"];
$name  = "User_$ctr";
$email = "user$ctr@tp.local"; // domaine fictif pour tests (évite example.com)

$stmt = $mysqli->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $email);
$stmt->execute();

/* 2) LECTURE : affiche compteur + users */
$users = $mysqli->query("SELECT id, name, email FROM users ORDER BY id DESC LIMIT 20");

$ip = $_SERVER['REMOTE_ADDR'] ?? 'inconnu';

echo "<h2>Compteur : $ctr</h2>";
echo "<p>Votre IP : $ip</p>";
echo "<h2>Derniers users :</h2>";
while ($row = $users->fetch_assoc()) {
  echo "ID: ".$row["id"]." | ".$row["name"]." | ".$row["email"]."<br>";
}
$mysqli->close();
