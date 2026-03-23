<?php
include("config/db.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>Car Spare Parts Inventory</title>

<style>
body{
font-family: 'Segoe UI', sans-serif;
margin:0;
background:url("assets/images/what.jpeg");
background-size:cover;
background-position:center;
}

/* OVERLAY */
.overlay{
background:linear-gradient(to right, rgba(0,0,0,0.85), rgba(0,0,0,0.6));
min-height:100vh;
padding:30px;
}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
align-items:center;
color:white;
margin-bottom:30px;
}

.navbar h2{
margin:0;
font-size:26px;
}

.navbar a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:bold;
transition:0.3s;
}

.navbar a:hover{
color:#ff4d4d;
}

/* TITLE */
.title{
text-align:center;
color:white;
font-size:45px;
margin-bottom:20px;
}

/* SEARCH */
.search-container{
text-align:center;
margin-bottom:30px;
}

.search-container input{
width:320px;
padding:12px;
border-radius:25px;
border:none;
outline:none;
font-size:16px;
box-shadow:0 4px 10px rgba(0,0,0,0.3);
}

/* GRID */
.parts-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
gap:25px;
}

/* CARD */
.part-card{
background:white;
border-radius:15px;
overflow:hidden;
text-align:center;
box-shadow:0 10px 25px rgba(0,0,0,0.3);
transition:0.4s;
position:relative;
}

.part-card:hover{
transform:translateY(-10px) scale(1.02);
}

/* IMAGE */
.part-card img{
width:100%;
height:180px;
object-fit:cover;
}

/* TEXT */
.part-card h3{
margin:10px;
color:#004aad;
font-size:20px;
}

.part-card p{
color:#555;
padding:0 10px;
font-size:14px;
}

/* STOCK BADGE */
.stock{
position:absolute;
top:10px;
left:10px;
background:#28a745;
color:white;
padding:5px 10px;
border-radius:20px;
font-size:12px;
}

.stock.low{
background:orange;
}

/* BUTTON */
button{
background:linear-gradient(to right,#c00000,#004aad);
color:white;
border:none;
padding:10px 15px;
margin:12px;
border-radius:20px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
opacity:0.9;
}
</style>
</head>

<body>

<div class="overlay">

<!-- NAVBAR -->
<div class="navbar">
<h2>NCYMOTORS</h2>

<div>
<a href="index.php">Home</a>
<a href="services.php">Services</a>
<a href="inventory.php">Inventory</a>
<a href="contact.php">Contact</a>
</div>
</div>

<h1 class="title">Spare Parts Inventory</h1>

<!-- SEARCH -->
<div class="search-container">
<input type="text" id="searchBar" placeholder="Search spare parts...">
</div>

<div class="parts-grid" id="partsGrid">

<!-- PARTS -->

<div class="part-card">
<img src="assets/images/da.jpeg">
<span class="stock">In Stock</span>
<h3>Engine</h3>
<p>High quality car engine</p>
<button onclick="requestPart('Engine')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/mir.jpeg">
<span class="stock">In Stock</span>
<h3>Head Lamp</h3>
<p>Durable car head lamp</p>
<button onclick="requestPart('Head Lamp')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/net.jpeg">
<span class="stock">In Stock</span>
<h3>Engine Plug</h3>
<p>Strong engine plug</p>
<button onclick="requestPart('Engine Plug')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/nit.jpeg">
<span class="stock">In Stock</span>
<h3>Crank Shaft</h3>
<p>Strong crank shaft</p>
<button onclick="requestPart('Crank Shaft')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/pat.jpeg">
<span class="stock low">Low Stock</span>
<h3>Brake Pad</h3>
<p>High performance brake pad</p>
<button onclick="requestPart('Brake Pad')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/sa.jpeg">
<span class="stock">In Stock</span>
<h3>Car Battery</h3>
<p>Strong car battery</p>
<button onclick="requestPart('Car Battery')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/door.jpeg">
<span class="stock">In Stock</span>
<h3>Car Door</h3>
<p>Strong car doors</p>
<button onclick="requestPart('Car Door')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/shell.jpeg">
<span class="stock">In Stock</span>
<h3>Engine Oil</h3>
<p>High quality oil</p>
<button onclick="requestPart('Engine Oil')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/15.jpeg">
<span class="stock">In Stock</span>
<h3>Wheel End</h3>
<p>Durable wheel component</p>
<button onclick="requestPart('Wheel End')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/wha.jpeg">
<span class="stock">In Stock</span>
<h3>Shock Absorber</h3>
<p>Strong suspension system</p>
<button onclick="requestPart('Shock Absorber')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/window.jpeg">
<span class="stock">In Stock</span>
<h3>Window Glass</h3>
<p>Clear durable glass</p>
<button onclick="requestPart('Window Glass')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/13.jpeg">
<span class="stock">In Stock</span>
<h3>Windshield</h3>
<p>High quality windshield</p>
<button onclick="requestPart('Windshield')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/widh.jpeg">
<span class="stock">In Stock</span>
<h3>Car Tires</h3>
<p>Strong durable tires</p>
<button onclick="requestPart('Car Tires')">Request</button>
</div>

<!-- NEW PARTS -->

<div class="part-card">
<img src="assets/images/streering.jpeg">
<span class="stock">In Stock</span>
<h3>Steering Wheel</h3>
<p>Smooth and durable steering</p>
<button onclick="requestPart('Steering Wheel')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/car lamp.jpeg">
<span class="stock">In Stock</span>
<h3>Car Lamp</h3>
<p>Bright lighting system</p>
<button onclick="requestPart('Car Lamp')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/ex.jpeg">
<span class="stock">In Stock</span>
<h3>Car Horn</h3>
<p>Loud and clear horn</p>
<button onclick="requestPart('Car Horn')">Request</button>
</div>

<div class="part-card">
<img src="assets/images/horn.jpeg">
<span class="stock low">Low Stock</span>
<h3>Exhaust Pipe</h3>
<p>Heat resistant exhaust</p>
<button onclick="requestPart('Exhaust Pipe')">Request</button>
</div>

</div>
</div>

<script>

// SEARCH
document.getElementById("searchBar").addEventListener("keyup", function(){
let filter = this.value.toLowerCase();
let cards = document.querySelectorAll(".part-card");

cards.forEach(card => {
let text = card.innerText.toLowerCase();
card.style.display = text.includes(filter) ? "" : "none";
});
});

// REQUEST
function requestPart(part){
alert(part + " request sent. Our mechanic will confirm availability.");
}

</script>

</body>
</html>