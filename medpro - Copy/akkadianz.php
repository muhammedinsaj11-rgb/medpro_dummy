<?php
include("connection.php");

?>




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
            <a href="addproduct.php">📦 product Add</a>
           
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
    <h1>Welcome to the medpro</h1>
    <p></p><a href=""></a>
  </div>
</body>
</html>

<?php

?>