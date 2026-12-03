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

$sql2="SELECT venue_id, venue_name FROM VENUES WHERE owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$venue=sqlsrv_fetch_array($result2);
if(!$venue)
    die('No venue found for this manager');
$vid=$venue['venue_id'];

$sql3="SELECT court_id, court_name FROM COURTS WHERE venue_id='$vid'";
$courts=sqlsrv_query($connect,$sql3);
if(!$courts)
    die(print_r(sqlsrv_errors(),true));

$sql4="SELECT b.block_id, b.block_date, b.start_time, b.end_time, b.reason, c.court_name
    FROM BLOCKED_SLOTS b
    INNER JOIN COURTS c ON b.court_id = c.court_id
    WHERE c.venue_id='$vid'
    ORDER BY b.block_date";
$blocks=sqlsrv_query($connect,$sql4);
if(!$blocks)
    die(print_r(sqlsrv_errors(),true));
?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Block Slots - Pickleball Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">


    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold"><?php echo $SITE_NAME; ?></span>

            <div class="d-flex align-items-center gap-2">
                <form action="manager_dashboard.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Back to Dashboard</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Block Slots</h1>
            <p class="text-muted mb-0"><?php echo $venue['venue_name']; ?></p>
        </div>

        <div class="row g-4">
         
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Block Unavailable Hours
                    </div>
                    <div class="card-body">
                        <form action="block_process.php" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">

                            <div class="mb-3">
                                <label for="court_id" class="form-label">Court</label>
                                <select class="form-select" id="court_id" name="court_id" required>
                                    <option value="" disabled selected>-- Select --</option>
                                    <?php while($c=sqlsrv_fetch_array($courts)){ ?>
                                        <option value="<?php echo $c['court_id']; ?>"><?php echo $c['court_name']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="block_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="block_date" name="block_date" required required min="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                </div>
                                <div class="col-6">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="reason" class="form-label">Reason</label>
                                <input type="text" class="form-control" id="reason" name="reason" maxlength="200" placeholder="e.g. Maintenance or Holiday">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Block Slot</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

      
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Blocked Slots
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Court</th>
                                        <th>Schedule</th>
                                        <th>Reason</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($b=sqlsrv_fetch_array($blocks)){ ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold"><?php echo $b['court_name']; ?></td>
                                            <td>
                                                <div><?php echo $b['block_date']->format('Y-m-d'); ?></div>
                                                <small class="text-muted">
                                                    <?php echo $b['start_time']->format('H:i'); ?> - <?php echo $b['end_time']->format('H:i'); ?>
                                                </small>
                                            </td>
                                            <td><?php echo $b['reason']; ?></td>
                                            <td class="text-end pe-3">
                                                <form action="delete_block_process.php" method="POST" class="m-0">
                                                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                                    <input type="hidden" name="block_id" value="<?php echo $b['block_id']; ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>