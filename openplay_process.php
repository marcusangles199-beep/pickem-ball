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


$court_id=$_POST['court_id'];
$title=$_POST['title'];
$play_date=$_POST['play_date'];
$start_time=$_POST['start_time'];
$end_time=$_POST['end_time'];
$max_slots=$_POST['max_slots'];
$price=$_POST['price_per_slot'];
$skill=$_POST['skill_level'];
$description=$_POST['description'];


$sql2="SELECT c.court_id FROM COURTS c 
    INNER JOIN VENUES v ON c.venue_id = v.venue_id
    WHERE c.court_id='$court_id' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$row2=sqlsrv_fetch_array($result2);
if (!$row2)
    die('Access Denied');


if($title=='' || $play_date=='' || $start_time=='' || $end_time=='')
    die('Please fill in all fields');
if($play_date<date('Y-m-d'))
    die('Date cannot be in the past');
if($end_time<=$start_time)
    die('End time must be after start time');
if($max_slots<1)
    die('Invalid slots');
if($price<0)
    die('Invalid price');


$sql3="SELECT openplay_id FROM OPEN_PLAYS
    WHERE court_id='$court_id' AND play_date='$play_date' AND status='open'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result3=sqlsrv_query($connect,$sql3);
if(!$result3)
    die(print_r(sqlsrv_errors(),true));
$row3=sqlsrv_fetch_array($result3);
if ($row3)
    die('Court already used at that time');

$sql6="SELECT booking_id FROM COURT_BOOKINGS
    WHERE court_id='$court_id' AND booking_date='$play_date' AND status='confirmed'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result6=sqlsrv_query($connect,$sql6);
if(!$result6)
    die(print_r(sqlsrv_errors(),true));
$row6=sqlsrv_fetch_array($result6);
if($row6)
    die('A court booking already exists at that time');

$sql7="SELECT block_id FROM BLOCKED_SLOTS
    WHERE court_id='$court_id' AND block_date='$play_date'
    AND start_time < '$end_time' AND end_time > '$start_time'";
$result7=sqlsrv_query($connect,$sql7);
if(!$result7)
    die(print_r(sqlsrv_errors(),true));
$row7=sqlsrv_fetch_array($result7);
if($row7)
    die('The venue has blocked that time');

$image_path='';
if($_FILES['openplay_photo']['name']!=''){
    $destination="uploads/";
    $filename=basename($_FILES['openplay_photo']['name']);
    $targetfilepath=$destination.$filename;
    $allowfile=array('jpg','jpeg','png');
    $filetype=pathinfo($targetfilepath, PATHINFO_EXTENSION);

    if(in_array(strtolower($filetype),$allowfile)){
        $finalfolder=move_uploaded_file($_FILES['openplay_photo']['tmp_name'],$targetfilepath);
        if($finalfolder)
            $image_path=$targetfilepath;
    }
}


$sql5="INSERT INTO OPEN_PLAYS (court_id, title, play_date, start_time, end_time, max_slots, price_per_slot, skill_level, description,image_path)
VALUES ('$court_id','$title','$play_date','$start_time','$end_time','$max_slots','$price','$skill','$description','$image_path')";
$result5=sqlsrv_query($connect,$sql5);
if(!$result5)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Play Created - Pick'em Ball</title>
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
                        <span class="badge text-bg-success mb-3">Created</span>
                        <h1 class="h3 fw-bold mb-2">Open play created successfully</h1>
                        <p class="text-muted small mb-4">
                            <strong><?php echo $title; ?></strong> has been scheduled for <?php echo $play_date; ?>.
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