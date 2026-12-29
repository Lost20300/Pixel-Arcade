<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "You are not logged in."
    ]);
    exit();
}

require_once("db_connect.php");

$data = json_decode(file_get_contents("php://input"), true);

$nickname = trim($data['nickname'] ?? '');
$avatar = trim($data['avatar_path'] ?? '');
$dob = trim($data['DOB'] ?? '');

$errors = [];

if ($nickname === '') {
    $errors[] = "Nickname is required.";
}

if ($avatar === '') {
    $errors[] = "Avatar path is required.";
}

if ($dob === '') {
    $errors[] = "Date of birth is required.";
} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
    $errors[] = "Date of birth must be in YYYY-MM-DD format.";
}

if (!empty($errors)) {
    echo json_encode([
        "success" => false,
        "message" => implode(" ", $errors)
    ]);
    exit();
}

try {
    $stm = $pdo->prepare("
        UPDATE users
        SET nickname = :nickname,
            photo = :photo,
            date_of_birth = :dob
        WHERE user_id = :user_id
    ");

    $stm->execute([
        ':nickname' => $nickname,
        ':photo' => $avatar,
        ':dob' => $dob,
        ':user_id' => $_SESSION['user_id']
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Preferences saved successfully.",
        "nickname" => $nickname,
        "avatar_path" => $avatar,
        "DOB" => $dob
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database update failed."
    ]);
}
?>