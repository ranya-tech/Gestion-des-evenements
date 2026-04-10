<?php
session_start();
require 'config.php';
if(isset($_SESSION['user'])){
    $user = $_SESSION['user'];
    echo "<a href='profil.php'>" .$user['name']. "</a><br>";
}else{
    header('Location: index.php');
    exit;
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM events WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $id
    ]);
    $event = $stmt->fetch(PDO :: FETCH_ASSOC);
    $nbPlaces = $event['nbPlaces'];
//Total de reservation where id = event_id
    $reservation = "SELECT COUNT(*) as nbPerson FROM reservations WHERE event_id = :id";
    $stmt = $pdo->prepare($reservation);
    $stmt->execute([
        'id' => $id
    ]);
//making the numbre of the persons that make reservation['nbPerson] in an variable;
    $nbPerson = $stmt->fetch()['nbPerson'];
}
//the places left
$check = $nbPlaces - $nbPerson;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $eventid = $_POST['eventid'];
    if($check >0){
        if(isset($_SESSION['user'])){
            $user = $_SESSION['user'];
            $query = "INSERT INTO reservations(user_id, event_id) VALUES(:user_id, :event_id)";
            $stm = $pdo->prepare($query);
            $stm->execute([
                'user_id' => $user['id'],
                'event_id' => $eventid
            ]);
            echo "<p class='msg'>Reservation done</p>";
            $check--; 
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="booking.css">
</head>
<body>
    <a href='index.php'>Retourn</a>
<?php
        echo "<div class='card'>";
        echo "<h3>".$event['title']."</h3>";
        echo "<p>Date: ".$event['date_event']."</p>";
        echo "<p>Prix: ".$event['price']."</p>";
        echo "<p>Lieu: ".$event['location']."</p>";
        echo "</div>";
    if($check > 0){
        echo "<form method='post'>
                <input type='hidden' name='eventid' value='".$event['id']."'>
                <button>Confirmation</button>
            </form>";
    }else{
        echo "<button class='soldout'>Sold out</button>";
    }
?>
</body>
</html>