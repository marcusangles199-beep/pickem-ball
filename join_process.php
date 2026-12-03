<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['openplay_id']) || !isset($_POST['slots']))
    die('Access denied');

$uid=$_POST['user_id'];
$oid=$_POST['openplay_id'];
$slots=$_POST['slots'];

$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='player')
    die('Access denied');



$sql2="SELECT o.openplay_id,o.title,o.play_date,o.start_time,o.end_time,
            o.max_slots,o.price_per_slot,c.court_name,v.venue_name
        FROM OPEN_PLAYS AS o
        INNER JOIN COURTS AS c ON o.court_id=c.court_id
        INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
        WHERE o.openplay_id='$oid' AND o.status='open'
        AND o.play_date>=CAST(GETDATE() AS DATE)";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$op=sqlsrv_fetch_array($result2);
if(!$op)
    die('Open play not available');



if($slots=='' || $slots<1)
    die('Invalid number of slots');



$sql3="SELECT reg_id FROM OPENPLAY_REGISTRATIONS WHERE openplay_id='$oid' AND user_id='$uid' AND status='joined'";
$result3=sqlsrv_query($connect,$sql3);
if(!$result3)
    die(print_r(sqlsrv_errors(),true));
$row3=sqlsrv_fetch_array($result3);
if($row3)
    die('You already Joined this open play');



$sql4="SELECT ISNULL(SUM(slots_reserved),0) AS taken
        FROM OPENPLAY_REGISTRATIONS
        WHERE openplay_id='$oid' AND status='joined'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
$t1=sqlsrv_fetch_array($result4);
$left=$op['max_slots']-$t1['taken'];
if($slots>$left)
    die('Not enough slots left');

$total=$slots*$op['price_per_slot'];




$sql5="INSERT INTO OPENPLAY_REGISTRATIONS (openplay_id, user_id, slots_reserved, total_price)
VALUES ('$oid','$uid','$slots','$total')";
$result5=sqlsrv_query($connect,$sql5);
if(!$result5)
    die(print_r(sqlsrv_errors(),true));


$sql6="SELECT MAX (reg_id) AS NEWID from OPENPLAY_REGISTRATIONS WHERE user_id='$uid'";
$result6=sqlsrv_query($connect,$sql6);
if(!$result6) 
    die(print_r(sqlsrv_errors(),true));
$row6=sqlsrv_fetch_array($result6);
$rid=$row6['NEWID'];


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joined Open Play - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>
            <div class="d-flex align-items-center gap-2">
                <form action="dashboard.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">My Dashboard</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white text-center py-3">
                        <h1 class="h3 fw-bold mb-0">You're in!</h1>
                    </div>
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Receipt</h2>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0">
                                <tbody>
                                    <tr>
                                        <th class="table-light w-40">Registration No.</th>
                                        <td><?php echo $rid; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Open Play</th>
                                        <td><?php echo $op['title']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Venue</th>
                                        <td><?php echo $op['venue_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Court</th>
                                        <td><?php echo $op['court_name']; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Date</th>
                                        <td><?php echo $op['play_date']->format('Y-m-d'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Time</th>
                                        <td><?php echo $op['start_time']->format('H:i'); ?> - <?php echo $op['end_time']->format('H:i'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Slots</th>
                                        <td><?php echo $slots; ?></td>
                                    </tr>
                                    <tr>
                                        <th class="table-light">Total</th>
                                        <td class="fw-bold text-success">₱<?php echo number_format($total, 2); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-grid gap-2">
                            <form action="openplays.php" method="POST" class="d-grid m-0">
                                <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                <button type="submit" class="btn btn-primary">Back to Open Plays</button>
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