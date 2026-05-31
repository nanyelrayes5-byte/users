<?php
include 'db.php';

$id = $_GET['id'];

$get = mysqli_query($conn,
"SELECT * FROM news WHERE id='$id'");

$row = mysqli_fetch_assoc($get);

if(isset($_POST['update'])){

    $title = $_POST['title'];

    $details = $_POST['details'];

    $sql = "UPDATE news
            SET title='$title',
            details='$details'
            WHERE id='$id'";

    mysqli_query($conn,$sql);

    header("Location: news.php");
}
?>

<form method="POST">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<br><br>

<textarea name="details">
<?php echo $row['details']; ?>
</textarea>

<br><br>

<button name="update">Update</button>

</form>