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

$sql3="SELECT court_id, court_name FROM COURTS WHERE venue_id='$vid' AND is_active=1";
$courts=sqlsrv_query($connect,$sql3);
if(!$courts)
    die(print_r(sqlsrv_errors(),true));

$sql4="SELECT o.openplay_id, o.title, o.play_date, o.start_time, o.end_time,
       o.max_slots, o.price_per_slot, o.status, c.court_name
FROM OPEN_PLAYS o
INNER JOIN COURTS c ON o.court_id = c.court_id
WHERE c.venue_id='$vid'
ORDER BY o.play_date";
$openplays=sqlsrv_query($connect,$sql4);
if(!$openplays)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Open Plays - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>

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
            <h1 class="h3 fw-bold mb-1">Manage Open Plays</h1>
            <p class="text-muted mb-0"><?php echo $venue['venue_name']; ?></p>
        </div>

        <div class="row g-4">
          
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Create an Open Play
                    </div>
                    <div class="card-body">
                        <form action="openplay_process.php" method="POST" enctype="multipart/form-data">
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
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" required maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label for="play_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="play_date" name="play_date" required min="<?php echo date('Y-m-d'); ?>">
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

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="max_slots" class="form-label">Max Slots</label>
                                    <input type="number" class="form-control" id="max_slots" name="max_slots" required min="1">
                                </div>
                                <div class="col-6">
                                    <label for="price_per_slot" class="form-label">Price per Slot (₱)</label>
                                    <input type="number" class="form-control" id="price_per_slot" name="price_per_slot" min="0" required step="0.01">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="skill_level" class="form-label">Skill Level</label>
                                <select class="form-select" name="skill_level" id="skill_level">
                                    <option value="All">All</option>
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Advanced">Advanced</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Type description here"></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="openplay_photo" class="form-label">Photo (optional)</label>
                                <input type="file" class="form-control" id="openplay_photo" name="openplay_photo" accept=".jpg,.png,.jpeg">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Create Open Play</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Your Open Plays
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Title</th>
                                        <th>Court</th>
                                        <th>Schedule</th>
                                        <th>Slots</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($c=sqlsrv_fetch_array($openplays)){ ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold"><?php echo $c['title']; ?></td>
                                            <td><?php echo $c['court_name']; ?></td>
                                            <td>
                                                <div><?php echo $c['play_date']->format('Y-m-d'); ?></div>
                                                <small class="text-muted">
                                                    <?php echo $c['start_time']->format('H:i'); ?> - <?php echo $c['end_time']->format('H:i'); ?>
                                                </small>
                                            </td>
                                            <td><?php echo $c['max_slots']; ?></td>
                                            <td>₱ <?php echo $c['price_per_slot']; ?></td>
                                            <td>
                                                <?php if(strtolower($c['status'])=='open'){ ?>
                                                    <span class="badge text-bg-success"><?php echo $c['status']; ?></span>
                                                <?php } else { ?>
                                                    <span class="badge text-bg-secondary"><?php echo $c['status']; ?></span>
                                                <?php } ?>
                                            </td>
                                            <td class="text-end pe-3">
                                                <div class="d-flex justify-content-end gap-1">
                                                    <form action="edit_openplay.php" method="POST" class="m-0">
                                                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                                        <input type="hidden" name="openplay_id" value="<?php echo $c['openplay_id']; ?>">
                                                        <button type="submit" class="btn btn-outline-primary btn-sm">Edit</button>
                                                    </form>
                                                    <form action="delete_openplay_process.php" method="POST" class="m-0">
                                                        <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                                        <input type="hidden" name="openplay_id" value="<?php echo $c['openplay_id']; ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                                    </form>
                                                </div>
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