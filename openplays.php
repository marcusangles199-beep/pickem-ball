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
if(!$row || $row['role']!='player')
    die('Access denied');



$sql2="SELECT o.openplay_id,o.title,o.play_date,o.start_time,o.end_time,o.max_slots,
        o.price_per_slot,o.skill_level,o.description,c.court_name,v.venue_name,v.city,o.image_path
    FROM OPEN_PLAYS AS o
    INNER JOIN COURTS AS c ON o.court_id=c.court_id
    INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
    WHERE o.status='open' AND o.play_date>=CAST(GETDATE() AS DATE)
    ORDER BY o.play_date, o.start_time";
$openplays=sqlsrv_query($connect,$sql2);
if(!$openplays)
    die(print_r(sqlsrv_errors(),true));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Plays - Pick'em Ball</title>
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
                    <button type="submit" class="btn btn-outline-light btn-sm">Browse Courts</button>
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

        <h1 class="h3 fw-bold mb-4">Open Plays</h1>

        <div class="row g-4">
            <?php while($o=sqlsrv_fetch_array($openplays)){

                $oid=$o['openplay_id'];

                // 4. TODO: slots already taken for THIS open play
                $sql3="SELECT ISNULL (SUM(slots_reserved),0) AS taken
                    FROM OPENPLAY_REGISTRATIONS
                    WHERE openplay_id='$oid' AND status='joined'";
                $r1=sqlsrv_query($connect,$sql3);
                if(!$r1)
                    die(print_r(sqlsrv_errors(),true));
                $t1=sqlsrv_fetch_array($r1);
                $left=$o['max_slots']-$t1['taken'];


               
                $sql4="SELECT u.full_name,r.slots_reserved
                    FROM OPENPLAY_REGISTRATIONS AS r
                    INNER JOIN USERS AS u ON r.user_id=u.user_id
                    WHERE r.openplay_id='$oid' AND r.status='joined'";
                $roster=sqlsrv_query($connect,$sql4);
                if(!$roster)
                    die(print_r(sqlsrv_errors(),true));

            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if(!empty($o['image_path'])){ ?>
                            <img src="<?php echo $o['image_path']; ?>" class="card-img-top" alt="Open play photo" style="height:160px; object-fit:cover;">
                        <?php } ?>
                        <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2">
                            <h2 class="h5 fw-bold mb-0"><?php echo $o['title']; ?></h2>
                            <span class="badge text-bg-primary"><?php echo $o['skill_level']; ?></span>
                        </div>

                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <p class="text-muted small mb-2">
                                    <?php echo $o['venue_name']; ?> - <?php echo $o['court_name']; ?> (<?php echo $o['city']; ?>)
                                </p>

                                <?php if(!empty($o['description'])){ ?>
                                    <p class="small text-secondary mb-2"><?php echo $o['description']; ?></p>
                                <?php } ?>

                                <ul class="list-unstyled small mb-3">
                                    <li>
                                        <strong>When:</strong>
                                        <?php echo $o['play_date']->format('Y-m-d'); ?>,
                                        <?php echo $o['start_time']->format('H:i'); ?> - <?php echo $o['end_time']->format('H:i'); ?>
                                    </li>
                                    <li><strong>Price per slot:</strong> ₱<?php echo $o['price_per_slot']; ?></li>
                                    <li>
                                        <strong>Slots left:</strong>
                                        <?php if($left>0){ ?>
                                            <span class="badge text-bg-success"><?php echo $left; ?> of <?php echo $o['max_slots']; ?></span>
                                        <?php } else { ?>
                                            <span class="badge text-bg-danger">0 of <?php echo $o['max_slots']; ?></span>
                                        <?php } ?>
                                    </li>
                                </ul>

                                <p class="small fw-semibold mb-1">Players joined:</p>
                                <ul class="list-group list-group-flush small border rounded mb-3">
                                    <?php
                                    $count=0;
                                    while($p=sqlsrv_fetch_array($roster)){
                                        $count++;
                                    ?>
                                        <li class="list-group-item py-1 px-2 d-flex justify-content-between align-items-center">
                                            <span><?php echo $p['full_name']; ?></span>
                                            <span class="badge text-bg-light border"><?php echo $p['slots_reserved']; ?> slot/s</span>
                                        </li>
                                    <?php } ?>
                                    <?php if($count==0){ ?>
                                        <li class="list-group-item py-1 px-2 text-muted">No players yet</li>
                                    <?php } ?>
                                </ul>
                            </div>

                            <?php if($left>0){ ?>
                                <form action="join_process.php" method="POST" class="mt-2">
                                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                    <input type="hidden" name="openplay_id" value="<?php echo $oid; ?>">

                                    <label for="slots<?php echo $oid; ?>" class="form-label visually-hidden">Slots</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Slots</span>
                                        <input type="number" class="form-control" id="slots<?php echo $oid; ?>" name="slots" min="1" max="<?php echo $left; ?>" value="1" required>
                                        <button type="submit" class="btn btn-success">Join</button>
                                    </div>
                                </form>
                            <?php } else { ?>
                                <button type="button" class="btn btn-secondary w-100 mt-2" disabled>FULL</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>