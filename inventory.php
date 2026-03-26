<?php
include("config/db.php");
// ✅ Include Header
include("includes/header.php");
?>

<style>
/* ==========================================
   REUSABLE DESIGN SYSTEM (CSS VARIABLES)
   ========================================== */
:root {
    --primary-blue: #004aad;
    --primary-red: #c0392b;
    --accent-red: #e74c3c;
    --success-green: #28a745;
    --warning-orange: #ff9800;
    --white: #ffffff;
    --text-muted: #555;
    --shadow-light: 0 4px 15px rgba(0,0,0,0.1);
    --shadow-heavy: 0 10px 30px rgba(0,0,0,0.3);
    --radius-lg: 15px;
    --radius-sm: 8px;
    --transition: all 0.3s ease;
}

/* ==========================================
   PAGE LAYOUT & BACKGROUND
   ========================================== */
.inventory-container {
    position: relative;
    background: url("assets/images/what.jpeg") center/cover no-repeat fixed;
    min-height: 100vh;
}

/* Dark Overlay to make content pop */
.inventory-overlay {
    background: linear-gradient(to right, rgba(0,0,0,0.85), rgba(0,0,0,0.65));
    min-height: 100vh;
    padding: 60px 5%;
}

.inventory-title {
    text-align: center;
    color: var(--white);
    font-size: clamp(30px, 5vw, 48px);
    margin-bottom: 20px;
    font-weight: 700;
}

/* ==========================================
   MODERN SEARCH BAR
   ========================================== */
.search-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 50px;
}

.search-wrapper input {
    width: 100%;
    max-width: 450px;
    padding: 15px 25px;
    border-radius: 40px;
    border: none;
    outline: none;
    font-size: 16px;
    font-family: inherit;
    box-shadow: var(--shadow-heavy);
    transition: var(--transition);
}

.search-wrapper input:focus {
    box-shadow: 0 0 0 5px rgba(192, 57, 43, 0.3);
}

/* ==========================================
   RESPONSIVE PARTS GRID
   ========================================== */
.parts-grid {
    display: grid;
    /* repeat(auto-fit) makes it automatically responsive */
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1300px;
    margin: 0 auto;
}

/* --- PART CARD COMPONENT --- */
.part-card {
    background: var(--white);
    border-radius: var(--radius-lg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-light);
    transition: var(--transition);
    position: relative;
}

.part-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--shadow-heavy);
}

.part-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 4px solid var(--primary-red);
}

.part-content {
    padding: 20px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.part-card h3 {
    margin: 0 0 10px 0;
    color: var(--primary-blue);
    font-size: 20px;
    font-weight: 600;
}

.part-card p {
    color: var(--text-muted);
    font-size: 14px;
    margin-bottom: 20px;
    line-height: 1.4;
}

/* --- BADGES --- */
.stock-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--success-green);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.stock-badge.low {
    background: var(--warning-orange);
}

/* --- REUSABLE BUTTON --- */
.btn-request {
    margin-top: auto;
    background: linear-gradient(135deg, var(--primary-red), var(--accent-red));
    color: var(--white);
    border: none;
    padding: 12px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-weight: 700;
    font-size: 14px;
    transition: var(--transition);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-request:hover {
    filter: brightness(1.1);
    transform: scale(1.02);
}

/* ==========================================
   MOBILE MEDIA QUERIES
   ========================================== */
@media (max-width: 768px) {
    .inventory-overlay {
        padding: 40px 20px;
    }
    
    .inventory-container {
        background-attachment: scroll; /* Fixed backgrounds jitter on mobile */
    }

    .parts-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }
}
</style>

<div class="inventory-container">
    <div class="inventory-overlay">
        
        <h1 class="inventory-title">Spare Parts Inventory</h1>

        <div class="search-wrapper">
            <input type="text" id="searchBar" placeholder="🔍 Search by name or category...">
        </div>

        <div class="parts-grid" id="partsGrid">
            
            <!-- PART: Engine -->
            <div class="part-card">
                <span class="stock-badge">In Stock</span>
                <img src="assets/images/da.jpeg" alt="Engine">
                <div class="part-content">
                    <h3>Engine Block</h3>
                    <p>High quality durable car engine compatible with most sedans.</p>
                    <button class="btn-request" onclick="requestPart('Engine Block')">Request Info</button>
                </div>
            </div>

            <!-- PART: Head Lamp -->
            <div class="part-card">
                <span class="stock-badge">In Stock</span>
                <img src="assets/images/mir.jpeg" alt="Head Lamp">
                <div class="part-content">
                    <h3>LED Head Lamp</h3>
                    <p>Crystal clear durability with advanced night-vision lighting.</p>
                    <button class="btn-request" onclick="requestPart('LED Head Lamp')">Request Info</button>
                </div>
            </div>

            <!-- PART: Brake Pad -->
            <div class="part-card">
                <span class="stock-badge low">Low Stock</span>
                <img src="assets/images/pat.jpeg" alt="Brake Pad">
                <div class="part-content">
                    <h3>Performance Brake Pads</h3>
                    <p>High performance ceramic pads for maximum safety.</p>
                    <button class="btn-request" onclick="requestPart('Brake Pads')">Request Info</button>
                </div>
            </div>

            <!-- PART: Battery -->
            <div class="part-card">
                <span class="stock-badge">In Stock</span>
                <img src="assets/images/sa.jpeg" alt="Car Battery">
                <div class="part-content">
                    <h3>Heavy Duty Battery</h3>
                    <p>Long lasting 12V battery with 2 years warranty.</p>
                    <button class="btn-request" onclick="requestPart('Car Battery')">Request Info</button>
                </div>
            </div>

            <!-- PART: Tires -->
            <div class="part-card">
                <span class="stock-badge">In Stock</span>
                <img src="assets/images/widh.jpeg" alt="Car Tires">
                <div class="part-content">
                    <h3>All-Terrain Tires</h3>
                    <p>Strong durable tires for bumpy roads and long distance.</p>
                    <button class="btn-request" onclick="requestPart('Car Tires')">Request Info</button>
                </div>
            </div>

            <!-- PART: Shock Absorber -->
            <div class="part-card">
                <span class="stock-badge">In Stock</span>
                <img src="assets/images/wha.jpeg" alt="Shock Absorber">
                <div class="part-content">
                    <h3>Hydraulic Shocks</h3>
                    <p>Premium suspension system for a smooth driving experience.</p>
                    <button class="btn-request" onclick="requestPart('Shock Absorber')">Request Info</button>
                </div>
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
        // Search inside h3 and p tags
        let text = card.querySelector(".part-content").innerText.toLowerCase();
        card.style.display = text.includes(filter) ? "flex" : "none";
    });
});

function requestPart(partName){
    alert("Inquiry for '" + partName + "' has been sent. A mechanic will contact you shortly.");
}
</script>

<?php include("includes/footer.php"); ?>