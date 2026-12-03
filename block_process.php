<?php
include 'connect.php';


if(!isset($_POST['user_id']))
    die('Access denied');

$uid=$_POST['user_id'];


$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='manager')
    die('Access denied');

// 3. Read the form values
$court_id=$_POST['court_id'];
$block_date=$_POST['block_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];
$reason=$_POST['reason'];

$sql2="SELECT c.court_id FROM COURTS AS c
    INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
    WHERE c.court_id='$court_id' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$row2=sqlsrv_fetch_array($result2);
if(!$row2)
    die('Access Denied');


if($block_date=='' || $start_time=='' || $end_time=='')
    die('Fill all the fields');
if($end_time<=$start_time)
    die('End time must be later than Start time');
if($block_date<date('Y-m-d'))
    die('Date cannot be in the past');

$sql3="SELECT block_id FROM BLOCKED_SLOTS
    WHERE court_id='$court_id' AND block_date='$block_date'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result3=sqlsrv_query($connect,$sql3);
if(!$result3)
    die(print_r(sqlsrv_errors(),true));
$row3=sqlsrv_fetch_array($result3);
if($row3)
    die('That time is already blocked');


$sql6 = "SELECT booking_id FROM COURT_BOOKINGS
    WHERE court_id='$court_id' AND booking_date='$block_date' AND status='confirmed'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result6= sqlsrv_query($connect, $sql6);
if (!$result6)
    die(print_r(sqlsrv_errors(), true));
$row6 = sqlsrv_fetch_array($result6);
if ($row6)
    die('A confirmed court booking already exists at that time');


$sql4="SELECT openplay_id FROM OPEN_PLAYS
    WHERE court_id='$court_id' AND play_date='$block_date' AND status='open'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
$row4=sqlsrv_fetch_array($result4);
if($row4)
    die('An open play is scheduled then. Cancel it first.');

$sql5="INSERT INTO BLOCKED_SLOTS (court_id, block_date, start_time, end_time, reason)
VALUES ('$court_id','$block_date','$start_time','$end_time','$reason')";
$result5=sqlsrv_query($connect,$sql5);
if(!$result5)
    die(print_r(sqlsrv_errors(),true));
?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slot Blocked - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand fw-bold"><?php echo $SITE_NAME; ?></span>
        </div>
    </nav>

    <div class="container my-auto py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm text-center">
                    <div class="card-body p-4">
                        <span class="badge text-bg-primary mb-3">Blocked</span>
                        <h1 class="h3 fw-bold mb-2">Slot blocked successfully</h1>
                        <p class="text-muted small mb-4">
                            Blocked on <strong><?php echo $block_date; ?></strong> (<?php echo $start_time; ?> - <?php echo $end_time; ?>).
                        </p>

                        <form action="block_slots.php" method="POST" class="d-grid">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-primary">Back to Block Slots</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>