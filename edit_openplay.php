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

$sql2="SELECT o.openplay_id, o.title, o.play_date, o.start_time, o.end_time,
        o.max_slots, o.price_per_slot, o.skill_level, o.description,
        o.status, c.court_name
        FROM OPEN_PLAYS o
        INNER JOIN COURTS c ON o.court_id = c.court_id
        INNER JOIN VENUES v ON c.venue_id = v.venue_id
        WHERE o.openplay_id='$oid' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$o=sqlsrv_fetch_array($result2);
if(!$o)
    die('Access Denied');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Open Play - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>

            <div class="d-flex align-items-center gap-2">
                <form action="manage_openplays.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Back to Open Plays</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                
                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Edit Open Play</h1>
                    <p class="text-muted mb-0">Court: <strong><?php echo $o['court_name']; ?></strong></p>
                </div>

               
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Session Details
                    </div>
                    <div class="card-body">
                        <form action="edit_openplay_process.php" method="POST">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <input type="hidden" name="openplay_id" value="<?php echo $oid; ?>">

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required value="<?php echo $o['title']; ?>">
                            </div>

                            <div class="mb-3">
                                <label for="play_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="play_date" name="play_date" required
                                       value="<?php echo $o['play_date']->format('Y-m-d'); ?>">
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="start_time" class="form-label">Start Time</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required
                                           value="<?php echo $o['start_time']->format('H:i'); ?>">
                                </div>
                                <div class="col-6">
                                    <label for="end_time" class="form-label">End Time</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required
                                           value="<?php echo $o['end_time']->format('H:i'); ?>">
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="max_slots" class="form-label">Max Slots</label>
                                    <input type="number" class="form-control" id="max_slots" name="max_slots" required min="1"
                                           value="<?php echo $o['max_slots']; ?>">
                                </div>
                                <div class="col-6">
                                    <label for="price_per_slot" class="form-label">Price per Slot (₱)</label>
                                    <input type="number" class="form-control" id="price_per_slot" name="price_per_slot" required min="0" step="0.01"
                                           value="<?php echo $o['price_per_slot']; ?>">
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <label for="skill_level" class="form-label">Skill Level</label>
                                    <select class="form-select" id="skill_level" name="skill_level">
                                        <option value="All" <?php if($o['skill_level']=='All'){ echo 'selected'; } ?>>All</option>
                                        <option value="Beginner" <?php if($o['skill_level']=='Beginner'){ echo 'selected'; } ?>>Beginner</option>
                                        <option value="Intermediate" <?php if($o['skill_level']=='Intermediate'){ echo 'selected'; } ?>>Intermediate</option>
                                        <option value="Advanced" <?php if($o['skill_level']=='Advanced'){ echo 'selected'; } ?>>Advanced</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="open" <?php if($o['status']=='open'){ echo 'selected'; } ?>>Open</option>
                                        <option value="cancelled" <?php if($o['status']=='cancelled'){ echo 'selected'; } ?>>Cancelled</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Type description here"><?php echo $o['description']; ?></textarea>
                            </div>

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>

                        <form action="manage_openplays.php" method="POST" class="mt-2">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-outline-secondary">Cancel</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>