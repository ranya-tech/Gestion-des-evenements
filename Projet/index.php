<?php
session_start();
require 'config.php';
$sql = "SELECT * FROM events";
$stmt = $pdo->query($sql);
$events = $stmt->fetchAll(PDO :: FETCH_ASSOC);
if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
    echo "<a href='profil.php'>" .$user['name'] . "</a>";
}else{
    echo "<a href='login.php'>Connecter</a>";
}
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
    <div id='container'>
    <?php
        foreach($events as $event){
            echo "<div class='card'>
                <h4>".$event['title']."</h4>
                <p> Date: " .$event['date_event']."</p>
                <form method='post'>
                    <input type='hidden' name='id' value='".$event['id']."'>
                    <button>Réserver</button>
                </form></div>";
        }
    ?>
    </div>
</body>
</html>
<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $eventid = $_POST['id'];
    if(!isset($_SESSION['user'])){
        header('Location: login.php');
        exit;
    }else{
        $user = $_SESSION['user'];
        header('Location: booking.php?id='. $eventid .'');
        exit;
    }
}
?>