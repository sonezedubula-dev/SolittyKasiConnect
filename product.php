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

<title>Product Details - Solitty KasiConnect</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f8f8f8;
color:#333;
}

header{
background:linear-gradient(
200deg,
#FF4E50,
#FF9A00,
#F9D423
);
padding:15px 30px;
}

.navigationbar{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
}

.logo{
font-size:28px;
font-weight:bold;
}

nav a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:bold;
}

nav a:hover{
text-decoration:underline;
}

.product-container{

max-width:1100px;
margin:50px auto;

background:white;

padding:30px;

border-radius:18px;

display:grid;

grid-template-columns:1fr 1fr;

gap:40px;

box-shadow:
0 6px 16px
rgba(0,0,0,0.1);

}

.product-image{

width:100%;
height:420px;

object-fit:cover;

border-radius:15px;

}

.product-info h1{

color:#FF4E50;

margin-bottom:10px;

}

.price{

font-size:28px;

font-weight:bold;

color:#FF4E50;

margin:15px 0;

}

.location,
.seller{

font-size:17px;

margin-bottom:10px;

}

.description{

margin:20px 0;

line-height:1.6;

}

.buttons{

margin-top:25px;

}

.btn{

padding:12px 20px;

border:none;

border-radius:8px;

font-weight:bold;

cursor:pointer;

text-decoration:none;

display:inline-block;

margin-right:10px;

}

.message-btn{

background:#FF4E50;

color:white;

}

.message-btn:hover{

background:#FF9A00;

}

.back-btn{

background:#333;

color:white;

}

.back-btn:hover{

background:black;

}

#message-box{

display:none;

margin-top:25px;

padding:20px;

background:#f4f4f4;

border-radius:12px;

box-shadow:
0 3px 8px
rgba(0,0,0,0.1);

}

#message-box h3{

margin-bottom:12px;

color:#FF4E50;

}

#buyer-message{

width:100%;

height:110px;

padding:12px;

margin:12px 0;

border:1px solid #ccc;

border-radius:8px;

resize:none;

}

footer{

background:#333;

color:white;

text-align:center;

padding:20px;

margin-top:50px;

}

@media(max-width:768px){

.product-container{

grid-template-columns:1fr;

}

.navigationbar{

flex-direction:column;

gap:10px;

}

nav a{

margin:8px;

display:inline-block;

}

.product-image{

height:300px;

}

}

</style>

</head>

<body>

<header>

<div class="navigationbar">

<div class="logo">

Solitty KasiConnect

</div>

<nav>

<a href="index.php">Home</a>

<a href="browse.php">Browse</a>

<a href="sell.php">Sell Items</a>

<a href="login.php">Login</a>

</nav>

</div>

</header>

<section class="product-container">

<div>

<img
id="product-image"
class="product-image"
alt="Product">

</div>

<div class="product-info">

<h1 id="product-name"></h1>

<p
class="price"
id="product-price">
</p>

<p class="location">

<strong>Location:</strong>

<span id="product-location"></span>

</p>

<p class="seller">

<strong>Seller:</strong>

<span id="product-seller"></span>

</p>

<div class="description">

<p id="product-description"></p>

</div>

<div class="buttons">

<button

class="btn message-btn"

onclick="openMessageBox()">

Message Seller

</button>

<a

href="browse.php"

class="btn back-btn">

Back to Browse

</a>

</div>

<div id="message-box">

<h3>

Send Message

</h3>

<p>

Seller:

<strong id="seller-name"></strong>

</p>

<textarea

id="buyer-message"

placeholder=

"Type your message here...">

</textarea>

<button

class="btn message-btn"

onclick="sendMessage()">

Send Message

</button>

</div>

</div>

</section>

<footer>

<p>

&copy; 2026 Solitty KasiConnect

</p>

</footer>

<script>

const products={

bunnychow:{
name:"Bunny Chow (Sphatlo)",
price:"R45",
image:"Screenshot 2026-05-07 192249.jpeg",
location:"Khayelitsha",
seller:"Mama Nandi Foods",
description:"Fresh township bunny chow made with local ingredients."

},

blanket:{
name:"Handmade Blanket",
price:"R275",
image:"Handmade african blanket.png",
location:"Langa",
seller:"Thobeka Crafts",
description:"Beautiful handmade blanket perfect for winter."

},

phone:{
name:"Phone",
price:"R4500",
image:"Electronics-phone.png",
location:"Cape Town",
seller:"Fix-Tech Hub",
description:"Smartphone in excellent condition."

},

cookware: {
        name: "Cookware Set",
        price: "R2500",
        image: "Metalpots.png",
        location: "Goodwood",
        seller: " Angels Kitchen World",
        description: "Premium cookware set suitable for modern kitchens."
},


streetwear:{
name:"Streetwear",
price:"R130",
image:"Beauty and Fashion wear.jpg",
location:"Gugulethu",
seller:"Samkelo Urban Fashion",
description:
"Stylish township streetwear."

},

laptop: {
        name: "Microsoft Laptop",
        price: "R15500",
        image: "Electronics-laptop.png",
        location: "Cape Town",
        seller: "Fix-Tech Solutions",
        description: "Powerful laptop perfect for students and professionals."
    },

    heater: {
        name: "Electric Heater",
        price: "R220",
        image: "Home essentials-Electric Heater.png",
        location: "Woodstock",
        seller: "Diddy Home Comfort",
        description: "Portable electric heater ideal for winter seasons."
    },

    earrings: {
        name: "Unisex Earrings",
        price: "R79",
        image: "Beauty and Fashion wear- earringspng.png",
        location: "Gugulethu",
        seller: "Beauty Hub",
        description: "Fashionable unisex earrings for everyday wear."
    },

    makeupset: {
        name: "3 in 1 Makeup Palette",
        price: "R160",
        image: "Beauty and Fashion wear- Makeup set.jpg.png",
        location: "Gugulethu",
        seller: "Nene Beauty Centre",
        description: "Take beauty to the next echelon."
    }

};

const params=
new URLSearchParams(
window.location.search
);

const key=
params.get("product");

const product=
products[key];

if(!product){

window.location.href=
"browse.html";

}

document.getElementById(
"product-name"
).innerText=
product.name;

document.getElementById(
"product-price"
).innerText=
product.price;

document.getElementById(
"product-image"
).src=
product.image;

document.getElementById(
"product-location"
).innerText=
product.location;

document.getElementById(
"product-seller"
).innerText=
product.seller;

document.getElementById(
"product-description"
).innerText=
product.description;

function openMessageBox(){

document.getElementById(
"message-box"
).style.display=
"block";

document.getElementById(
"seller-name"
).innerText=
product.seller;

}

function sendMessage(){

let message=

document.getElementById(
"buyer-message"
).value.trim();

if(message===""){

alert(
"Type a message first.");

return;

}

alert(
"Message sent to " +product.seller);

document.getElementById(
"buyer-message"
).value="";

}

</script>

</body>

</html>