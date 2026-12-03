<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['openplay_id']))
    die('Access denied');

$uid=$_POST['user_id'];
$oid=$_POST['openplay_id'];


$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='manager')
    die('Access denied');


$sql2="SELECT o.openplay_id FROM OPEN_PLAYS o
    INNER JOIN COURTS c ON o.court_id = c.court_id
    INNER JOIN VENUES v ON c.venue_id = v.venue_id
    WHERE o.openplay_id='$oid' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$row2=sqlsrv_fetch_array($result2);
if (!$row2)
    die('Access Denied');


$sql4="SELECT COUNT (reg_id) AS total FROM OPENPLAY_REGISTRATIONS
    WHERE openplay_id='$oid'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
$row4=sqlsrv_fetch_array($result4);
$count=$row4['total'];

if($count==0){
    $sql3="DELETE FROM OPEN_PLAYS WHERE openplay_id='$oid'";
    $result3=sqlsrv_query($connect,$sql3);
    if(!$result3)
        die(print_r(sqlsrv_errors(),true));
    $message='Open play deleted';
} else {
    $sql5="UPDATE OPEN_PLAYS SET status='cancelled' WHERE openplay_id='$oid'";
    $result5=sqlsrv_query($connect,$sql5);
    if(!$result5)
        die(print_r(sqlsrv_errors(),true));
    $message='Open play cannot be deleted (players had already joined)';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Play Updated - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>
        </div>
    </nav>

    <div class="container my-auto py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm text-center">
                    <div class="card-body p-4">
                        <span class="badge <?php echo ($count == 0) ? 'text-bg-primary' : 'text-bg-secondary'; ?> mb-3">
                            <?php echo ($count == 0) ? 'Deleted' : 'Cancelled'; ?>
                        </span>
                        <h1 class="h3 fw-bold mb-2"><?php echo $message; ?></h1>
                        <p class="text-muted small mb-4">Your open play listings have been updated.</p>

                        <form action="manage_openplays.php" method="POST" class="d-grid">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-primary">Back to Manage Open Plays</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>