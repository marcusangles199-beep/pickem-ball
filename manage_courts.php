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
$sql3="SELECT court_id, court_name, price_per_hour, is_active FROM COURTS WHERE venue_id='$vid'";
$courts=sqlsrv_query($connect,$sql3);
if(!$courts)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courts - Pick'em Ball</title>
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
                <form action="manager_dashboard.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Back to Dashboard</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- Page Header -->
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Manage Courts</h1>
            <p class="text-muted mb-0"><?php echo $venue['venue_name']; ?></p>
        </div>

        <div class="row g-4">
            <!-- Left Column: Add a Court Form -->
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Add a Court
                    </div>
                    <div class="card-body">
                        <form action="court_process.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <input type="hidden" name="venue_id" value="<?php echo $venue['venue_id']; ?>">

                            <div class="mb-3">
                                <label for="court_name" class="form-label">Court Name</label>
                                <input type="text" class="form-control" id="court_name" name="court_name" required maxlength="100">
                            </div>

                            <div class="mb-3">
                                <label for="price_per_hour" class="form-label">Price per Hour (₱)</label>
                                <input type="number" class="form-control" id="price_per_hour" name="price_per_hour" required min="0" step="0.01">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Type description here"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="court_photo" class="form-label">Court Photo</label>
                                <input type="file" class="form-control" id="court_photo" name="court_photo" accept=".jpg,.png,.jpeg">
                            </div>

                            <div class="mb-4">
                                <label for="is_active" class="form-label">Status</label>
                                <select class="form-select" id="is_active" name="is_active" required>
                                    <option value="1">Active (players can book it)</option>
                                    <option value="0">Hidden (players can't see it)</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Add Court</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Your Courts Table -->
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Your Courts
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Court</th>
                                        <th>Price per Hour</th>
                                        <th>Status</th>
                                        <th class="text-end pe-3">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($c=sqlsrv_fetch_array($courts)){ ?>
                                        <tr>
                                            <td class="ps-3 fw-semibold"><?php echo $c['court_name']; ?></td>
                                            <td>₱ <?php echo $c['price_per_hour']; ?></td>
                                            <td>
                                                <?php if($c['is_active']==1){ ?>
                                                    <span class="badge text-bg-success">Active</span>
                                                <?php } else { ?>
                                                    <span class="badge text-bg-secondary">Hidden</span>
                                                <?php } ?>
                                            </td>
                                            <td class="text-end pe-3">
                                                <form action="edit_court.php" method="POST" class="m-0">
                                                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                                    <input type="hidden" name="court_id" value="<?php echo $c['court_id']; ?>">
                                                    <button type="submit" class="btn btn-outline-primary btn-sm">Edit</button>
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