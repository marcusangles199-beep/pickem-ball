<?php
include 'connect.php';


if(!isset($_POST['user_id']) || !isset($_POST['venue_id']))
    die('Access denied');

$uid=$_POST['user_id'];
$vid=$_POST['venue_id'];

$sql="SELECT role FROM USERS WHERE user_id='$uid'";
$result=sqlsrv_query($connect,$sql);
if(!$result) 
    die(print_r(sqlsrv_errors(),true));
$row=sqlsrv_fetch_array($result);
if(!$row || $row['role']!='manager')
    die('Access denied');


$sql2="SELECT venue_id FROM VENUES WHERE venue_id='$vid' AND owner_id='$uid'";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2) 
    die(print_r(sqlsrv_errors(),true));
$row2=sqlsrv_fetch_array($result2);
if(!$row2)
    die('ACCESS DENIED');


$court_name=$_POST['court_name'];
$price=$_POST['price_per_hour'];
$description=$_POST['description'];
$is_active=$_POST['is_active'];


if($court_name=='' || $price=='')
    die('Please fill in all fields');
if($price<0)
    die('Invalid price');


$image_path='';
if($_FILES['court_photo']['name']!=''){
    $destination="uploads/";
    $filename=basename($_FILES['court_photo']['name']);
    $targetfilepath=$destination.$filename;
    $allowfile=array('jpg','jpeg','png');
    $filetype=pathinfo($targetfilepath, PATHINFO_EXTENSION);

    if(in_array(strtolower($filetype),$allowfile)){
        $finalfolder=move_uploaded_file($_FILES['court_photo']['tmp_name'],$targetfilepath);
        if($finalfolder)
            $image_path=$targetfilepath;
    }
}

$sql4="INSERT INTO COURTS (venue_id, court_name, price_per_hour, description, image_path, is_active)
VALUES ('$vid','$court_name','$price','$description','$image_path','$is_active')";
$result4=sqlsrv_query($connect,$sql4);
if(!$result4)
    die(print_r(sqlsrv_errors(),true));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Court Added - Pickleball Hub</title>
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
                        <span class="badge text-bg-success mb-3">Saved</span>
                        <h1 class="h3 fw-bold mb-2">Court added successfully</h1>
                        <p class="text-muted small mb-4">
                            <strong><?php echo $court_name; ?></strong> is now listed under your venue.
                        </p>

                        <form action="manage_courts.php" method="POST" class="d-grid">
                            <input type="hidden" name="user_id" value="<?php echo $uid; ?>">
                            <button type="submit" class="btn btn-primary">Back to Manage Courts</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>