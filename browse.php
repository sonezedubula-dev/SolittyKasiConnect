<?php
session_start();

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Products - Solitty KasiConnect</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: #f8f8f8;
            color: #333;
        }

        header {
            background: linear-gradient(200deg, #FF4E50, #FF9A00, #F9D423);
            padding: 15px 30px;
        }

        .navigationbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .browse-header {
            text-align: center;
            padding: 45px 20px;
            background: white;
        }

        .browse-header h1 {
            color: #FF4E50;
            margin-bottom: 10px;
        }

        .browse-header p {
            color: #666;
        }

        .filter-section {
            text-align: center;
            padding: 20px;
        }

        .filter-section input {
            width: 60%;
            max-width: 500px;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 18px;
            border-radius: 15px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
        }

        .product-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        .price {
            color: #FF4E50;
            font-weight: bold;
            font-size: 18px;
            margin: 8px 0;
        }

        .category-label {
            font-size: 13px;
            color: #777;
            margin-bottom: 8px;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            background: #FF4E50;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #FF9A00;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .navigationbar {
                flex-direction: column;
                gap: 12px;
            }

            nav a {
                margin: 8px;
                display: inline-block;
            }

            .filter-section input {
                width: 90%;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="navigationbar">
        <div class="logo">Solitty KasiConnect</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            <a href="browse.php">Browse</a>
            <a href="sell.php">Sell Items</a>
        </nav>
    </div>
</header>

<section class="browse-header">
    <h1 id="page-title">Browse Products</h1>
    <p>Find local products from township sellers and small businesses.</p>
</section>

<section class="filter-section">
    <input type="text" id="searchInput" placeholder="Search for products..." onkeyup="searchProducts()">
</section>


<section class="products" id="productList">

     
    <div class="card product-card" data-category="handmadeproducts">
        <img src="Handmade african blanket.png" alt="Handmade blanket" class="product-image">
        <p class="category-label">Handmade & Artisan Products</p>
        <h3>Handmade Blanket</h3>
        <p class="price">R275</p>
        <p>Location: Harare</p>
         <a href="product.php?product=blanket" class="btn">View Product</a>
        
    </div>

 <div class="card product-card" data-category="handmadeproducts">
        <img src="Handmade & Artisan products-Clay vessels.png" alt="Clay Vesssels" class="product-image">
        <p class="category-label">Handmade & Artisan Products</p>
        <h3> 20pcs African Clay Vessels</h3>
        <p class="price">R2050</p>
        <p>Location: Langa</p>
        <button class="btn" onclick="viewProduct('Clay Vessels')">View Product</button>
    </div>

    <div class="card product-card" data-category="handmadeproducts">
        <img src="Handmade & Artisan products-Wall Art.png" alt="African painting" class="product-image">
        <p class="category-label">Handmade & Artisan Products</p>
        <h3> Faces of Africa painting</h3>
        <p class="price">R2100</p>
        <p>Location: Zwelitsha</p>
        <button class="btn" onclick="viewProduct('African painting')">View Product</button>
    </div>

     <div class="card product-card" data-category="handmadeproducts">
        <img src="Handmade & Artisan products-grass craft.png" alt="Grass Vase" class="product-image">
        <p class="category-label">Handmade & Artisan Products</p>
        <h3> 3pc Handmade Seagrass woven vases</h3>
        <p class="price">R279</p>
        <p>Location: Langa</p>
        <button class="btn" onclick="viewProduct('Grass Vase')">View Product</button>
    </div>


   
    <div class="card product-card" data-category="food">
        <img src="Screenshot 2026-05-07 192249.jpeg" alt="Bunny Chow" class="product-image">
        <p class="category-label">Food & Beverages</p>
        <h3>Bunny Chow (Sphatlo)</h3>
        <p class="price">R45</p>
        <p>Location: Khayelitsha</p>
         <a href="product.php?product=bunnychow" class="btn">View Product

         </a>
    </div>
    
    <div class="card product-card" data-category="food">
        <img src="Food & Beverages- Mogodu.png" alt="Mogodu" class="product-image">
        <p class="category-label">Food & Beverages</p>
        <h3>Mala Mogodu</h3>
        <p class="price">R160</p>
        <p>Location: </p>
        <button class="btn" onclick="viewProduct('Mogodu')">View Product</button>
    </div>

    <div class="card product-card" data-category="food">
        <img src="Food& Beverage -Amaqina.png" alt="Chicken Feet" class="product-image">
        <p class="category-label">Food & Beverages</p>
        <h3>Amanqina Enkukhu (Chicken feet)</h3>
        <p class="price">R25</p>
        <p>Location: Gugulethu</p>
        <button class="btn" onclick="viewProduct('Chicken Feet')">View Product</button>
    </div>

<div class="card product-card" data-category="food">
        <img src="Food & Beverage- drinks.png"alt="Fizzy Drinks" class="product-image">
        <p class="category-label">Food & Beverages</p>
        <h3>SA Fizzy Drinks</h3>
        <p class="price">R15 - R29</p>
        <p>Location: Bellville</p>
        <button class="btn" onclick="viewProduct('Fizzy Drinks')">View Product</button>
    </div>


    
    <div class="card product-card" data-category="fashion">
        <img src="Beauty and Fashion wear.jpg" alt="Streetwear" class="product-image">
        <p class="category-label">Beauty & Fashion</p>
        <h3>Streetwear</h3>
        <p class="price">R130</p>
        <p>Location: Gugulethu</p>
        <a href="product.php?product=streetwear" class="btn"> 
            View Product
        </a>
    </div>

    
 <div class="card product-card" data-category="fashion">
        <img src="Beauty and Fashion wear- Makeup set.jpg.png" alt="Makeup set" class="product-image">
        <p class="category-label">Beauty & Fashion</p>
        <h3>3 in 1 Makeup Palette</h3>
        <p class="price">R160</p>
        <p>Location: Gugulethu</p>
        <a href="product.php?product=makeupset" class="btn">
            View Product
        </a>
    </div>

     <div class="card product-card" data-category="fashion">
        <img src="Beauty and Fashion wear- earringspng.png" alt="Earrings" class="product-image">
        <p class="category-label">Beauty & Fashion</p>
        <h3>Unisex 16set earrings</h3>
        <p class="price">R79</p>
        <p>Location: Gugulethu</p>
        <button class="btn" onclick="viewProduct('Earrings')">View Product</button>
    </div>

     <div class="card product-card" data-category="fashion">
        <img src="Beauty and Fashion-Jersey.png" alt="Hoodie" class="product-image">
        <p class="category-label">Beauty & Fashion</p>
        <h3>Streetwear Hoodie</h3>
        <p class="price">R350</p>
        <p>Location: Muizenburg</p>
        <button class="btn" onclick="viewProduct('Hoodie')">View Product</button>
    </div>

     <div class="card product-card" data-category="fashion">
        <img src="Beauty and Fashion wear.jpg" alt="Sweatpants" class="product-image">
        <p class="category-label">Beauty & Fashion</p>
        <h3>3pcs Sweatpants</h3>
        <p class="price">R565</p>
        <p>Location: Muizenburg</p>
        <button class="btn" onclick="viewProduct('Sweatpants')">View Product</button>
    </div>



    <div class="card product-card" data-category="homeessentials">
        <img src="Metalpots.png" alt="Cookware set" class="product-image">
        <p class="category-label">Home Essentials</p>
        <h3>Cookware Set</h3>
        <p class="price">R2500</p>
        <p>Location: Goodwood</p>
        <a href="product.php?product=cookware" class="btn">
    View Product
        </a>
    </div>

<div class="card product-card" data-category="homeessentials">
        <img src="Home essentials-Bed Covers.png" alt="Bed set" class="product-image">
        <p class="category-label">Home Essentials</p>
        <h3>Flower Duvet cover and 4 pillow cases</h3>
        <p class="price">R2500</p>
        <p>Location: Parow</p>
        <button class="btn" onclick="viewProduct('Bed set')">View Product</button>
    </div>

    <div class="card product-card" data-category="homeessentials">
        <img src="Home essentials-Breakfast pack.png" alt="Stainless Steel pack " class="product-image">
        <p class="category-label">Home Essentials</p>
        <h3>Royal Breakfast Pack</h3>
        <p class="price">R1195</p>
        <p>Location: Woodstock</p>
        <button class="btn" onclick="viewProduct('Stainless Steel pack')">View Product</button>
    </div>

    <div class="card product-card" data-category="homeessentials">
        <img src="Home essentials-Electric Heater.png" alt="Heater" class="product-image">
        <p class="category-label">Home Essentials</p>
        <h3>Electric 2 Bars Heater</h3>
        <p class="price">R220</p>
        <p>Location: Woodstock</p>
        <button class="btn" onclick="viewProduct('Heater')">View Product</button>
    </div>


    
    <div class="card product-card" data-category="electronics">
        <img src="Electronics-phone.png" alt="Phone" class="product-image">
        <p class="category-label">Electronics</p>
        <h3>Phone</h3>
        <p class="price">R4500</p>
        <p>Location: Cape Town</p>
        <a href="product.php?product=phone" class="btn">
            View Product</a>
    </div>

    <div class="card product-card" data-category="electronics">
        <img src="Electronics-laptop.png" alt="Laptop" class="product-image">
        <p class="category-label">Electronics</p>
        <h3>Microsoft laptop</h3>
        <p class="price">R15500</p>
        <p>Location: Cape Town</p>
         <a href="product.php?product=laptop" class="btn">
            View Product
         </a>
    </div>

    <div class="card product-card" data-category="electronics">
        <img src="Electronics-Gaming set.png" alt="Gaming set" class="product-image">
        <p class="category-label">Electronics</p>
        <h3>Wired Gaming keyboard and Rainbow LED Mouse Headset Combo</h3>
        <p class="price">R875</p>
        <p>Location: Goodwood</p>
        <button class="btn" onclick="viewProduct('Gaming set')">View Product</button>
    </div>

    <div class="card product-card" data-category="electronics">
        <img src="Electronics- Wifi.png" alt="Wifi" class="product-image">
        <p class="category-label">Electronics</p>
        <h3>4G Mobile Wi-fi Router</h3>
        <p class="price">R699</p>
        <p>Location: Parow</p>
        <button class="btn" onclick="viewProduct('Wifi')">View Product</button>
    </div>

</section>

<footer>
    <p>&copy; 2026 Solitty KasiConnect. All Rights Reserved.</p>
</footer>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const selectedCategory = urlParams.get("category");

    const pageTitle = document.getElementById("page-title");
    const productCards = document.querySelectorAll(".product-card");

    const categoryNames = {
        handmadeproducts: "Handmade & Artisan Products",
        fashion: "Beauty & Fashion",
        food: "Food & Beverages",
        electronics: "Electronics",
        homeessentials: "Home Essentials"
    };

    if (selectedCategory) {
        pageTitle.innerText = categoryNames[selectedCategory] || "Browse Products";

        productCards.forEach(card => {
            if (card.dataset.category !== selectedCategory) {
                card.style.display = "none";
            }
        });
    }

    function searchProducts() {
        let input = document.getElementById("searchInput").value.toLowerCase();

        productCards.forEach(card => {
            let productName = card.querySelector("h3").innerText.toLowerCase();
            let category = card.querySelector(".category-label").innerText.toLowerCase();

            if (productName.includes(input) || category.includes(input)) {
                card.style.display = "block";
            } else {
                card.style.display = "none";
            }
        });
    }
    function viewProduct(productName) {
        alert(productName + " selected. Product details page will open here.");
    }
</script>

</body>
</html>