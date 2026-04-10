<?php
require '../Projet/config.php';
$sql = "SELECT * FROM events ORDER BY date_event DESC";
$stmt = $pdo->query($sql);
$events = $stmt->fetchAll(PDO:: FETCH_ASSOC);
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
    <a href="ajouter.php">Add an events</a>
    <form method="get">
        <input type="text" name="search" placeholder="Search">
        <button>Search</button>
    </form>
    <h2>Events</h2>
    <table border='1'>
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>NbPlaces</th>
            <th>Price</th>
            <th>Location</th>
            <th>Nb_réservation</th>
        </tr>
        <?php
            if(isset($_GET['search']) && !empty($_GET['search'])){
                $search = $_GET['search'];
                $sql = "SELECT * FROM events WHERE title LIKE :search";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'search' => "%$search%"
                ]);
                $events = $stmt->fetchAll(PDO :: FETCH_ASSOC);
            }
            $sql = "SELECT COUNT(*) as nbreserve FROM reservations WHERE event_id = :id";
            $stmt = $pdo->prepare($sql);
            foreach($events as $event){
                $stmt->execute([
                    'id' => $event['id']
                ]) ;
                $nbresv = $stmt->fetch()['nbreserve'];
                echo "<tr>";
                echo "<td>" . $event['title'] . "</td>";
                echo "<td>" . $event['date_event'] . "</td>";
                echo "<td>" . $event['nbPlaces'] . "</td>";
                echo "<td>" . $event['price'] . "</td>";
                echo "<td>" . $event['location'] . "</td>";
                if($event['nbPlaces'] == $nbresv){
                    echo "<td>" . $nbresv . " <button class='soldout'>Sold out</button></td>";
                }else{
                    echo "<td>" . $nbresv . "</td>";
                }
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>