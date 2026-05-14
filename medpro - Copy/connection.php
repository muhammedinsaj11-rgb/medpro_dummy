<?php
$server    ="localhost";
$user      ="root";
$password  ="";
$dbname    ="medpro";

$conn =mysqli_connect($server,$user,$password,$dbname);
if($conn)
    {echo ".";}
     else
    {echo "not connected";}    



?>