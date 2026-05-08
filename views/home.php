<?php $product = $product ?? []; ?>

<!-- HERO -->
<section class="hero">

    <div class="overlay"></div>

    <div class="hero-content">

        <h1>ÉLORA BEAUTY</h1>

        <p>Luxury In Every Touch</p>

        <div class="hero-btn">

            <a href="#product" class="btn-secondary">
                Explore Collection
            </a>

        </div>

    </div>

</section>

<!-- ABOUT -->
<section class="about">

    <h2>Why ÉLORA?</h2>

    <p>
        ÉLORA menghadirkan produk makeup premium
        dengan formula eksklusif dan desain elegan
        untuk menunjang kecantikan modern wanita.
    </p>

</section>

<!-- PRODUCT -->
<section class="menu" id="product">

    <h2>Our Collection</h2>

    <div class="grid">

        <?php foreach($product as $p): ?>

        <div class="card">

            <div class="card-img">

                <img src="assets/images/<?= $p['gambar']; ?>">

            </div>

            <div class="card-body">

                <h3><?= $p['nama']; ?></h3>

                <p><?= $p['harga']; ?></p>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- ORDER -->
<section class="booking">

    <div class="booking-container">

        <div class="booking-text">

            <h2>Experience Luxury Beauty</h2>

            <p>
                Temukan makeup premium favoritmu
                dan tampil lebih elegan setiap hari.
            </p>

        </div>

        <form class="booking-form">

            <input type="text" placeholder="Full Name" required>

            <input type="email" placeholder="Email Address" required>

            <input type="text" placeholder="Product Name" required>

            <input type="number" placeholder="Quantity" required>

            <button type="submit">
                Shop Now
            </button>

        </form>

    </div>

</section>