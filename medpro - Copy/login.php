<?php
include("connection.php");

if(isset($_POST['submit']))
    {
        $email   =$_POST['email'];
        $password   =$_POST['password'];

 $query = "SELECT * FROM login WHERE email='$email' AND password='$password'";

$data =mysqli_query($conn,$query);
$num =mysqli_num_rows($data);
if($num > 0){
         header("location:display.php");
            }
    else
        {
           echo'<script>alert("password is wrong")</script>';
        }




    }






?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
   
</head>
<body>
    <h1>Login Page</h1>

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


