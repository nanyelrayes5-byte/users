<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(isset($_POST['save'])){

    $category = $_POST['category'];

    $sql = "INSERT INTO categories(category_name)
            VALUES('$category')";

    mysqli_query($conn,$sql);
}
?>

<form method="POST">
    <input type="text" name="category" placeholder="اسم الفئة">
    <input type="submit" name="save" value="Save">
</form>
<input type="button" value="عرض الفئات" onclick="window.location.href='categories.php'">