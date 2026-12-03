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

$sql3="SELECT booking_date, start_time, end_time FROM COURT_BOOKINGS
    WHERE court_id='$cid' AND status='confirmed' AND booking_date>=CAST(GETDATE() AS DATE)
    ORDER BY booking_date, start_time";
$taken=sqlsrv_query($connect,$sql3);
if(!$taken)
    die(print_r(sqlsrv_errors(),true));
?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Court - Pickleball Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold"><?php echo $SITE_NAME; ?></span>
            <div class="d-flex align-items-center gap-2">
                <form action="courts.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Back to Courts</button>
                </form>
                <form action="dashboard.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">My Dashboard</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- Court Header Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="text-uppercase text-muted small fw-semibold">Book a Court</span>
                    <h1 class="h3 fw-bold mb-1"><?php echo $court['court_name']; ?> at <?php echo $court['venue_name']; ?></h1>
                    <p class="text-muted mb-0"><?php echo $court['address']; ?>, <?php echo $court['city']; ?></p>
                    <?php if(!empty($court['description'])){ ?>
                        <p class="small text-secondary mt-2 mb-0"><?php echo $court['description']; ?></p>
                    <?php } ?>
                </div>
                <div class="text-md-end">
                    <span class="badge text-bg-success fs-5">₱<?php echo number_format((float)$court['price_per_hour'], 2); ?> / hr</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold">Choose Your Time</div>
                    <div class="card-body">
                        <form action="book_process.php" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <input type="hidden" name="court_id" value="<?php echo $cid; ?>">

                            <div class="mb-3">
                                <label for="booking_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="booking_date" name="booking_date" required>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Book Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

     
            <div class="col-lg-5">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white fw-bold">Already Booked</div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $has_taken = false;
                                while($t=sqlsrv_fetch_array($taken)){
                                    $has_taken = true;
                                ?>
                                    <tr>
                                        <td><?php echo $t['booking_date']->format('Y-m-d'); ?></td>
                                        <td><span class="badge text-bg-warning"><?php echo $t['start_time']->format('H:i'); ?> - <?php echo $t['end_time']->format('H:i'); ?></span></td>
                                    </tr>
                                <?php } ?>
                                <?php if(!$has_taken){ ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-3">No upcoming bookings yet.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>