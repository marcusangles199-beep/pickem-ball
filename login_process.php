<?php
include 'connect.php';

$email=$_POST['email'];
$password=$_POST['password'];

if($email=='' || $password=='')
    die('Please fill up all fields');

$sql="SELECT user_id, full_name, role FROM USERS WHERE email='$email'
AND password='$password'";
$result=sqlsrv_query($connect,$sql);
if (!$result)
    die(print_r(sqlsrv_errors(), true));
$row=sqlsrv_fetch_array($result);
if(!$row)
    die('Wrong email or password');

$id=$row['user_id'];
$name=$row['full_name'];
$role=$row['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>
            <a href="login.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card shadow-sm text-center">
                    <div class="card-body p-4">
                        <h1 class="h3 fw-bold mb-2">Welcome, <?php echo $name; ?>!</h1>
                        <p class="text-muted mb-4">Where would you like to go next?</p>

                        <div class="d-grid gap-2">
                            <?php if($role=='manager'){ ?>
                                <form action="manager_dashboard.php" method="POST" class="d-grid m-0">
                                    <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                                    <button type="submit" class="btn btn-primary btn-lg">Manager Dashboard</button>
                                </form>
                            <?php } else { ?>
                                <form action="courts.php" method="POST" class="d-grid m-0">
                                    <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                                    <button type="submit" class="btn btn-primary">Browse Courts</button>
                                </form>
                                <form action="openplays.php" method="POST" class="d-grid m-0">
                                    <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                                    <button type="submit" class="btn btn-success">Open Plays</button>
                                </form>
                                <form action="dashboard.php" method="POST" class="d-grid m-0">
                                    <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                                    <button type="submit" class="btn btn-outline-primary">My Dashboard</button>
                                </form>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>