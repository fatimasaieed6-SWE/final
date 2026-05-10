<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");
if(isset($_GET['ID'])){
    $id=$_GET['ID'];
    $sql="SELECT * FROM cakes WHERE id=$id";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    unlink("uploads/".$row['picture']);
    mysqli_query($conn,"DELETE FROM cakes WHERE id=$id");
    header("Location: cake.php");               
}