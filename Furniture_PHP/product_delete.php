<?php include('connection.php')?>

<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $connection->query("DELETE FROM products WHERE id=$id");
    header('location:shop.php');
    exit();
}
?>