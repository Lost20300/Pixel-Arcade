<?php
require_once("db_connect.php");

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
$email = "";
$nickname = "";
$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = test_input($_POST['email']);
    $nickname = test_input($_POST['nickname']);
    // Passwords stay as typed: login.php checks what the player typed, not a cleaned copy
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($email)){
        $error = "email requied";
    }
    else if(empty($nickname)){
        $error = "nickname requied";
    }

    else if(empty($password)){
        $error = "password requied";
    }
    else if($password !== $confirm_password){
        $error = "password doesnt match";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Email invalide";
    }
    else{
        $hashed =password_hash($password, PASSWORD_DEFAULT);
        $stm = $pdo->prepare("INSERT INTO users (email,nickname,password_hash, date_of_birth, photo) VALUES (:email,:nickname,:password_hash,NULL,NULL)");
        $stm->execute([':email'=> $email,
        ':nickname' => $nickname,
        ':password_hash'=> $hashed,]);
        header("Location: login.php");
        exit();


    }

}
 
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Web Gaming Center - Sign Up</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&amp;display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="css/combined-style.css"/>
</head>
<body>

    <div class="signup-background">
    <img src="images/bg.png" alt="BG">
    <img src="images/bg.png" alt="BG" class="flipped">
    
    <img src="images/bg.png" alt="BG">
    <img src="images/bg.png" alt="BG" class="flipped">
</div>
    

    <div class="main-container">
        
        <div class="pixel-box">
            <h2>NEW PLAYER</h2>
            
            <form action="signup.php" method="post">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" required="required" />

                <label for="nickname">Nickname</label>
                <input type="text" id="nickname" name="nickname" required="required" />

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required="required" />

                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required="required" />
            <?php if(!empty($error)): ?>
                <p style="color:red;"><?= $error ?></p>
            <?php endif; ?>
                <button type="submit">START GAME</button>
            </form>

            <p class="small-text">
                Already have an account? <a href="login.php">LOGIN HERE</a>
            </p>
        </div>

    </div>
    <script src="js/validation.js"></script>
</body>
</html>