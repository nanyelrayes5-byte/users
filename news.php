<?php
include 'db.php';

$sql = "SELECT news.*, categories.category_name
        FROM news
        JOIN categories
        ON news.category_id = categories.id
        WHERE status='active'";

$result = mysqli_query($conn,$sql);
?>

<table border="1">

<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>Image</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td>
<img src="images/<?php echo $row['image']; ?>"
width="100">
</td>

<td>

<a href="delete_news.php?id=<?php echo $row['id']; ?>">
Delete
</a>

|

<a href="edit_news.php?id=<?php echo $row['id']; ?>">
Edit
</a>

</td>

</tr>

<?php } ?>

</table>