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

$sql2="SELECT o.openplay_id, o.court_id FROM OPEN_PLAYS o
    INNER JOIN COURTS c ON o.court_id = c.court_id
    INNER JOIN VENUES v ON c.venue_id = v.venue_id
    WHERE o.openplay_id='$oid' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$op=sqlsrv_fetch_array($result2);
if(!$op)
    die('Access Denied');
$court_id=$op['court_id'];


$title=$_POST['title'];
$play_date=$_POST['play_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];
$max_slots=$_POST['max_slots'];
$price=$_POST['price_per_slot'];
$skill=$_POST['skill_level'];
$description=$_POST['description'];
$status=$_POST['status'];


if($title=='' || $play_date=='' || $start_time=='' || $end_time=='')
    die('Please fill in all fields');
if($end_time<=$start_time)
    die('End time must be after start time');
if($max_slots<1)
    die('Invalid slots');
if($price<0)
    die('Invalid price');
if($status=='open' && $play_date<date('Y-m-d'))
    die('Date cannot be in the past');


$sql6 = "SELECT ISNULL(SUM(slots_reserved), 0) AS taken
    FROM OPENPLAY_REGISTRATIONS
    WHERE openplay_id='$oid' AND status='joined'";
$result6 = sqlsrv_query($connect, $sql6);
if (!$result6)
    die(print_r(sqlsrv_errors(), true));
$row6 = sqlsrv_fetch_array($result6);
$taken = $row6['taken'];
if($max_slots < $taken)
    die('Max slots cannot be lower than players already joined ('.$taken.')');


if($status=='open'){
    $sql3="SELECT openplay_id FROM OPEN_PLAYS
        WHERE court_id='$court_id' AND play_date='$play_date' AND status='open'
        AND start_time < '$end_time' AND end_time > '$start_time'
        AND openplay_id<>'$oid'";
    $result3=sqlsrv_query($connect,$sql3);
    if(!$result3)
        die(print_r(sqlsrv_errors(),true));
    $row3=sqlsrv_fetch_array($result3);
    if($row3)
        die('Court already used at that time');


    $sql_booking = "SELECT booking_id FROM COURT_BOOKINGS
        WHERE court_id='$court_id' AND booking_date='$play_date' AND status='confirmed'
        AND start_time < '$end_time' AND end_time > '$start_time'";
    $result_booking = sqlsrv_query($connect, $sql_booking);
    if (!$result_booking)
        die(print_r(sqlsrv_errors(), true));
    $row_booking = sqlsrv_fetch_array($result_booking);
    if ($row_booking)
        die('A court booking already exists at that time');


    $sql_block = "SELECT block_id FROM BLOCKED_SLOTS
        WHERE court_id='$court_id' AND block_date='$play_date'
        AND start_time < '$end_time' AND end_time > '$start_time'";
    $result_block = sqlsrv_query($connect, $sql_block);
    if (!$result_block)
        die(print_r(sqlsrv_errors(), true));
    $row_block = sqlsrv_fetch_array($result_block);
    if ($row_block)
        die('The venue has blocked that time');
}

$sql4="UPDATE OPEN_PLAYS
    SET title='$title', play_date='$play_date', start_time='$start_time',
        end_time='$end_time', max_slots='$max_slots', price_per_slot='$price',
        skill_level='$skill', description='$description', status='$status'
    WHERE openplay_id='$oid'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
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
                        <span class="badge text-bg-success mb-3">Updated</span>
                        <h1 class="h3 fw-bold mb-2">Open play updated successfully</h1>
                        <p class="text-muted small mb-4">
                            <strong><?php echo $title; ?></strong> has been saved with your latest changes.
                        </p>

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