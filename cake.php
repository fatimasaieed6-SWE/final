<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydatabase";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
<!doctype html>
<html>
<head>
    <title>Cake Management</title>
</head>
<body>
<form action="upload_cake.php" method="post" enctype="multipart/form-data">
picture=<input type="file" name="picture"><br>
Name=<input type="text" name="name"><br>
Price=<input type="number" name="price"><br>
Description=<textarea name="description"></textarea><br>
<input type="submit"  name="submit" value="Submit" >
</form>

<h1>Cake List</h1>
<table border="1">
<tr>
    <th>Picture</th>
    <th>Name</th>
    <th>Price</th>
    <th>Description</th>
    <th>Action</th>
</tr>
</table>
</body></html>
<?php
$sql="select* from cakes";
$result = $conn->query($sql);
while($row=mysqli_fetch_assoc($result)){
    echo
    "<tr>
    <td><img src='upload_Cake.php?image=".$row['picture']."' ></td>
    <td>".$row['name']."</td>
    <td>".$row['price']."</td>
    <td>".$row['description']."</td>
    <td><a href='delete_cake.php?ID=".$row['id']."'>Delete</a></td>
    </tr>";
}

