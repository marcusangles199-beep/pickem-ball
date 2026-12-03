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
if(!$row || $row['role']!='manager')
    die('Access denied');

$sql2="SELECT c.court_id, c.court_name, c.price_per_hour, c.description, c.is_active,c.image_path FROM COURTS AS c
        INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
        WHERE c.court_id='$cid' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$court=sqlsrv_fetch_array($result2);
if (!$court)
    die('ACCESS DENIED');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Court - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light d-flex flex-column min-vh-100">

 
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>

            <div class="d-flex align-items-center gap-2">
                <form action="manage_courts.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Back to Courts</button>
                </form>
                <a href="login.php" class="btn btn-outline-secondary btn-sm text-white">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                <div class="mb-4">
                    <h1 class="h3 fw-bold mb-1">Edit Court</h1>
                    <p class="text-muted mb-0">Update details for <strong><?php echo $court['court_name']; ?></strong></p>
                </div>

              
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        Court Details
                    </div>
                    <div class="card-body">
                        <form action="edit_court_process.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <input type="hidden" name="court_id" value="<?php echo $cid; ?>">

                            <div class="mb-3">
                                <label for="court_name" class="form-label">Court Name</label>
                                <input type="text" class="form-control" id="court_name" name="court_name" required maxlength="100"
                                       value="<?php echo $court['court_name']; ?>">
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-sm-6">
                                    <label for="price_per_hour" class="form-label">Price per Hour (₱)</label>
                                    <input type="number" class="form-control" id="price_per_hour" name="price_per_hour" required min="0" step="0.01"
                                           value="<?php echo $court['price_per_hour']; ?>">
                                </div>
                                <div class="col-sm-6">
                                    <label for="is_active" class="form-label">Status</label>
                                    <select class="form-select" id="is_active" name="is_active">
                                        <option value="1" <?php if($court['is_active']==1){ echo 'selected'; } ?>>Active</option>
                                        <option value="0" <?php if($court['is_active']==0){ echo 'selected'; } ?>>Hidden</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Type description here"><?php echo $court['description']; ?></textarea>
                            </div>
                            <div class="mb-4">
                                <?php if (!empty($court['image_path'])) { ?>
                                    <p class="form-label mb-1">Current photo:</p>
                                    <img src="<?php echo $court['image_path']; ?>" width="150" class="img-thumbnail d-block mb-2">
                                <?php } ?>
                                <label for="court_photo" class="form-label">Change Photo (optional)</label>
                                <input type="file" class="form-control" id="court_photo" name="court_photo" accept=".jpg,.png,.jpeg">
                            </div>
                            

                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>

                        <form action="manage_courts.php" method="POST" class="mt-2">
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