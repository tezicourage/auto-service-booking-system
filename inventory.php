<?php
include("config/db.php");
include("includes/header.php");

// BACKEND LOGIC: Fetch all parts that are currently in the catalog
$query = "SELECT * FROM inventory ORDER BY part_name ASC";
$result = $conn->query($query);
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

.inventory-overlay {
    background: linear-gradient(to right, rgba(0,0,0,0.85), rgba(0,0,0,0.65));
    min-height: 100vh;
    padding: 60px 5%;
}

.inventory-title {
    text-align: center;
    color: var(--white);
    font-size: clamp(30px, 5vw, 48px);
    margin-bottom: 10px;
    font-weight: 700;
}

.inventory-subtitle {
    text-align: center;
    color: rgba(255,255,255,0.7);
    margin-bottom: 40px;
    font-size: 16px;
}

/* ==========================================
   SEARCH BAR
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
}

/* ==========================================
   RESPONSIVE PARTS GRID
   ========================================== */
.parts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1300px;
    margin: 0 auto;
}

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
    height: 220px;
    object-fit: cover;
    border-bottom: 4px solid var(--primary-red);
}

.part-content {
    padding: 25px;
    text-align: center;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.part-card h3 {
    margin: 0 0 10px 0;
    color: var(--primary-blue);
    font-size: 20px;
}

.part-card p {
    color: var(--text-muted);
    font-size: 14px;
    margin-bottom: 15px;
    line-height: 1.5;
}

.part-price {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary-red);
    margin-bottom: 20px;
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

.stock-badge.low { background: var(--warning-orange); }
.stock-badge.out { background: #555; }

/* --- BUTTON --- */
.btn-request {
    margin-top: auto;
    background: linear-gradient(135deg, var(--primary-blue), #003380);
    color: var(--white);
    border: none;
    padding: 12px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-weight: 700;
    text-transform: uppercase;
    transition: var(--transition);
}

.btn-request:hover { opacity: 0.9; transform: scale(1.02); }

@media (max-width: 768px) {
    .inventory-overlay { padding: 40px 20px; }
    .inventory-container { background-attachment: scroll; }
}
</style>

<div class="inventory-container">
    <div class="inventory-overlay">
        
        <h1 class="inventory-title">Spare Parts Catalog</h1>
        <p class="inventory-subtitle">Browse our genuine parts. For availability and fitting, click "Enquire Now".</p>

        <div class="search-wrapper">
            <input type="text" id="searchBar" placeholder="🔍 Search parts (e.g. Battery, Tires)...">
        </div>

        <div class="parts-grid" id="partsGrid">
            
            <?php 
            if($result && $result->num_rows > 0):
                while($row = $result->fetch_assoc()): 
                    // Dynamic Badge Logic
                    $qty = $row['stock_qty'];
                    $min = $row['min_stock_level'];
                    
                    if($qty <= 0) {
                        $badge_text = "Out of Stock";
                        $badge_class = "out";
                    } elseif($qty <= $min) {
                        $badge_text = "Limited Stock";
                        $badge_class = "low";
                    } else {
                        $badge_text = "In Stock";
                        $badge_class = "";
                    }
            ?>
                <!-- START DYNAMIC CARD -->
                <div class="part-card">
                    <span class="stock-badge <?php echo $badge_class; ?>">
                        <?php echo $badge_text; ?>
                    </span>
                    
                    <!-- Use dynamic image from DB, fallback to placeholder if empty -->
                    <img src="assets/images/<?php echo !empty($row['image_path']) ? $row['image_path'] : 'placeholder.png'; ?>" 
                         alt="<?php echo htmlspecialchars($row['part_name']); ?>">
                    
                    <div class="part-content">
                        <h3><?php echo htmlspecialchars($row['part_name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <div class="part-price">
                            <?php echo number_format($row['sell_price']); ?> CFA
                        </div>

                        <!-- <button class="btn-request" onclick="requestPart('<?php echo addslashes($row['part_name']); ?>')">
                            Enquire Now
                        </button> -->
                    </div>
                </div>
                <!-- END DYNAMIC CARD -->

            <?php 
                endwhile; 
            else:
            ?>
                <div style="grid-column: 1/-1; text-align: center; color: white; padding: 50px;">
                    <h3>Our catalog is currently being updated. Please check back later.</h3>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
// LIVE SEARCH LOGIC
document.getElementById("searchBar").addEventListener("keyup", function(){
    let filter = this.value.toLowerCase();
    let cards = document.querySelectorAll(".part-card");
    
    cards.forEach(card => {
        let title = card.querySelector("h3").innerText.toLowerCase();
        let desc = card.querySelector("p").innerText.toLowerCase();
        
        if(title.includes(filter) || desc.includes(filter)) {
            card.style.display = "flex";
        } else {
            card.style.display = "none";
        }
    });
});

function requestPart(partName){
    alert("You have selected: " + partName + ". \n\nPlease visit our workshop or contact us via the 'Contact' page to finalize your request.");
}
</script>

<?php include("includes/footer.php"); ?>