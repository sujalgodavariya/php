<?php
session_start();
include('cphpcon.php');

$cid=$_POST['cid'];
$fullname=$_POST['fullname'];
$password=$_POST['password'];


$sql="SELECT * FROM `candidate` where cid='$cid'and fullname='$fullname' and password='$password'";
$result=mysqli_query($con,$sql);

if(mysqli_num_rows($result)>0){
     $sql="select cid,fullname,address from `candidate` where status='candidate'";
     $resultgroup=mysqli_query($con,$sql);

     if(mysqli_num_rows($resultgroup)>0){
        $groups=mysqli_fetch_all($resultgroup,MYSQLI_ASSOC);
        $_SESSION['groups']=$groups;
     }
     $data=mysqli_fetch_array($result);
     $_SESSION['cid']=$data['cid'];
     $_SESSION['vote']=$data['vote'];
     $_SESSION['data']=$data;
       
    echo "<script>
    alert('all clear');
     window.location.href='../candidat/cdashbord.php';
    </script>";

}
else{
    echo "<script>
    alert('invalid user');
    window.location.href='../candidat/candidatelogin.php';
    </script>";
}
?>
