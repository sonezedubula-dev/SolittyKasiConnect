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

    <title>Sell Items - Solitty KasiConnect</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: #f8f8f8;
            color: #333;
        }

        header{
            background: linear-gradient(200deg,#FF4E50,#FF9A00,#F9D423);
            padding: 15px 30px;
        }

        .navigationbar{
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo{
            font-size: 28px;
            font-weight: bold;
        }

        nav a{
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        nav a:hover{
            text-decoration: underline;
        }

        .sell-header{
            text-align: center;
            padding: 50px 20px;
            background: white;
        }

        .sell-header h1{
            color: #FF4E50;
            margin-bottom: 15px;
        }

        .sell-header p{
            color: #666;
            max-width: 700px;
            margin: auto;
            line-height: 1.6;
        }

        .sell-form-container{
            max-width: 850px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .form-group{
            margin-bottom: 20px;
        }

        label{
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input,
        textarea,
        select{
            width: 100%;
            padding: 13px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        textarea{
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn{
            background: #FF4E50;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        .submit-btn:hover{
            background: #FF9A00;
        }

        footer{
            background: #333;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }

        @media(max-width:768px){

            .navigationbar{
                flex-direction: column;
                gap: 10px;
            }

            nav a{
                display: inline-block;
                margin: 8px;
            }

            .sell-form-container{
                margin: 20px;
                padding: 25px;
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
            <a href="browse.php">Browse</a>
            <a href="sell.php">Sell Items</a>
            <a href="login.php">Login</a>
        </nav>

    </div>

</header>


<section class="sell-header">

    <h1>Sell Your Product</h1>

    <p>
        Reach local township buyers by listing your products on
        Solitty KasiConnect.
    </p>

</section>



<section class="sell-form-container">

    <form id="sellForm">

        <div class="form-group">

            <label>Product Name</label>

            <input type="text" placeholder="Enter product name" required>

        </div>


        <div class="form-group">

            <label>Category</label>

            <select required>

                <option value="">Select Category</option>

                <option>Handmade & Artisan Products</option>

                <option>Food & Beverages</option>

                <option>Beauty & Fashion</option>

                <option>Electronics</option>

                <option>Home Essentials</option>

            </select>

        </div>


        <div class="form-group">

            <label>Price</label>

            <input type="text" placeholder="Enter price" required>

        </div>


        <div class="form-group">

            <label>Location</label>

            <input type="text" placeholder="Enter location" required>

        </div>


        <div class="form-group">

            <label>Upload Product Image</label>

            <input type="file">

        </div>


        <div class="form-group">

            <label>Product Description</label>

            <textarea placeholder="Write product description here..."></textarea>

        </div>


        <button type="submit" class="submit-btn">
            Post Product
        </button>

    </form>

</section>



<footer>

    <p>&copy; 2026 Solitty KasiConnect. All Rights Reserved.</p>

</footer>



<script>

document.getElementById("sellForm").addEventListener("submit", function(event){

    event.preventDefault();

    alert("Product submitted successfully!");

});

</script>

</body>
</html>