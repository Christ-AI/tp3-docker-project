<?php
$host = "data";
$user = "tpuser";
$pass = "tpPass123";
$db   = "testdb";

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
  die("<h2 style=\"color:red;\">Erreur de connexion MySQL : " . $mysqli->connect_error . "</h2>");
}

$mysqli->query("UPDATE counter SET n = n + 1 WHERE id = 1");
$ctr = $mysqli->query("SELECT n FROM counter WHERE id = 1")->fetch_assoc()["n"];

$name  = "User_$ctr";
$email = "user$ctr@tp.local";

$stmt = $mysqli->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $email);
$stmt->execute();

$users = $mysqli->query("SELECT id, name, email FROM users ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>TP Docker Étape 3 - CRUD</title>
<style>
  body { font-family: Arial; background: #f9f9f9; padding: 30px; color: #333; }
  h1 { color: #0078D4; }
  table { border-collapse: collapse; width: 70%; margin-top: 20px; }
  th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  th { background-color: #0078D4; color: white; }
  .counter { margin-bottom: 10px; font-size: 18px; }
  .btn { background: #0078D4; color: white; padding: 8px 12px; border-radius: 6px; text-decoration: none; }
  .btn:hover { background: #005a9e; }
</style>
</head>
<body>
  <h1>⚙️ Test CRUD - Étape 3 (Compose)</h1>
  <p class="counter">Compteur global : <b><?= $ctr ?></b></p>
  <p><a href="/test.php" class="btn">🔁 Rafraîchir</a> | <a href="/" class="btn">🏠 Retour accueil</a></p>
  <h2>Derniers utilisateurs :</h2>
  <table>
    <tr><th>ID</th><th>Nom</th><th>Email</th></tr>
    <?php while ($row = $users->fetch_assoc()) : ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
<?php $mysqli->close(); ?>