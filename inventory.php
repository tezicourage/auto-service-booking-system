<?php
include("config/db.php");
// ✅ Include Header
include("includes/header.php");
?>

<style>
/* ===== INVENTORY SPECIFIC CSS ===== */
.inventory-bg {
    background: url("assets/images/what.jpeg") center/cover fixed;
    margin: 0;
    padding: 0;
}
.overlay { background: linear-gradient(to right, rgba(0,0,0,0.85), rgba(0,0,0,0.6)); min-height: 100vh; padding: 50px 30px; }
.title { text-align: center; color: white; font-size: 45px; margin-bottom: 20px; }
.search-container { text-align: center; margin-bottom: 40px; }
.search-container input { width: 100%; max-width: 400px; padding: 15px; border-radius: 30px; border: none; outline: none; font-size: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); font-family: inherit;}

.parts-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 25px; max-width: 1200px; margin: auto;}
.part-card { background: white; border-radius: 15px; overflow: hidden; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); transition: 0.4s; position: relative; }
.part-card:hover { transform: translateY(-10px) scale(1.02); }
.part-card img { width: 100%; height: 180px; object-fit: cover; border-bottom: 3px solid #c0392b;}
.part-card h3 { margin: 15px 10px 5px 10px; color: #004aad; font-size: 20px; }
.part-card p { color: #555; padding: 0 10px; font-size: 14px; margin-bottom: 15px;}
.stock { position: absolute; top: 10px; left: 10px; background: #28a745; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;}
.stock.low { background: #ff9800; }
.part-card button { background: linear-gradient(to right, #c00000, #e74c3c); color: white; border: none; padding: 10px 20px; margin-bottom: 20px; border-radius: 20px; cursor: pointer; font-weight: bold; transition: 0.3s; width: 80%;}
.part-card button:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(192,0,0,0.4); }
</style>

<div class="inventory-bg">
    <div class="overlay">
        <h1 class="title">Spare Parts Inventory</h1>

        <div class="search-container">
            <input type="text" id="searchBar" placeholder="🔍 Search spare parts...">
        </div>

        <div class="parts-grid" id="partsGrid">
            <!-- PARTS LIST -->
            <div class="part-card">
                <img src="assets/images/da.jpeg">
                <span class="stock">In Stock</span>
                <h3>Engine</h3>
                <p>High quality car engine</p>
                <button onclick="requestPart('Engine')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/mir.jpeg">
                <span class="stock">In Stock</span>
                <h3>Head Lamp</h3>
                <p>Durable car head lamp</p>
                <button onclick="requestPart('Head Lamp')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/net.jpeg">
                <span class="stock">In Stock</span>
                <h3>Engine Plug</h3>
                <p>Strong engine plug</p>
                <button onclick="requestPart('Engine Plug')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/nit.jpeg">
                <span class="stock">In Stock</span>
                <h3>Crank Shaft</h3>
                <p>Strong crank shaft</p>
                <button onclick="requestPart('Crank Shaft')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/pat.jpeg">
                <span class="stock low">Low Stock</span>
                <h3>Brake Pad</h3>
                <p>High performance brake pad</p>
                <button onclick="requestPart('Brake Pad')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/sa.jpeg">
                <span class="stock">In Stock</span>
                <h3>Car Battery</h3>
                <p>Strong car battery</p>
                <button onclick="requestPart('Car Battery')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/door.jpeg">
                <span class="stock">In Stock</span>
                <h3>Car Door</h3>
                <p>Strong car doors</p>
                <button onclick="requestPart('Car Door')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/shell.jpeg">
                <span class="stock">In Stock</span>
                <h3>Engine Oil</h3>
                <p>High quality oil</p>
                <button onclick="requestPart('Engine Oil')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/15.jpeg">
                <span class="stock">In Stock</span>
                <h3>Wheel End</h3>
                <p>Durable wheel component</p>
                <button onclick="requestPart('Wheel End')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/wha.jpeg">
                <span class="stock">In Stock</span>
                <h3>Shock Absorber</h3>
                <p>Strong suspension system</p>
                <button onclick="requestPart('Shock Absorber')">Request Part</button>
            </div>
            <div class="part-card">
                <img src="assets/images/widh.jpeg">
                <span class="stock">In Stock</span>
                <h3>Car Tires</h3>
                <p>Strong durable tires</p>
                <button onclick="requestPart('Car Tires')">Request Part</button>
            </div>
        </div>
    </div>
</div>

<script>
// SEARCH LOGIC
document.getElementById("searchBar").addEventListener("keyup", function(){
    let filter = this.value.toLowerCase();
    let cards = document.querySelectorAll(".part-card");
    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(filter) ? "" : "none";
    });
});

function requestPart(part){
    alert(part + " request sent. Our mechanic will confirm availability.");
}
</script>

<?php include("includes/footer.php"); ?>