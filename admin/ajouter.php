<?php
require '../Projet/config.php';
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $name = $_POST['name'];
    $date = $_POST['date'];
    $nbplaces = $_POST['nbPlaces'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    if(empty($name) || empty($date) || empty($nbplaces) || empty($price) || empty($location)){
        echo "Fill all the fieldset";
    }else{
        $sql = "INSERT INTO events(title,date_event,nbPlaces,price,location)VALUES(:title,:date_event,:nbPlaces,:price,:location)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'title' => $name,
            'date_event' => $date,
            'nbPlaces' => $nbplaces,
            'price' => $price,
            'location' => $location
        ]);
        echo "<p style='color:green;'>Event added successfully</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="ajouter.css">
</head>
<body>
    <a href="index.php">Return</a>
    <form method="post">
        <label for="">Name</label>
        <input type="text" name="name"><br>
        <label for="">Date</label>
        <input type="date" name="date"><br>
        <label for="">NbPlaces</label>
        <input type="number" name="nbPlaces"><br>
        <label for="">Price</label>
        <input type="number" name="price"><br>
        <label for="">Location</label>
        <input type="text" name="location"><br>
        <button>Add</button>
    </form>
</body>
</html>