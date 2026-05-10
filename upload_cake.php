<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST["submit"])){
    $name=$_POST["name"];
    $price=$_POST["price"];
    $decp=$_POST["description"];
    $filename=$_FILES["picture"]["name"];
    $tampname=$_FILES["picture"]["tmp_name"];
    $folder="uploads/".$filename;
      $sql= "INSERT INTO cakes(picture,name,price,description) VALUES('$filename','$name','$price','$decp')";
    if(move_uploaded_file($tampname,$folder)){
        echo "Image uploaded successfully"; 
    }
    if(mysqli_query($conn,$sql)){
        header("Location: cake.php");
    exit();
    } else{
        echo "Error: " . $sql . "<br>" . mysqli_error($conn); 
    } 
}
?>