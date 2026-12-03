<?php
include 'connect.php';


if(!isset($_POST['user_id']))
    die('Access denied');

$uid=$_POST['user_id'];


$sql="SELECT role, full_name, avatar_path, skill_level FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$me=sqlsrv_fetch_array($result);
if(!$me || $me['role']!='player')
    die('Access denied');



$sql2="SELECT b.booking_id,b.booking_date,b.start_time,b.end_time,b.total_price,b.created_at,c.court_name,v.venue_name
        FROM COURT_BOOKINGS AS b
        INNER JOIN COURTS AS c ON b.court_id=c.court_id
        INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
        WHERE b.user_id='$uid' AND b.status='confirmed'
        AND b.booking_date>=CAST(GETDATE() AS DATE)
        ORDER BY b.booking_date, b.start_time";
$upbookings=sqlsrv_query($connect,$sql2);
if(!$upbookings)
    die(print_r(sqlsrv_errors(),true));



$sql3="SELECT r.reg_id, r.slots_reserved, r.total_price, r.created_at,o.openplay_id, o.title, o.play_date, o.start_time, o.end_time,
        c.court_name, v.venue_name
        FROM OPENPLAY_REGISTRATIONS AS r
        INNER JOIN OPEN_PLAYS AS o ON r.openplay_id = o.openplay_id
        INNER JOIN COURTS AS c ON o.court_id = c.court_id
        INNER JOIN VENUES v ON c.venue_id = v.venue_id
        WHERE r.user_id='$uid' AND r.status='joined' AND o.status='open'
        AND o.play_date>=CAST(GETDATE() AS DATE)";
$upplays=sqlsrv_query($connect,$sql3);
if(!$upplays)
    die(print_r(sqlsrv_errors(),true));



$sql4="SELECT b.booking_id,b.booking_date,b.start_time,b.end_time,b.total_price,b.created_at,c.court_name,v.venue_name,b.status
        FROM COURT_BOOKINGS AS b
        INNER JOIN COURTS AS c ON b.court_id=c.court_id
        INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
        WHERE b.user_id='$uid'
        AND (b.booking_date<CAST(GETDATE() AS DATE) OR b.status='cancelled')
        ORDER BY b.booking_date DESC";
$pastbookings=sqlsrv_query($connect,$sql4);
if(!$pastbookings)
    die(print_r(sqlsrv_errors(),true));




$sql5="SELECT r.reg_id, r.slots_reserved, r.total_price, r.created_at,o.openplay_id, o.title, o.play_date, o.start_time, o.end_time,
        c.court_name, v.venue_name,r.status AS reg_status,o.status AS play_status
        FROM OPENPLAY_REGISTRATIONS AS r
        INNER JOIN OPEN_PLAYS AS o ON r.openplay_id=o.openplay_id
        INNER JOIN COURTS AS c ON o.court_id=c.court_id
        INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
        WHERE r.user_id='$uid'
        AND (o.play_date<CAST(GETDATE() AS DATE) OR r.status='cancelled' OR o.status='cancelled')
        ORDER BY o.play_date DESC";
