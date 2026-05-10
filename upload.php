<?php
if(isset($_POST["submit"])){
  $name= $_POST["name"];
  $price=$_POST["price"];
  $decp =$_POST["description"];
  $picture=$_FILES["picture"]["name"];
  $tampname=$_FILES["picture"]["tmp_name"];
  $sql= "INSERT INTO cakes(picture,name,price,description) VALUES(' $picture',' $name',' $price',' $decp')";
  if($db->query($sql)){
    if(move_uploaded_file($tampname,"uploads/".$picture)){
        echo "Image uploaded successfully";
    }else{
        echo "Failed to upload image.";
    } }
      header("Location: cake.php");
    ?>    <script>
        alert("Cake added successfully");
        </script>
         <?php
    }
    else{
        echo "Error: " . $sql . "<br>" . $db->error;
    }
?>