<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['block_id']))
    die('Access denied');

$uid=$_POST['user_id'];
$bid=$_POST['block_id'];


$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='manager')
    die('Access denied');


$sql2="SELECT b.block_id FROM BLOCKED_SLOTS AS b
    INNER JOIN COURTS AS c ON b.court_id = c.court_id
    INNER JOIN VENUES AS v ON c.venue_id = v.venue_id
    WHERE b.block_id='$bid' AND v.owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$row2=sqlsrv_fetch_array($result2);
if(!$row2)
    die('Access Denied');

$sql4="DELETE FROM BLOCKED_SLOTS WHERE block_id='$bid'";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Block Removed - Pick'em Ball</title>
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
                        <span class="badge text-bg-primary mb-3">Removed</span>
                        <h1 class="h3 fw-bold mb-2">Block removed</h1>
                        <p class="text-muted small mb-4">The blocked time slot is now available again.</p>

                        <form action="block_slots.php" method="POST" class="d-grid">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-primary">Back to Block Slots</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>