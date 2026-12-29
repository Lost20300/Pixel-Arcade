<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once("db_connect.php");

/* Keep delete as normal POST if you want */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $stm = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
    $stm->execute([':user_id' => $_SESSION['user_id']]);
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$stm = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
$stm->execute([':user_id' => $_SESSION['user_id']]);
$user = $stm->fetch();

$photoPath = !empty($user['photo']) ? $user['photo'] : 'images/alien_avatar.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Web Gaming Center - User Info Page</title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="css/combined-style.css" />
</head>

<body class="userinfo-body">
    <div class="bg-img">
        <img src="images/od.png" alt="BG" />
        <img src="images/od.png" alt="BG" class="flipped" />
        <img src="images/od.png" alt="BG" />
        <img src="images/od.png" alt="BG" class="flipped" />
    </div>

    <header class="main-header">
        <div class="logo">PIXEL ARCADE</div>
        <nav>
            <ul>
                <li><a href="dashboard.php">DASHBOARD</a></li>
                <li><a href="userinfo.php" class="active">USER INFO</a></li>
                <li><a href="userhistory.php">GAME HISTORY</a></li>
                <li><a href="logout.php" class="sign-out">SIGN OUT</a></li>
            </ul>
        </nav>
    </header>

    <div class="main-container">
        <div class="pixel-box">
            <h2>USER INFO</h2>

            <div id="ajaxMessage"></div>

            <div class="profile-circle">
                <img src="<?= htmlspecialchars($photoPath) ?>" alt="Profile" id="profile-display" />
            </div>

            <p>Nickname: <span id="nicknameDisplay"><?= htmlspecialchars($user['nickname']) ?></span></p>
            <p>Avatar Path: <span id="avatarDisplay"><?= htmlspecialchars($user['photo']) ?></span></p>
            <p>Date of Birth: <span id="dobDisplay"><?= htmlspecialchars($user['date_of_birth']) ?></span></p>

            <label for="profilephoto" class="upload-btn">Upload Photo</label>
            <input type="file" id="profilephoto" name="profilephoto" accept="image/*" style="display: none;" />

            <!-- Save form uses AJAX -->
            <form id="userInfoForm" class="user-info-form">
                <label for="nickname">Nickname</label>
                <input
                    type="text"
                    id="nickname"
                    name="nickname"
                    value="<?= htmlspecialchars($user['nickname']) ?>"
                    required="required"
                />

                <label for="avatar_path">Avatar Path</label>
                <input
                    type="text"
                    id="avatar_path"
                    name="avatar_path"
                    placeholder="images/avatar.png"
                    value="<?= htmlspecialchars($user['photo']) ?>"
                    required="required"
                />

                <label for="DOB">Date of Birth</label>
                <input
                    type="date"
                    id="DOB"
                    name="DOB"
                    value="<?= htmlspecialchars($user['date_of_birth']) ?>"
                    required="required"
                />

                <div class="button-group">
                    <button type="submit" id="saveBtn">Save</button>
                </div>
            </form>

            <!-- Delete stays separate -->
            <form action="userinfo.php" method="post" class="user-info-form">
                <div class="button-group">
                    <button type="submit" name="action" value="delete" class="delete-btn">Delete Account</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/validation.js"></script>
    <script src="js/userinfo.js"></script>
</body>
</html>