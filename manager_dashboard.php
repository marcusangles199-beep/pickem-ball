<?php
include 'connect.php';


if(!isset($_POST['user_id']))
    die('Access denied');

$uid=$_POST['user_id'];


$sql="SELECT role, full_name FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result)
    die(print_r(sqlsrv_errors(),true));


$row=sqlsrv_fetch_array($result);
if(!$row)
    die('Access denied');


if($row['role']!='manager')
    die('Access denied');


$sql2="SELECT venue_id, venue_name, image_path FROM VENUES WHERE owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));
$venue=sqlsrv_fetch_array($result2);
if(!$venue)
    die('No venue found for this manager');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball &middot; Manager</span>
            <a href="login.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container pb-5">

   
        <div class="card shadow-sm mb-4 overflow-hidden">
            <div class="row g-0 align-items-center">
                <?php if($venue['image_path']!=''){ ?>
                    <div class="col-md-4">
                        <img src="<?php echo $venue['image_path']; ?>" alt="<?php echo $venue['venue_name']; ?>"
                             class="img-fluid w-100" style="height: 200px; object-fit: cover;">
                    </div>
                <?php } ?>
                <div class="<?php echo ($venue['image_path']!='') ? 'col-md-8' : 'col-12'; ?>">
                    <div class="card-body p-4">
                        <span class="badge text-bg-dark mb-2">Manager Dashboard</span>
                        <h1 class="h3 fw-bold mb-1"><?php echo $venue['venue_name']; ?></h1>
                        <p class="text-muted mb-0">Welcome back, <?php echo $row['full_name']; ?>. Choose a management tool below.</p>
                    </div>
                </div>
            </div>
        </div>

     
        <!-- 3-Column Management Tools -->
<div class="row g-4">

    <!-- Card 1: Manage Courts -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm overflow-hidden">
            <img src="https://images.unsplash.com/photo-1554068865-24cecd4e34b8?auto=format&fit=crop&w=800&q=80"
                 class="card-img-top"
                 alt="Pickleball court"
                 style="height: 150px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 fw-bold">Manage Courts</h2>
                <p class="text-muted small flex-grow-1">
                    Add new courts, update hourly pricing, or toggle court availability.
                </p>
                <form action="manage_courts.php" method="POST" class="d-grid m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-primary">Manage Courts</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Card 2: Manage Open Plays -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm overflow-hidden">
            <img src="https://images.unsplash.com/photo-1599586120429-48281b6f0ece?auto=format&fit=crop&w=800&q=80"
                 class="card-img-top"
                 alt="Pickleball open play session"
                 style="height: 150px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 fw-bold">Manage Open Plays</h2>
                <p class="text-muted small flex-grow-1">
                    Create open play sessions, adjust slot limits, or view joined rosters.
                </p>
                <form action="manage_openplays.php" method="POST" class="d-grid m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-secondary">Manage Open Plays</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Card 3: Block Slots -->
    <div class="col-md-4">
        <div class="card h-100 shadow-sm overflow-hidden">
            <img src="https://images.unsplash.com/photo-1622279457486-62dcc4a431d6?auto=format&fit=crop&w=800&q=80"
                 class="card-img-top"
                 alt="Pickleball net and court lines"
                 style="height: 150px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
                <h2 class="h5 fw-bold">Block Slots</h2>
                <p class="text-muted small flex-grow-1">
                    Reserve court hours for maintenance, tournaments, or private events.
                </p>
                <form action="block_slots.php" method="POST" class="d-grid m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-warning">Block Slots</button>
                </form>
            </div>
        </div>
    </div>

</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>