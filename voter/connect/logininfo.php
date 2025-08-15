<?php
session_start();
include('phpcon.php');

$username=$_POST['name'];
$password=$_POST['password'];
$id=$_POST['id'];

$sql="SELECT * FROM `userdata` where name='$username' and password='$password' and id='$id'";
$result=mysqli_query($con,$sql);

if(mysqli_num_rows($result)>0){
     $sql="select id,name,address from `userdata` where status='voter'";
     $resultgroup=mysqli_query($con,$sql);

     if(mysqli_num_rows($resultgroup)>0){
        $groups=mysqli_fetch_all($resultgroup,MYSQLI_ASSOC);
        $_SESSION['groups']=$groups;
     }
     $data=mysqli_fetch_array($result);
     $_SESSION['id']=$data['id'];
     $_SESSION['vote']=$data['vote'];
     $_SESSION['data']=$data;
       
    echo "<script>
    alert('all clear');
    window.location.href='../user/dashbord.php';
    </script>";

}
else{
    echo "<script>
    alert('invalid user');
    window.location.href='../user/Login.php';
    </script>";
}
?>
