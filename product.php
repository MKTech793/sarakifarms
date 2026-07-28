<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Saraki Farmes Ltd</title>
			<link rel="icon" type="image/x-icon" href="favicon.jpg">
		<link rel="stylesheet" href="css/products.css">
	</head>
	<body>
		<header>
			<nav class="navbar">
				<img src="saicon.png" alt="logo" style="height:100px; width:100px;">
				<div class="logo" style="padding-right:350px;">SARAKI FARMS LTD.</div>

					<ul class="nav-links" id="navLinks">
							<li><a href="index.php">Home</a></li>
						<li><a href="product.php">Products</a></li>
						<li><a href="about.php">About Us</a></li>
						<li><a href="contact.php">Contact</a></li>
						<li><a href="cart.php">Cart 🛒</a></li>
					</ul>

			</nav>
		</header>

<!-- HERO -->
<section class="hero" style="height:60vh;">

    <div class="hero-content">

        <h1>Our Agricultural Products</h1>

        <p>
            Premium fertilizers, seeds, and farming equipment
            designed to boost productivity and support modern agriculture.
        </p>

    </div>

</section>

<!-- FILTER BAR (STATIC FOR NOW) -->
<section style="background:#f7f7f7; text-align:center;">

    <h2>Shop by Category</h2>

    <div style="margin-top:20px;">

        <button class="btn">All Products</button>
        <button class="btn">Fertilizers</button>
        <button class="btn">Seeds</button>
        <button class="btn">Equipment</button>

    </div>

</section>

<!-- PRODUCTS GRID -->
<section>

    <h2>Available Products</h2>

    <div class="product-grid">

        <!-- PRODUCT 1 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1592982537447-6f2d2f6c7f39">

            <h3>NPK Fertilizer (50kg)</h3>

            <p>
                Balanced fertilizer designed to improve soil fertility
                and maximize crop yield.
            </p>

            <span class="price">₦35,000</span>

           <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 2 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1574943320219-553eb213f72d">

            <h3>Organic Compost</h3>

            <p>
                Natural compost rich in nutrients for sustainable farming
                and soil improvement.
            </p>

            <span class="price">₦18,000</span>

          <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 3 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449">

            <h3>Hybrid Maize Seeds</h3>

            <p>
                High-yield seeds resistant to pests and diseases for better harvest.
            </p>

            <span class="price">₦12,000</span>

           <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 4 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6">

            <h3>Urea Fertilizer (50kg)</h3>

            <p>
                Nitrogen-rich fertilizer for fast plant growth and strong leaves.
            </p>

            <span class="price">₦32,000</span>

         <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 5 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1523741543316-beb7fc7023d8">

            <h3>Knapsack Sprayer</h3>

            <p>
                Durable sprayer for pesticides, herbicides, and fertilizer application.
            </p>

            <span class="price">₦25,000</span>

           <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 6 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399">

            <h3>Vegetable Seed Pack</h3>

            <p>
                Mixed vegetable seeds suitable for home and commercial farming.
            </p>

            <span class="price">₦8,500</span>

           <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

        <!-- PRODUCT 7 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1602524816476-8e3b7b8b4c10">

            <h3>Herbicide (Selective)</h3>

            <p>
                Effective weed control solution for maize and rice farms.
            </p>

            <span class="price">₦15,000</span>

            <a href="#" class="btn">Add to Cart</a>

        </div>

        <!-- PRODUCT 8 -->
        <div class="product-card">

            <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449">

            <h3>Rice Seeds Premium</h3>

            <p>
                High-quality rice seeds for improved yield and disease resistance.
            </p>

            <span class="price">₦20,000</span>

         <a href="#" class="btn" onclick="addToCart('NPK Fertilizer', 35000, 'image-url')">
    Add to Cart
</a>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta">

    <h2>Need Bulk Orders?</h2>

    <p>
        Contact us for wholesale fertilizer and farm supply pricing.
    </p>

    <a href="contact.html" class="btn">Contact Sales Team</a>

</section>

<!-- FOOTER -->
<footer>

    <div class="footer-container">

        <div>
            <h3>SARAKI FARMS LIMITED</h3>
            <p>Quality agricultural inputs and logistics solutions.</p>
        </div>

        <div>
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3>Contact</h3>
            <p>+234 800 000 0000</p>
            <p>info@sarakifarms.com</p>
            <p>Lagos, Nigeria</p>
        </div>

    </div>

    <div class="copyright">
        © 2026 SARAKI FARMS LIMITED. All Rights Reserved.
    </div>

</footer>
<script src="js/script.js"></script>
</body>
</html>