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


$search='';
if(isset($_POST['search']))
    $search=$_POST['search'];


$sql2="SELECT c.court_id,c.court_name,c.price_per_hour,c.description,c.image_path,v.venue_name,v.city,v.address
    FROM COURTS AS c
    INNER JOIN VENUES AS v ON c.venue_id=v.venue_id
    WHERE c.is_active=1 
    AND (c.court_name LIKE '%$search%' OR v.venue_name LIKE '%$search%' OR v.city LIKE '%$search%')
    ORDER BY v.venue_name,c.court_name";
$courts=sqlsrv_query($connect,$sql2);
if(!$courts)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Courts - Pick'em Ball</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/light.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
</head>
<body class="light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Pick'em Ball</span>
            <div class="d-flex align-items-center gap-2">
                <form action="dashboard.php" method="POST" class="m-0">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">My Dashboard</button>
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

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h1 class="h3 fw-bold mb-0">Browse Courts</h1>
        </div>

        <!-- Search Bar Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="courts.php" method="POST" class="row g-2 align-items-center">
                    <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                    <div class="col-md-9">
                        <label for="search" class="form-label visually-hidden">Search by court, venue, or city</label>
                        <input type="text" class="form-control" id="search" name="search"
                               placeholder="Search by court, venue, or city..."
                               value="<?php echo $search; ?>">
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <h2 class="h5 fw-bold mb-3">Available Courts</h2>

        <!-- Courts Grid -->
        <div class="row g-4">
            <?php while($c=sqlsrv_fetch_array($courts)){ ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if($c['image_path']!=''){ ?>
                            <img src="<?php echo $c['image_path']; ?>" alt="<?php echo $c['court_name']; ?>"
                                 class="card-img-top" style="height: 180px; object-fit: cover;">
                        <?php } ?>
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h3 class="h5 card-title fw-bold mb-0"><?php echo $c['court_name']; ?></h3>
                                    <span class="badge text-bg-success fs-6">₱<?php echo number_format($c['price_per_hour'], 2); ?>/hr</span>
                                </div>
                                <p class="text-muted small mb-2">
                                    <?php echo $c['venue_name']; ?> &middot; <?php echo $c['city']; ?>
                                </p>
                                <?php if(!empty($c['description'])){ ?>
                                    <p class="card-text small text-secondary"><?php echo $c['description']; ?></p>
                                <?php } ?>
                            </div>

                            <form action="book_court.php" method="POST" class="mt-3 d-grid">
                                <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                                <input type="hidden" name="court_id" value="<?php echo $c['court_id']; ?>">
                                <button type="submit" class="btn btn-primary">Book Court</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>