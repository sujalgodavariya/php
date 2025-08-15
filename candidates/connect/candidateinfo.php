<?php

include('cphpcon.php');

// --- register candidate info 
$cid=$_POST['cid'];
$fullname=$_POST['fullname'];
$address=$_POST['address'];
$phonenumber=$_POST['phonenumber'];
$age=$_POST['age'];
$partyname=$_POST['partyname'];
$intention=$_POST['intention'];

//--- photo mate file type aavse post not work..
$logo=$_FILES['logo']['name'];
//--- photo nu name store kravyu...
$tmp_name=$_FILES['logo']['tmp_name'];

$password=$_POST['password'];
$cpassword=$_POST['cpassword'];

if($password != $cpassword){
    echo"
    <script>
        alert('password not match.. Match the password...!');
        // password not match redirect in register page again..
        window.location='../candidat/candidateregi.php';
    </script>";
     exit;
}

//--- password match tay jay to redister na data and photo database ma uplode thay jase...

else{
    // uplode na folder ma all photo stoer thase..
   move_uploaded_file($tmp_name,"../cuplode/$logo");
//    insert ni query........!

   $sql="INSERT INTO  candidate (cid,fullname,address,phonenumber,age,partyname,intention,logo,password,status,vote) values('$cid','$fullname','$address','$phonenumber','$age','$partyname','$intention','$logo','$password','candidate','0')";

    $result=mysqli_query($con,$sql);
    
    // after all complited go home page...! nakar pachu registreion form...!
    if ($result) {
        echo "
        <script>
            alert('Your Registration is Confirmed');
            window.location='../../voter/user/home.php';
        </script>";
    }
    else {
        echo "
        <script>
            alert('Registration failed. Please try again.');
            window.location='../candidat/candidateregi.php';
        </script>";
    }
}
?>