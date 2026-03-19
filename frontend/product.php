<?php
include("../app/config/database.php");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Products Frontend</title>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .body {
            overflow: hidden;
            margin: 0;
        }

        .container {
            display: flex;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .sidebar {
            width: 200px;
            padding: 15px;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            /* gradient background */
            color: white;
            font-weight: 600;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease;
        }

        .sidebar:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
        }

        .products {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start;
            background-color: black;

            height: calc(100vh - 60px);
            /* full screen height minus header */
            overflow-y: auto;
            /* scrollbar yahi aayega */
        }

        .product {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            width: 200px;
            float: left;
            text-align: center;
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            /* background: #fff; */
            background: linear-gradient(135deg, #bd88f6, #6695e7);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .product img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .product img:hover {
            transform: scale(1.05);
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        /* Modal CSS */
        #product-detail {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: none;
            z-index: 999;
            animation: fadeIn 0.4s ease forwards;
        }

        #detail-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        #detail-box {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            width: 350px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.4s ease forwards;
        }

        #detail-box img {
            width: 300px;
            height: 300px;
            object-fit: cover;
            margin-bottom: 15px;
            border-radius: 10px;
        }

        #detail-box button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            margin-top: 15px;
            border-radius: 5px;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        #detail-box button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translate(-50%, 60%);
                opacity: 0;
            }

            to {
                transform: translate(-50%, -50%);
                opacity: 1;
            }
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #2575fc;
            color: white;
            padding: 12px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            height: 60px;
        }

        .logo {
            margin: 0;
        }

        .search-box input {
            padding: 7px 12px;
            border-radius: 20px;
            border: none;
            outline: none;
            width: 220px;
            transition: 0.3s;
        }

        .search-box input:focus {
            width: 260px;
        }

        p,
        h3 {
            font-weight: 700px !important;
        }
    </style>
</head>

<body>

    <!-- <h2>Products</h2> -->
    <!-- header -->
    <div class="header">
        <h2 class="logo">My Shop</h2>

        <div class="search-box">
            <input type="text" id="search" placeholder="Search products...">
        </div>
    </div>
    <div class="container">


        <!-- Left Filter -->
        <div class="sidebar">

            <?php
            $brandQuery = "SELECT * FROM brand ORDER BY br_name ASC"; // fetch all brands
            $brandResult = mysqli_query($conn, $brandQuery);
            ?>

            <h4>Brand</h4>
            <select style="  border-radius: 7px; font-size: 16px;" id="brand">
                <option value="">All</option>
                <?php while ($brandRow = mysqli_fetch_assoc($brandResult)): ?>
                    <option value="<?php echo htmlspecialchars($brandRow['br_name']); ?>">
                        <?php echo htmlspecialchars($brandRow['br_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <h4>price</h4>
            <select style=" border-radius: 7px;font-size: 16px;" id="price">
                <option value="">All</option>
                <option value="0-500">0 - 500</option>
                <option value="500-1000">500 - 1000</option>
                <option value="1000-5000">1000 - 5000</option>
                <option value="5000-100000">5000-100000 </option>
            </select>

        </div>

        <!-- Pruduct Area -->
        <div class="products">
            <div id="product-list"></div>

            <!-- Modal container for AJAX -->
            <div id="product-detail">
                <div id="detail-overlay"></div>
                <div id="detail-box"></div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function () {

            // Load products with filters
            function loadProducts() {
                var brand = $("#brand").val();
                var price = $("#price").val();
                var search = $("#search").val();

                $.ajax({
                    url: "load_products.php",
                    type: "POST",
                    data: { brand: brand, price: price, search: search },
                    success: function (data) {
                        $("#product-list").html(data);
                    }
                });
            }

            loadProducts();

            $("#brand, #price").change(function () {
                loadProducts();
            });
            $("#search").on("keyup", function () {
                loadProducts();
            });

            // Product details AJAX
            $(document).on('click', '.view-product', function (e) {
                e.preventDefault();
                var productId = $(this).data('id');

                $.ajax({
                    url: 'product_details_ajax.php',
                    type: 'POST',
                    data: { id: productId },
                    success: function (data) {
                        $("#detail-box").html(data);
                        $("#product-detail").fadeIn();
                    }
                });
            });

            // Close modal on button or overlay click
            $(document).on('click', '#close-detail,#detail-overlay', function () {
                $("#product-detail").fadeOut();
            });

        });
    </script>

</body>

</html>