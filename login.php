<?php
session_start();
    require_once("db_connect.php");
    $email ="";
    $error = "";
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $email = $_POST['email'];
        $password = $_POST['password'];
        if(empty($email)){
            $error = "emial is requied";
        }
        elseif(empty($password)){
            $error = "password is requied";
        }
        elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Email invalide";
        }
        else{
        $stm = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stm->execute([':email'=> $email]);
        $user = $stm->fetch();
        if($user && password_verify($password, $user['password_hash'])){
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['nickname'] = $user['nickname'];
                   header("Location: dashboard.php");
        exit();
        } 
        
        else {
        $error = "Email or password incorrect";
        }

        }
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Web Gaming Center - Login</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&amp;display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="css/combined-style.css"/>
</head>
<body>
    <div class="login-background">
    <img src="images/background2.png" alt="BG">
    <img src="images/background2.png" alt="BG" class="flipped">
    
    <img src="images/background2.png" alt="BG">
    <img src="images/background2.png" alt="BG" class="flipped">
</div>
    <div class="main-container">
        <div class="pixel-box">
            <h2>LOGIN</h2>
            
            <form action="login.php" method="POST">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" required="required" />

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required="required" />
                <?php if(!empty($error)): ?>
                    <p style="color:red;"><?= $error ?></p>
                <?php endif; ?>
                <button type="submit">ENTER GAME</button>
            </form>

            <p class="small-text">
                New player? <a href="signup.php">CREATE ACCOUNT</a>
            </p>
            <p class="small-text">
                <a href="">FORGOT PASSWORD</a>
            </p>
        </div>
    </div>
    <script src="js/validation.js"></script>
</body>
</html>
