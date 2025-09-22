<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <!-- css and js link strat here  -->

    <?php include("components/header.php")?>

    <link rel="stylesheet" href="css/products.css">
    <!-- css and js link end here  -->
</head>

<body>
    <div class="container-fluid">
        <!--navbar starts-->
        <?php include("components/navbar.php")?>
        <!--navbar ends-->
        <div class="row py-4">
            <h2 class="product-heading text-center">Products</h2>
        </div>

        <!-- <div class="row align-items-center border p-3 bg-white">
                    <div class="col-12 col-sm-4 d-flex justify-content-center justify-content-sm-start">
                        <div class="view-options">
                            <i class="bi bi-grid-fill active"></i>
                            <i class="bi bi-grid-3x3-gap"></i>
                            <i class="bi bi-list"></i>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 no-of-items text-center mt-2 mt-sm-0">152 products</div>
                    <div class="col-6 col-sm-3 d-flex justify-content-center justify-content-sm-end mt-2 mt-sm-0">
                        <div class="sort-filter d-flex">
                            <button>Sort by &nbsp;&nbsp;<span><i class="fa-solid fa-caret-down"></i></span></button>
                        </div>
                    </div>
                    <div class="col-6 col-sm-1 d-flex justify-content-center justify-content-sm-end mt-2 mt-sm-0">
                        <div class="sort-filter d-flex">
                            <button>Filter</button>
                        </div>
                    </div>
                </div> -->

        <div class="row py-5 px-2 text-center">
            <!-- First Card -->
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=8">
                        <img src="product_data/images/minimal/slider1.png" class="default-img card-img-top" alt="...">
                        <img src="product_data/images/minimal/slider2.png" class="hover-img card-img-top" alt="...">
                    </a>
                    <div class="card-body">
                        <p class="card-text">
                            Minimal Art reversible rug - off white <br> <span class="rug_price">from rs.
                                19,500.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Second Card -->
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=9"><img src="images/card2.png" class="default-img card-img-top" alt="...">
                        <img src="images/cardhover2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            noir reversible rug <br> <span class="rug_price">from rs. 19,500.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Third Card -->
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=10"><img src="product_data/images/bitte/slider1.png" class="default-img card-img-top" alt="...">
                        <img src="product_data/images/bitte/slider2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            bitte wool rug <br> <span class="rug_price">from rs. 24,500.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=12"><img src="images/card4.png" class="default-img card-img-top" alt="...">
                        <img src="images/cardhover4.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            insignia wool & silk rug <br> <span class="rug_price">from rs. 28,900.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=11"><img src="images/card5.png" class="default-img card-img-top" alt="...">
                        <img src="images/cardhover5.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            chain reversible rug <br> <span class="rug_price">from rs. 18,000.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 py-3">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=13"><img src="product_data/images/tinker/slider1.png" class="default-img card-img-top" alt="...">
                        <img src="product_data/images/tinker/slider2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            tinker wool rug <br> <span class="rug_price">from rs. 26,900.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=1"><img src="product_data/images/meadow/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/meadow/slider2.png" class="hover-img card-img-top" alt="...">
                    </a>
                    <div class="card-body">
                        <p class="card-text">
                            Meadow Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Second Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=0"><img
                            src="product_data/images/pristineimg/slider1.png" class="default-img card-img-top"
                            alt="...">
                        <img src="product_data/images/pristineimg/slider2.png" class="hover-img card-img-top"
                            alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Pristine Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Third Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=2"><img src="product_data/images/solitude/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/solitude/slider2.png" class="hover-img card-img-top"
                            alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Solitude Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Fourth Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=3"><img src="product_data/images/dusk/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/dusk/slider2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Dusk Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Fifth Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=4"><img src="product_data/images/mystique/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/mystique/slider2.png" class="hover-img card-img-top"
                            alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Mystique Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Sixth Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=5"><img src="product_data/images/haze/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/haze/slider2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Haze Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Seventh Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=6"><img src="product_data/images/taupe/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/taupe/slider2.png" class="hover-img card-img-top" alt="..."></a>
                    <div class="card-body">
                        <p class="card-text">
                            Taupe Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
            <!-- Eight Card -->
            <div class="col-6 col-md-4">
                <div class="card body-card border-0 h-100">
                    <a href="product_data/product_details.php?id=7"><img src="product_data/images/forest/slider1.png"
                            class="default-img card-img-top" alt="...">
                        <img src="product_data/images/forest/slider2.png" class="hover-img card-img-top" alt="...">
                    </a>
                    <div class="card-body">
                        <p class="card-text">
                            Forest Ombré rugs <br> <span class="rug_price">From Rs. 34,00.00</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!--footer starts-->

        <div class="row">
            <?php include("components/footer.php")?>
        </div>

        <!--footer ends-->
        <?php include("components/button.php")?>
    </div>
</body>

<!--        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>-->

</html>