
<?php
// ==================================
// DEVICE DETECTION
// ==================================

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$isMobile = preg_match(
    '/Android|iPhone|iPod|Mobile|Windows Phone|BlackBerry|Opera Mini|IEMobile/i',
    $userAgent
);

// ==================================
// DESKTOP: SHOW 404 ERROR
// ==================================

if (!$isMobile) {

    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="robots" content="noindex, nofollow">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>404 - Page Not Found</title>

        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: #fff;
                color: #000;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                text-align: center;
            }

            h1 {
                font-size: 100px;
                margin: 0;
            }

            p {
                font-size: 26px;
            }
        </style>
    </head>

    <body>
        <div>
            <h1>404</h1>
            <p>Page not found</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// ==================================
// MOBILE: SHOW LANDING PAGE
// ==================================
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Jacket Combos</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            background: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #111827;
        }

        .carousel {
            display: flex;
            height: 100dvh;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .carousel::-webkit-scrollbar {
            display: none;
        }

        .slide {
            flex: 0 0 100%;
            scroll-snap-align: start;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .product-card {
            width: min(420px, 100%);
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
        }

        .product-img {
            width: 100%;
            aspect-ratio: 3 / 4;
            background: #f9fafb;
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-details {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-name {
            font-size: 0.95rem;
            color: #6b7280;
            font-weight: 400;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .sell-price {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .mrp-price {
            font-size: 0.85rem;
            color: #9ca3af;
            text-decoration: line-through;
        }

        .off-percentage {
            font-size: 0.85rem;
            color: #059669;
            font-weight: 700;
        }

        .offer {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #059669;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .free-delivery {
            font-size: 0.75rem;
            color: #6b7280;
            background: #f3f4f6;
            padding: 2px 8px;
            border-radius: 12px;
            width: fit-content;
        }
    </style>
</head>

<body>

<div class="carousel" id="productCarousel">

    <!-- PRODUCT 1 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p32/pink.png"
                     alt="Burgundy Ombre Zip Knit Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Burgundy Ombre Zip Knit Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 2 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p2/green.png"
                     alt="Green Stripe Polo Sweater Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Green Stripe Polo Sweater Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 3 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p3/wine.png"
                     alt="Wine Stripe Quarter Zip Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Wine Stripe Quarter Zip Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 4 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p4/black.png"
                     alt="Black Cream Stripe Zip Knit Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Black Cream Stripe Zip Knit Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 5 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p5/grey.png"
                     alt="Grey Ribbed Quarter Zip Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Grey Ribbed Quarter Zip Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 6 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p6/brown.png"
                     alt="Brown Colorblock Knit Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Brown Colorblock Knit Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 7 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p7/green.png"
                     alt="Forest Green Zip Sweat Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Forest Green Zip Sweat Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>


    <!-- PRODUCT 8 -->
    <div class="slide">
        <a class="product-card" href="home.php">

            <div class="product-img">
                <img src="images/products/p8/cream.png"
                     alt="Cream Culture Crest Sweat Combo">
            </div>

            <div class="product-details">
                <h3 class="product-name">
                    Cream Culture Crest Sweat Combo
                </h3>

                <div class="product-price">
                    <span class="sell-price">₹199.00</span>
                    <span class="mrp-price">₹2,999.00</span>
                    <span class="off-percentage">93% off</span>
                </div>

                <span class="offer">Special Deal</span>
                <p class="free-delivery">Free Delivery</p>
            </div>

        </a>
    </div>

</div>


<!-- ==================================
     AUTOMATIC CAROUSEL
================================== -->

<script>
(function () {

    var carousel = document.getElementById('productCarousel');

    if (!carousel) return;

    var timer = null;
    var paused = false;

    function step() {

        if (paused) return;

        var width = carousel.clientWidth;
        var max = carousel.scrollWidth - width;

        if (max <= 0) return;

        var next = carousel.scrollLeft + width;

        if (next >= max - 4) {

            carousel.scrollTo({
                left: 0,
                behavior: 'smooth'
            });

        } else {

            carousel.scrollTo({
                left: next,
                behavior: 'smooth'
            });

        }
    }

    function start() {

        stop();

        timer = setInterval(step, 2800);

    }

    function stop() {

        if (timer) {
            clearInterval(timer);
            timer = null;
        }

    }

    carousel.addEventListener('touchstart', function () {

        paused = true;
        stop();

    }, { passive: true });


    carousel.addEventListener('touchend', function () {

        paused = false;
        start();

    }, { passive: true });


    carousel.addEventListener('mouseenter', function () {

        paused = true;
        stop();

    });


    carousel.addEventListener('mouseleave', function () {

        paused = false;
        start();

    });


    start();

})();
</script>

</body>
</html>
