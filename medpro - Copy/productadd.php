     

    <?php
include("connection.php");
error_reporting(0);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Product Add</title>
<link rel="stylesheet" href="styles.css">

</head>
<body>
    
  <div class="sidebar">
    <div>
      <div class="logo">My Dashboard</div>
      <ul>
       <li>🏠 Dashboar<div class="dropdown-content"><a href="main.php" >🏠 Dashboard</a></div></li>
        <li>📊 Analytics<div class="dropdown-content"><a href="main.php" >🏠 Dashboard</a></div></li>
        <li>🏠 Dashboar<div class="dropdown-content"><a href="main.php" >🏠 Dashboard</a></div></li>
        <li>⚙️ Settings<div class="dropdown-content"><a href="main.php" >🏠 Dashboard</a></div></li>
        <li>📁 Projects<div class="dropdown-content"><a href="main.php" >🏠 Dashboard</a></div></li>
        

        <!-- Dropdown menu -->
        <li>
          📦 Product
          <div class="dropdown-content">
            <a href="display.php">📦 product List</a>
            <a href="productadd.php">📦 product Add</a>
           
          </div>
        </li>
      </ul>
    </div>

    <div class="profile">
      <p>👤 MHD INSAJ</p>
      <button style="padding:8px 12px; background:#444; border:none; color:#fff; cursor:pointer;">Logout</button>
    </div>
  </div>

  <div class="main-content">
    <h1>Product add</h1>
    <hr>
    <p></p><a href=""></a>
    





<div class="inpuss">



    <h3>plase fill the form</h3>
    
    <div class="conatiner">
        <form action="#" method="post">
<div class="form">
   
 

    <div class="input_field">
        <label for="fname" >first name</label> 
        <input type="text" class="fname" name="fname" required>
   </div>
<br>
    <div class="input_field">
        <label for="lname">last name</label>
        <input type="text" class="lname" name="lname" required>
   </div>

<br>
    <div class="input_field">
        <label for="password">password</label>
        <input type="password" class="password" name="password" required>
   </div>
<br>

    <div class="input_field">
        <label for="cpassword">conform password</label>
        <input type="password" class="cpassword" name="cpassword" required>
   </div>
<br>
    <div class="input_field">
        <label for="gender">gender</label>
       
        <select class="gender" name="gender" id="gender" required>
            <option value="NOTHING">select</option>
             <option value="MALE">male</option>
              <option value="FEMALE">female</option>
        </select>
   </div>
<br>
   
    <div class="input_field">
        <label for="email">email</label>
        <input type="email" name="email" required>
   </div>
   
<br>
    <div  class="input_field" >
      
        <button type="submit" class="niju" value="register" name="register">submit</button>
   </div>
   

</div>
</form>
    </div>
    </div>
    </div>
</body>
</html>
















<?php

if($_POST['register'])

    {$id        =$_POST['id'];
     $fname     = $_POST['fname'];
     $lname     = $_POST['lname'];
     $password  = $_POST['password'];
     $cpassword = $_POST['cpassword'];     
     $gender    = $_POST['gender'];
     $email     = $_POST['email'];

     $qurey = "INSERT INTO user VALUE('$id','$fname',' $lname','$password','$cpassword','$gender',' $email')";
     $data = mysqli_query($conn,$qurey);
     if($conn)
        { echo "inserted";}
          else
        { echo "not inserted";}     


}