$pastplays=sqlsrv_query($connect,$sql5);
if(!$pastplays)
    die(print_r(sqlsrv_errors(),true));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <form action="courts.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Browse Courts</button>
                </form>

                <form action="openplays.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-success btn-sm">Open Plays</button>
                </form>


                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- Profile Header Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <?php if($me['avatar_path']!=''){ ?>
                        <img src="<?php echo $me['avatar_path']; ?>" alt="Avatar" class="rounded-circle" width="72" height="72" style="object-fit: cover;">
                    <?php } ?>
                    <div>
                        <h1 class="h3 fw-bold mb-1">Hello, <?php echo $me['full_name']; ?>!</h1>
                        <span class="badge text-bg-primary">Skill level: <?php echo $me['skill_level']; ?></span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <form action="edit_profile.php" method="POST" class="m-0">
                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                        <button type="submit" class="btn btn-outline-primary">Edit Profile</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Upcoming Court Bookings -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Upcoming Court Bookings</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Booking No.</th>
                            <th>Venue</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Total</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($b=sqlsrv_fetch_array($upbookings)){ ?>
                            <tr>
                                <td><?php echo $b['booking_id']; ?></td>
                                <td><?php echo $b['venue_name']; ?></td>
                                <td><?php echo $b['court_name']; ?></td>
                                <td><?php echo $b['booking_date']->format('Y-m-d'); ?></td>
                                <td><?php echo $b['start_time']->format('H:i'); ?> - <?php echo $b['end_time']->format('H:i'); ?></td>
                                <td>₱<?php echo $b['total_price']; ?></td>
                                <td class="text-end">
                                    <form action="cancel_process.php" method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                        <input type="hidden" name="type" value="booking">
                                        <input type="hidden" name="id" value="<?php echo $b['booking_id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Upcoming Open Plays -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Upcoming Open Plays</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Reg. No.</th>
                            <th>Open Play</th>
                            <th>Venue</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Slots</th>
                            <th>Total</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u=sqlsrv_fetch_array($upplays)){ ?>
                            <tr>
                                <td><?php echo $u['reg_id']; ?></td>
                                <td><?php echo $u['title']; ?></td>
                                <td><?php echo $u['venue_name']; ?></td>
                                <td><?php echo $u['court_name']; ?></td>
                                <td><?php echo $u['play_date']->format('Y-m-d'); ?></td>
                                <td><?php echo $u['start_time']->format('H:i'); ?> - <?php echo $u['end_time']->format('H:i'); ?></td>
                                <td><?php echo $u['slots_reserved']; ?></td>
                                <td>₱ <?php echo $u['total_price']; ?></td>
                                <td class="text-end">
                                    <form action="cancel_process.php" method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                        <input type="hidden" name="type" value="openplay">
                                        <input type="hidden" name="id" value="<?php echo $u['reg_id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Leave</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Past Activity -->
        <h2 class="h4 fw-bold mb-3">Past Activity</h2>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">Court Rentals</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Booking No.</th>
                            <th>Venue</th>
                            <th>Court</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Booked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($pb=sqlsrv_fetch_array($pastbookings)){ ?>
                            <tr>
                                <td><?php echo $pb['booking_id']; ?></td>
                                <td><?php echo $pb['venue_name']; ?></td>
                                <td><?php echo $pb['court_name']; ?></td>
                                <td><?php echo $pb['booking_date']->format('Y-m-d'); ?></td>
                                <td><?php echo $pb['start_time']->format('H:i'); ?> - <?php echo $pb['end_time']->format('H:i'); ?></td>
                                <td>₱ <?php echo $pb['total_price']; ?></td>
                                <td>
                                    <?php if($pb['status']=='cancelled'){ ?>
                                        <span class="badge text-bg-danger"><?php echo $pb['status']; ?></span>
                                    <?php } else { ?>
                                        <span class="badge text-bg-secondary"><?php echo $pb['status']; ?></span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $pb['created_at']->format('Y-m-d H:i'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Open Plays</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Reg. No.</th>
                            <th>Open Play</th>
                            <th>Venue</th>
                            <th>Date</th>
                            <th>Slots</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Joined On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($pp=sqlsrv_fetch_array($pastplays)){ ?>
                            <?php $status_label = ($pp['reg_status']=='cancelled' || $pp['play_status']=='cancelled') ? 'cancelled' : 'completed'; ?>
                            <tr>
                                <td><?php echo $pp['reg_id']; ?></td>
                                <td><?php echo $pp['title']; ?></td>
                                <td><?php echo $pp['venue_name']; ?></td>
                                <td><?php echo $pp['play_date']->format('Y-m-d'); ?></td>
                                <td><?php echo $pp['slots_reserved']; ?></td>
                                <td>₱ <?php echo $pp['total_price']; ?></td>
                                <td>
                                    <?php if($status_label=='cancelled'){ ?>
                                        <span class="badge text-bg-danger"><?php echo $status_label; ?></span>
                                    <?php } else { ?>
                                        <span class="badge text-bg-secondary"><?php echo $status_label; ?></span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $pp['created_at']->format('Y-m-d H:i'); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>