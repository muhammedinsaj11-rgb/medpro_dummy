<?php
include("connection.php");

if(isset($_POST['submit']))
    {
        $email   =$_POST['email'];
        $password   =$_POST['password'];

$query = "SELECT * FROM login WHERE email ='$email'";
$data =mysqli_query($conn, $query);
$result =mysqli_num_rows($data);
if($result > 0)
    {
        echo'<script>alert("data exist !")</script>';
    }
    else
        {
            $insert="INSERT INTO login(email,password) VALUES('$email','$password') ";
            $sql=mysqli_query($conn,$insert);
            header("location:login.php");
        }




    }






?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signup</title>
    
</head>
<body>
    <h1>signup</h1>

<div>
    <form action="#" method="POST">
<label for="email">email</label>
<input type="email" name="email">
<br>
<label for="password">password</label>
<input type="password" name="password">
<br>
<button type="submit" name="submit">submit</button>


    </form>
</div>

</body>
</html>