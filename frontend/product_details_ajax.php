<?php
$conn = mysqli_connect("localhost", "root", "", "crud");
$id = $_POST['id'] ?? 0;
if ($id == 0)
    exit('Invalid Product');

$sql = "SELECT * FROM db_product WHERE id=$id AND status='Active'";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0)
    exit('Product not found');

$product = mysqli_fetch_assoc($result);
?>

<div class="product-detail">
    <img src="/product_admin/public/uploads/<?php echo $product['product_image']; ?>" alt="">
    <h2><?php echo $product['product_name']; ?></h2>
    <p class="price">₹ <?php echo $product['price']; ?></p>
    <p><?php echo $product['description'] ?? 'No description available'; ?></p>
    <button id="close-detail">Close</button>
</div>