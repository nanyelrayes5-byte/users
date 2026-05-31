<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>

<h1>Dashboard</h1>

<a href="add_category.php">إضافة فئة</a>
<br><br>

<a href="categories.php">عرض الفئات</a>
<br><br>

<a href="add_news.php">إضافة خبر</a>
<br><br>

<a href="news.php">عرض جميع الأخبار</a>
<br><br>

<a href="deleted_news.php">عرض الأخبار المحذوفة</a>
<br><br>

<a href="logout.php">Logout</a>
