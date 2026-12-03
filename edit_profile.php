<?php
include 'connect.php';


if(!isset($_POST['user_id']))
    die('Access denied');

$uid=$_POST['user_id'];

$sql="SELECT role, full_name, avatar_path, skill_level FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$me=sqlsrv_fetch_array($result);
if(!$me || $me['role']!='player')
    die('Access denied');


$message='';
if(isset($_POST['save'])){
    
    $full_name=$_POST['full_name'];
    $skill=$_POST['skill_level'];

    if($full_name=='')
        die('Name cannot be empty');

    $sql2="UPDATE USERS SET full_name='$full_name', skill_level='$skill'
        WHERE user_id='$uid'";
    $result2=sqlsrv_query($connect,$sql2);
    if(!$result2)
        die(print_r(sqlsrv_errors(),true));

    $me['full_name']=$full_name;
    $me['skill_level']=$skill;
    $message='Profile updated';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">
    <div class="container py-4">
        <h1 class="fw-bold mb-3">Edit Profile</h1>

        <?php if($message!=''){ ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php } ?>

        <form action="edit_profile.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">

            <div class="mb-3">
                <label for="full_name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="full_name" name="full_name"
                       required maxlength="100" value="<?php echo $me['full_name']; ?>">
            </div>

            <div class="mb-3">
                <label for="skill_level" class="form-label">Skill Level</label>
                <select class="form-select" id="skill_level" name="skill_level">
                    <option value="Beginner" <?php if($me['skill_level']=='Beginner') echo 'selected'; ?>>Beginner</option>
                    <option value="Intermediate" <?php if($me['skill_level']=='Intermediate') echo 'selected'; ?>>Intermediate</option>
                    <option value="Advanced" <?php if($me['skill_level']=='Advanced') echo 'selected'; ?>>Advanced</option>
                </select>
            </div>

            <button type="submit" name="save" class="btn btn-primary">Save Changes</button>
        </form>

        <br>
        <form action="dashboard.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
            <button type="submit" class="btn btn-outline-secondary">Back to Dashboard</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>