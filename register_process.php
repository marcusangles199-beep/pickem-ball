<?php
include 'connect.php';
include 'config.php';

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

$skill = '';
if (isset($_POST['skill_level']))
    $skill = $_POST['skill_level'];

if ($full_name == '' || $email == '' || $password == '')
    die('Please fill in all fields');

if ($password != $confirm)
    die('Passwords do not match');

$sql = "SELECT user_id FROM USERS WHERE email='$email'";
$result = sqlsrv_query($connect, $sql);
if (!$result)
    die(print_r(sqlsrv_errors(), true));
$row = sqlsrv_fetch_array($result);
if ($row)
    die('Email already used');

$avatar_path = '';
if ($_FILES['avatar']['name'] != '') {
    $destination = "uploads/";
    $filename = basename($_FILES['avatar']['name']);
    $targetfilepath = $destination . $filename;
    $allowfile = array('jpg', 'jpeg', 'png');
    $filetype = pathinfo($targetfilepath, PATHINFO_EXTENSION);

    if (in_array(strtolower($filetype), $allowfile)) {
        $finalfolder = move_uploaded_file($_FILES['avatar']['tmp_name'], $targetfilepath);
        if ($finalfolder)
            $avatar_path = $targetfilepath;
    }
}

$sql2 = "INSERT INTO USERS (full_name, email, password, role, avatar_path, skill_level)
VALUES ('$full_name', '$email', '$password', 'player', '$avatar_path', '$skill')";
$result2 = sqlsrv_query($connect, $sql2);

if ($result2) {
    header("Location: login.php");
    exit;
} else {
    die(print_r(sqlsrv_errors(), true));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - <?php echo $SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>