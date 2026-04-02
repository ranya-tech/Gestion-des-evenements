<?php
require 'config.php';
$sql = "SELECT * FROM events";
$stmt = $pdo->query($sql);
$events = $stmt->fetchAll(PDO :: FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="login.php">Connecter</a>
    <div id='container'>
    <?php
        foreach($events as $event){
            echo "<div class='card'>
                <h4>".$event['title']."</h4>
                <p>" .$event['date_event']."</p>
                <form method='post'>
                    <input type='hidden' name='eventid' value='".$event['id']."'>
                    <button>Réserver</button>
                </form></div>";
        }
    ?>
    </div>
</body>
</html>