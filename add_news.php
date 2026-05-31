<?php
session_start();
include 'db.php';

$categories = mysqli_query($conn,"SELECT * FROM categories");

if(isset($_POST['save'])){

    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];

    $image = $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "images/".$image
    );

    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO news
            (title,category_id,details,image,user_id)
            VALUES
            ('$title','$category_id','$details','$image','$user_id')";

    mysqli_query($conn,$sql);
}
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title"
placeholder="عنوان الخبر">

<br><br>

<select name="category_id">

<?php while($cat = mysqli_fetch_assoc($categories)){ ?>

<option value="<?php echo $cat['id']; ?>">
<?php echo $cat['category_name']; ?>
</option>

<?php } ?>

</select>

<br><br>

<textarea name="details"></textarea>

<br><br>

<input type="file" name="image">

<br><br>

<button name="save">Save</button>
<input type="button" value="عرض الأخبار" onclick="window.location.href='news.php'">

</form>
