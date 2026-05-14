

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MEDPRO</title>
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
    <h1>Product List</h1><hr>
    <p></p><a href=""></a>
<?php
include("connection.php");
 error_reporting(0);
$query =  "SELECT * FROM user";

$data=mysqli_query($conn,$query);
$total=mysqli_num_rows($data);

?>
<table border="3">
<tr>
 <th>id</th>
<th>first name</th>
<th>last name</th>
<th>password</th>
<th>conform password</th>
<th>gender</th>
<th>email</th>


</tr>


<?php

if($data !=0)
 
    while ($result = mysqli_fetch_assoc($data))
       //<th>id</th>
    // <td>".$result['id']."</td>
  {
echo "<tr>
          <td>".$result['id']."</td>
          <td>".$result['fname']."</td>
           <td>".$result['lname']."</td>
           <td>".$result['password']."</td>
           <td>".$result['cpassword']."</td>
           <td>".$result['gender']."</td>
           <td>".$result['email']."</td>


</tr>";


  }


  

?>



</table>




    
  </div>

  
</body>
</html>
