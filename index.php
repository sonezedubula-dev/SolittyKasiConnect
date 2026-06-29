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
    <title>Solitty KasiConnect - Home</title>

    <h2 class="welcome-message">
Welcome to Solitty KasiConnect,
<?php echo $_SESSION["fullname"]; ?>!
</h2>

    <style>
        
        body {
            background: #f8f8f8 ;
            font-family: Arial, Helvetica, sans-serif;
        }
        header{
    
            background: linear-gradient(200deg, #FF4E50, #FF9A00, #F9D423) ;
            color: #333;
        }
        .navigationbar{
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
        }

        nav a {
            color:white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }

        .hero {
            background-image: url(Solitty\ KasiConnect\ logo.jpg);
            background-size: cover;
            background-position: center;
            background-repeat:  no-repeat;
            color:black;
            padding: 90px 25px;
            text-align: center;
        }

        .hero h1 {
            font-size: 45px;
            margin-bottom: 15px;

        }
        .hero p {
            font-size: 20px;
        }

        .hero-buttons a {
            display: inline-block;
            padding: 12px 25px;
            margin: 8px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .shop-button {
            background:#ffffff;
            color: #FF4E50;
            
        }
        .sell-button {
            background:#ffffff;
            color: #FF4E50;
            
        }
        .shop-button:hover {
            background: #F9D423;
            color: #333;
        }
        .sell-button:hover {
            background-color: #F9D423;
            color: #333;

        }
        .search-section {
            background : white;
            padding:30px 20px;
            text-align: center;
        }
        .search-section input {
            width: 60%;
            max-width: 525px;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid;
        }

        .section {
            padding: 45px 25px;
            text-align: center;
        }
        .section h2 {
            color: #FF9A00;
            margin-bottom: 25px;
        }
    
        .categories,
        .products,
        .features {
            display:grid;
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 6px 16px rgba(0,0,0,0,1);
        }
        .card h3 {
            margin-bottom: 10px;
        }
        .prouduct-image {
            width: 100%;
            height:175px;
            border-radius: 12px;
            object-fit: cover;
            margin-bottom: 15px;
            
        }
        .product-image,
.category-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 12px;
}

        .price {
            color: #FF4E50;
            font-weight: bold;
        }
    footer{
        background: #333;
        color: white;
        text-align: center;
        padding: 20px;
    }

    @media (max-width:768px) {
        .navigationbar{
            flex-direction: column;
            gap: 12px;
        }

        nav a{
            margin: 8px;
            display: inline-block;
        }
        .hero h1{
            font-size: 42px;
            margin-bottom: 18px;
            font-weight: bold;
        }
        .hero p {
            font-family: 16px;
            max-width: 750px;
            line-height: 1.6;
        }
        .search-section input{
            width: 90%;
        }
    }
    .welcome-message{
    font-size: 32px;
    font-weight: bold;
    background: linear-gradient( 90deg, #FF4E50, #FF9A00, #F9D423 );
    -webkit-text-fill-color: transparent;
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    animation: glow 2s infinite alternate;
}

@keyframes glow{
    from{
        text-shadow: 0 0 5px rgba(255,154,0,0.5);
    }to{
        text-shadow:
        0 0 10px rgba(255,154,0,0.8),
        0 0 20px rgba(255,78,80,0.8);
    }

}
    
    </style>
    </head>
    <body>

        <header>
    <div class="navigationbar">
<div class="logo">Solitty KasiConnect</div>
<nav>
    <a href="index.php"> Home</a>
    <a href="register.php">Register</a>
    <a href="login.php">Login</a>
    <a href="browse.php">Browse</a>
    <a href="sell.php">Sell Items</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="logout.php">Logout</a>
</nav>
    </div>
        </header>
        <section class="hero">
            <h1>Buy and Sell locally with Confidence</h1>
            <p>
                Solitty KasiConnect connects township buyers and sellers through a secure,
                mobile-friendly C2C marketplace that is designed for local trade.
            </p>
            <div class="hero-buttons">
                <a href="browse.php" class="shop-button">Start Shopping</a>
                <a href="sell.php" class="sell-button">Sell Now</a>
            </div>
        </section>

        <section class="section">
            <h2> Shop by Category</h2>

            <div class="categories">
                <a href="browse.php?category=handmadeproducts" >
                <div class="card">
                   <img src="Handmade & Artisan products.png" class="product-image">
                     <h3>Handmade & Artisan products </h3>
                </a>
                    </div>

                <a href="browse.php?category=fashion">
            <div class="card">
                <img src="Beauty and Fashion.png" class="product-image">
                <h3>Beauty & Fashion</h3>
            </a>
            </div>

                <a href="browse.php?category=food">
            <div class="card">
                <img src="Food and Beverage.png" class="product-image">
                <h3>Food & Beverages</h3>
            </a>
            </div>

                <a href="browse.php?category=electronics">
            <div class="card">
                <img src="Electronicss.jpg" class="product-image">
                <h3>Electronics </h3>
            </a>
            </div>

                <a href="browse.php?category=homeessentials">
            <div class="card">
                <img src="Home Essentils.png" class="product-image">
                <h3>Home Essentials</h3>
            </a>
            </div>

        </section>
    
        <section class="section">
            <h2>Featured Products</h2>
            <div class="products">
                <div class="card">
                    <img src="Handmade african blanket.png" class="product-image">
                    <h3>Handmade Blankets</h3>
                    <p class="price">R275</p>
                    <p>Location: Langa </p>
                </div>
                
                <div class="card">
                    <img src="Screenshot 2026-05-07 192249.jpeg" alt="Bunny Chow(Sphatlo)" class="product-image">
                    <h3>Bunny Chow(Sphatlo)</h3>
                    <p class="price">R45</p>
                    <p>Location: Khayelitsha </p>
                </div>
                <div class="card">
                    <img src="Beauty and Fashion wear.jpg" alt="Streetwear" class="product-image">
                    <h3>Streetwear</h3>
                    <p class="price">R130</p>
                    <p>Location: Gugulethu</p>
                </div>
                <div class="card">
                    <img src="Metalpots.png" alt="home Essentials" class="product-image">
                    <h3>Cookware set</h3>
                    <p class="price">R2500</p>
                    <p>Location: Woodstock</p>
                </div>

                <div class="card">
                    <img src="Electronics-phone.png" alt="Electronics">
                    <h3>Phone</h3>
                    <p class="price">R4500</p>
                </div>
            </div>

        </section>

        <section class="section">
     
            <h2>Why choose Us/</h2>
            <div class="features">
                <div class="card">
            
                  <h3>Safe Trading</h3>
                  <p>Verified accounts help build trust beyween buyers and sellers.</p>
                </div>
            </div>
                <div>
                    <div class="card">
                <h3> Local Marketplace</h3>
                <p>Built to support township entrepreneurs and kasi trade</p>
        
                    </div>
                </div>

        </section>
        <footer>
            <p>&copy; 2026 Solitty KasiConnect. All Rights Reserved.</p>
        </footer>
    
    </body>
</html>