<?php
session_start();
require 'config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];
    if(empty($email) || empty($password)){
        echo "<p style='color:red;'>Tous les champs sont obligatoire.</p>";
    }else{
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'email' => $email
        ]);
        $user = $stmt->fetchALL(PDO :: FETCH_ASSOC);
        if($user){
            foreach($user as $u){
                if($u['password'] !== $password){
                    echo "<p style='color:red;'>Password incorrect!!</p>";
                }else{
                    $_SESSION['user'] =[
                        'id' => $u['id'],
                        'name' => $u['name'],
                        'email' => $u['email']
                    ];
                    header('Location: index.php');
                    exit;
                }
            }
        }else{
            echo "Email introuvable.";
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
    <link rel="stylesheet" href="loging.css">
</head>
<body>
        <form method="post">
        <h2>Login</h2>
            <label for="email">Email: </label>
            <input type="email" name="email"><br>
            <label for="password">Password: </label>
            <input type="password" name="password"><br>
            <button>Connection</button><br>
            <a href="signup.php">Crée un compte</a>
        </form>
</body>
</html>