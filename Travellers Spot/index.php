<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primland Residences - Blue Ridge Mountains</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-left">
    <button class="nav-menu-btn" onclick="toggleMenu()">
        <span>About</span>
        <span></span>
        <span></span>
    </button>

    <!-- Popup Navigation -->
    <div class="side-nav" id="sideNav">
        <a href="#index.html">Home</a>
        <a href="#">Destinations</a>
        <a href="#">Gallery</a>
        <a href="#">Travel Guides</a>
        <a href="#">Contact</a>
    </div>
</div>
        <div class="nav-center">
            
        </div>
        <div class="nav-right">
<a href="login.php" class="inquire-btn">LOGIN</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <img src="Phuket-is-one-of-the-best-places-to-travel-in-November.jpg" alt="Blue Ridge Mountains Aerial View">
            <div class="hero-overlay"></div>
        </div>
        
        <div class="hero-content">
            <div class="hero-text">
                <p class="subtitle">Adventure awaits—go find it.</p>
                <h2 class="main-title">TRAVELLERS<br>SPOT</h2>
                <p class="description">Journey to the ultimate adventure paradise.</p>
            </div>
            
            <div class="hero-actions">
                <button class="btn btn-primary">EXPLORE</button>
            </div>
        </div>

        
    </section>

    <!-- Additional Sections -->
    
    <div class="container">
        <div class="scroll-container">
            <div class="scroll-item">
                <img src="Phuket-is-one-of-the-best-places-to-travel-in-November.jpg" alt="Scenic View 1">
                
            </div>
            <div class="scroll-item">
                <img src="Phuket-is-one-of-the-best-places-to-travel-in-November.jpg" alt="Scenic View 2">
                
            </div>
            <div class="scroll-item">
                <img src="Phuket-is-one-of-the-best-places-to-travel-in-November.jpg" alt="Scenic View 3">
                
            </div>
    </div>
    <script>
function toggleMenu() {
    const nav = document.getElementById("sideNav");
    nav.classList.toggle("active");
}
</script>
</body>
</html>

