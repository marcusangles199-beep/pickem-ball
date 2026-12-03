<?php
include 'connect.php';


$full_name=$_POST['full_name'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirm=$_POST['confirm_password'];


$venue_name=$_POST['venue_name'];
$address=$_POST['address'];
$city=$_POST['city'];
$contact_number=$_POST['contact_number'];
$description=$_POST['description'];



if($full_name=='' || $email=='' || $password=='' || $venue_name=='' || $address=='' || $city=='')
    die('Please fill in all fields');

if($password!=$confirm)
    die('Passwords do not match');


$sql="SELECT user_id FROM USERS WHERE email='$email'";
$result=sqlsrv_query($connect,$sql);
if (!$result)
    die(print_r(sqlsrv_errors(), true));
$row=sqlsrv_fetch_array($result);
if($row)
    die('Email already used');

$sql2="INSERT INTO USERS (full_name, email, password, role)
VALUES ('$full_name','$email','$password','manager')";
$result2=sqlsrv_query($connect,$sql2);
if(!$result2)
    die(print_r(sqlsrv_errors(),true));


$sql3="SELECT MAX (user_id) AS NEWID FROM USERS";
$result3=sqlsrv_query($connect,$sql3);
$row3=sqlsrv_fetch_array($result3);
$id=$row3['NEWID'];

$image_path='';
if($_FILES['venue_photo']['name']!=''){
    $destination="uploads/";
    $filename=basename($_FILES['venue_photo']['name']);
    $targetfilepath=$destination.$filename;
    $allowfile=array('jpg','jpeg','png');
    $filetype=pathinfo($targetfilepath, PATHINFO_EXTENSION);

    if(in_array(strtolower($filetype),$allowfile)){
        $finalfolder=move_uploaded_file($_FILES['venue_photo']['tmp_name'],$targetfilepath);
        if($finalfolder)
            $image_path=$targetfilepath;
    }
}

$sql4="INSERT INTO VENUES (owner_id, venue_name, address, city, contact_number, description, image_path)
VALUES ('$id','$venue_name','$address','$city','$contact_number','$description','$image_path')";
$result4=sqlsrv_query($connect,$sql4);
if($result4)
    header("Location: login.php");
else
    die(print_r(sqlsrv_errors(),true));



