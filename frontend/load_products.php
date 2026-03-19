<?php

$conn = mysqli_connect("localhost", "root", "", "crud");

// value take by Post method
$br_name = $_POST['brand'] ?? '';
$price = $_POST['price'] ?? '';
$search=$_POST['search']?? '';

$sql = "SELECT p.*, b.br_name FROM db_product p INNER JOIN brand b ON p.brand_id = b.id WHERE p.status='Active'";
// if brand filter select

if ($br_name != '') {
  $br_name = mysqli_real_escape_string($conn, $br_name); // safety
  $sql .= " AND b.br_name = '$br_name'"; // b.br_name from brands table
}

// if price select
if ($price != '') {
  $range = explode("-", $price);
  $min = $range[0];
  $max = $range[1];

  $sql .= " AND price BETWEEN $min AND $max";
}

//if Search use

if($search !=''){
  $search=mysqli_real_escape_string($conn,$search);
  $sql .=" AND product_name LIKE '%$search%'";
}

// Execute query
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) > 0){

while ($row = mysqli_fetch_assoc($result)) {
  ?>

  <div class="product">
    <img src="/product_admin/public/uploads/<?php echo $row['product_image']; ?>">
    <h3><?php echo $row['product_name']; ?></h3>
    <p>Brand: <?php echo $row['br_name']; ?></p> <!-- brand from JOIN -->
    <p>₹ <?php echo $row['price']; ?></p>
    <a href="#" class="view-product" data-id="<?php echo $row['id']; ?>">
      <button>View</button>
    </a>
  </div>

<?php }
}
else {
  echo "<h2 style='color:white;text-align:center;width:100%;'>NO Product Found</h2>";
}
?>