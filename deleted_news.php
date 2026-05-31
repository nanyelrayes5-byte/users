<?php
include 'db.php';

$sql = "SELECT * FROM news
        WHERE status='deleted'";

$result = mysqli_query($conn,$sql);
?>

<table border="1">

<tr>
<th>ID</th>
<th>Title</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

</tr>

<?php } ?>

</table>