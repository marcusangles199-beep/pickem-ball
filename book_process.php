<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['court_id']))
    die('Access denied');

$uid=$_POST['user_id'];
$cid=$_POST['court_id'];

$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='player')
    die('Access denied');



$sql2="SELECT c.court_id, c.court_name, c.price_per_hour, c.description,
    v.venue_name, v.city, v.address
    FROM COURTS AS c
    INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
    WHERE c.court_id='$cid' AND c.is_active=1";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$court=sqlsrv_fetch_array($result2);
if(!$court)
    die('Court not available');

$booking_date=$_POST['booking_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];


if($booking_date=='' || $start_time=='' || $end_time=='' )
    die('Please fill in all fields');
if($end_time<=$start_time)
    die('End time must be after start time');
if($booking_date<date('Y-m-d'))
    die('Date cannot be in the past');

$sql3="SELECT booking_id FROM COURT_BOOKINGS
    WHERE court_id='$cid' AND booking_date='$booking_date' AND status='confirmed'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result3=sqlsrv_query($connect,$sql3);
if(!$result3)
    die(print_r(sqlsrv_errors(),true));
$row3=sqlsrv_fetch_array($result3);
if($row3)
    die('That time is already booked');

$sql4="SELECT block_id FROM BLOCKED_SLOTS
    WHERE court_id='$cid' AND block_date='$booking_date'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
$row4=sqlsrv_fetch_array($result4);
if($row4)
    die('Already Blocked time');

$sql5="SELECT openplay_id FROM OPEN_PLAYS
    WHERE court_id='$cid' AND play_date='$booking_date' AND status='open'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result5=sqlsrv_query($connect,$sql5);
if(!$result5)
    die(print_r(sqlsrv_errors(),true));
$row5=sqlsrv_fetch_array($result5);
if($row5)
    die('An open play is scheduled at that time');



$start_hour=substr($start_time,0,2);
$end_hour=substr($end_time,0,2);
$hours=$end_hour-$start_hour;
$total=$hours*$court['price_per_hour'];



$sql6="INSERT INTO COURT_BOOKINGS (court_id, user_id, booking_date, start_time, end_time, total_price)
VALUES ('$cid','$uid','$booking_date','$start_time','$end_time','$total')";
$result6=sqlsrv_query($connect,$sql6);
if(!$result6)
    die(print_r(sqlsrv_errors(),true));


$sql7="SELECT MAX (booking_id) AS NEWID FROM COURT_BOOKINGS WHERE user_id='$uid'";
$result7=sqlsrv_query($connect,$sql7);
$row7=sqlsrv_fetch_array($result7);
if(!$result7) 
    die(print_r(sqlsrv_errors(),true));
$bid=$row7['NEWID'];

?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - Pickleball Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold"><?php echo $SITE_NAME; ?></span>
            <div class="d-flex align-items-center gap-2">
        
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h1 class="h3 fw-bold mb-0">Booking Confirmed</h1>
                    </div>
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Receipt</h2>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th class="table-light">Booking No.</th>
                                        <td><?php echo $bid; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Venue</th>
                                        <td><?php echo $court['venue_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Court</th>
                                        <td><?php echo $court['court_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Date</th>
                                        <td><?php echo $booking_date; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Time</th>
                                        <td><?php echo $start_time; ?> - <?php echo $end_time; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Total</th>
                                        <td class="fw-bold text-success">₱<?php echo number_format($total, 2); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-grid gap-2">
                            <form action="courts.php" method="POST" class="d-grid m-0">
                                <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                <button type="submit" class="btn btn-primary">Back to Courts</button>
                            </form>
                            <form action="dashboard.php" method="POST" class="d-grid m-0">
                                <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                <button type="submit" class="btn btn-outline-secondary">Go to My Dashboard</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>