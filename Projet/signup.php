<?php
session_start();
require 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
        <form method="post">
            <h2>Connexion</h2>
            <label for="nom">Nom: </label>
            <input type="text" name="name"><br>
            <label for="email">Email: </label>
            <input type="email" name="email"><br>
            <label for="password">Password: </label>
            <input type="password" name="password"><br>
            <label for="confirm">Confirm P:</label>
            <input type="password" name="confirm"><br>
            <button>Ok</button>
        </form>
    <?php
        $erreurs = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $confirm =$_POST['confirm'];
            if(empty($name) || empty($email) || empty($password) || empty($confirm)){
                echo "<p style='color:red;'>Tous les champs sont obligatoire.</p>";
            }else{
                if(strlen($password)<8){
                    $erreurs[] = "Password doit contient 8 caractéres.";
                }
                if(!preg_match("/[0-9]/",$password)){
                    $erreurs[] = "Password doit contient au moins un chiffre.";
                }
                if(!preg_match("/[A-Z]/",$password)){
                    $erreurs[] = "Password doit contient au moins une majuscule.";
                }
                if($password !== $confirm){
                    $erreurs[] = "Password ne correspondent pas";
                }
                if(empty($erreurs)){
                    $sql = "INSERT INTO users(name, email, password) VALUES(:name, :email, :password)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        'name' => $name,
                        'email' => $email,
                        'password' => $password
                    ]);
                    header('Location: login.php');
                    exit;
                }
                foreach($erreurs as $erreur){
                    echo "<p style='color:red;'>".$erreur."</p>";
                }
            }
        }
    ?>
</body>
</html>