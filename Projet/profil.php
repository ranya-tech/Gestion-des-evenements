<?php
session_start();
require 'config.php';
$user = $_SESSION['user'];
$sql = "SELECT events.*, reservations.*, users.name FROM events INNER JOIN reservations 
ON events.id = reservations.event_id INNER JOIN users ON users.id = reservations.user_id 
WHERE reservations.user_id = :user_id";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'user_id' => $user['id'],
]);
$reservations = $stmt->fetchAll(PDO :: FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="profil.css">
</head>
<body>
    <a href="index.php">Return</a>
    <a href="logout.php">Déconnexion</a><br>
    
    <?php
        echo "<div class='name'><h2>Info personel</h2><br>";
        echo "<p>Name: " . ucwords($user['name']) . "</p><br>";
        echo "<p>email: " . $user['email'] . "</p><br>";
        echo "</div>";
        foreach($reservations as $reserv){
            echo "<div class='reserve'>
                <h4>".$reserv['title']."</h4>
                <p> Date: " .$reserv['date_event']."</p>
            </div>";
        }
    ?>
</body>
</html>