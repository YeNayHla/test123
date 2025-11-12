<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <?php
    error_reporting(1);
    include('connection.php');

    $media = 'uploads/';
    if (!is_dir($media)) mkdir($media);

    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $products =$connection->query("SELECT * FROM products WHERE id=$id");
        $product = $products->fetch_assoc();
    }

    if (isset($_POST['submit'])) {
        $id= $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];

        $image = $_POST['old_image'];
        if (isset($_FILES['image'])&& $_FILES['image']['name']!="") {
            $image = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $media.$image);
        }

        $connection->query("INSERT INTO products (name,price,quantity,image)Values('$name','$price','$quantity','$image')");
        header('location:shop.php');
        exit();
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="post" enctype="multipart/form-data">
            <h3>Product Update Form</h3>
            <input type="hidden" name="id" value="<?=$product['id']?>">
            <input type="hidden" name="id" value="<?=$product['old_image']?>">

            <input type="text" placeholder="Enter your product name" name="name" class="box" value="<?=$product['name']?>" required>
            <input type="price" placeholder="Enter your price" name="price" class="box" value="<?=$product['price']?>" required>
            <input type="number" placeholder="Enter your quantity" name="quantity" class="box" value="<?=$product['quantity']?>" required>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>