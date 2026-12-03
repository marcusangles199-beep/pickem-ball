<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['type']) || !isset($_POST['id']))
    die('Access denied');

$uid=$_POST['user_id'];
$type=$_POST['type'];
$id=$_POST['id'];


$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='player')
    die('Access denied');


if($type=='booking'){
    $sql2="SELECT booking_id FROM COURT_BOOKINGS
            WHERE booking_id='$id' AND user_id='$uid' AND status='confirmed'
            AND booking_date>=CAST(GETDATE() AS DATE)";
    $result2=sqlsrv_query($connect,$sql2);
    if(!$result2)
        die(print_r(sqlsrv_errors(),true));
    $row2=sqlsrv_fetch_array($result2);
    if(!$row2)
        die('Booking cannot be cancelled');

    $sql3="UPDATE COURT_BOOKINGS SET status='cancelled' WHERE booking_id='$id'";
    $result3=sqlsrv_query($connect,$sql3);
    if(!$result3)
        die(print_r(sqlsrv_errors(),true));

    $message='Booking cancelled';


} elseif($type=='openplay'){
    $sql4="SELECT r.reg_id FROM OPENPLAY_REGISTRATIONS AS r
            INNER JOIN OPEN_PLAYS AS o ON r.openplay_id = o.openplay_id
            WHERE r.reg_id='$id' AND r.user_id='$uid' AND r.status='joined'
            AND o.play_date>=CAST(GETDATE() AS DATE)";
    $result4=sqlsrv_query($connect,$sql4);
    if(!$result4)
        die(print_r(sqlsrv_errors(),true));
    $row4=sqlsrv_fetch_array($result4);
    if(!$row4)
        die('Registration cannot be cancelled');

    $sql5="UPDATE OPENPLAY_REGISTRATIONS SET status='cancelled' WHERE reg_id='$id'";
    $result5=sqlsrv_query($connect,$sql5);
    if(!$result5)
        die(print_r(sqlsrv_errors(),true));

    $message='You left the open play';

} else {
    die('Invalid request');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled - Pickleball Hub</title>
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
                        <span class="badge text-bg-primary mb-3">Updated</span>
                        <h1 class="h3 fw-bold mb-2"><?php echo $message; ?></h1>
                        <p class="text-muted small mb-4">Your schedule has been updated.</p>

                        <form action="dashboard.php" method="POST" class="d-grid">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-primary">Back to Dashboard</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>