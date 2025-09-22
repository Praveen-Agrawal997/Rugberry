<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Store Locator</title>

        <!-- css and js link start here  -->
        <?php include("components/header.php")?>

        <link rel="stylesheet" href="css/locator.css"> 

        <!-- css and js link end here  -->
    </head>
    <body>
        <div class="container-fluid">
            <!--navbar starts-->
            <?php include("components/navbar.php")?>
            <!--navbar ends-->
            <div class="row">
                <div class="col-md-6 col-sm-12 image-section p-0">
                    <img src="locatorimg/image1.png" alt="">
                </div>
                <div class="col-md-6 col-sm-12 text-section my-auto py-2 ">
                    <p>Rugberry gallery</p>
                    <h2>Noida   |   Delhi</h2><br>
                    <p>Rugberry Experiential Centre <br>
                        E-131, Sector - 63 <br>
                        Noida, Uttar Pradesh <br><br>
                        Mon - Sat : 10am - 6pm <br><br>
                        Ph no. 9044439039</p><br>
                    <button class="btn-custom">GET DIRECTIONS</button>
                </div>
            </div>

            <div class="row py-5 mt-5 mb-5">
                <div class="col-md-6 col-sm-12 text-section-2 my-auto py-2">
                    <p>Rugberry Partner Store</p>
                    <h2>Bangalore</h2><br>
                    <p>Rugberry x LVNG Studio <br>
                        519, Chinmaya Mission Hospital Rd, Defence Colony, Indiranagar, Bengaluru, Karnataka 560038 <br>  <br>

                        Mon - Sun : 10:30 am - 8pm <br> <br>

                        Phone : 90444 39039</p><br>
                    <button class="btn-custom">GET DIRECTIONS</button>
                </div>
                <div class="col-md-6 col-sm-12 image-section p-0">
                    <img src="locatorimg/image2.png" alt="">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-sm-12 image-section p-0">
                    <img src="locatorimg/image3.png" alt="">
                </div>
                <div class="col-md-6 col-sm-12 text-section my-auto py-2">
                    <p>Rugberry Partner Store</p>
                    <h2>MUMBAI</h2><br>
                    <p>Rugberry x Defy <br>
                        6, Podar Centre, Parel P.O. Lane, <br>
                        Parel, Mumbai - 400012 <br><br>

                        Mon - Sat : 10:30 am - 8 pm <br> <br>

                        Phone : 93215 95211</p><br>
                    <button class="btn-custom">GET DIRECTIONS</button>
                </div>
            </div>
            <!-- footer starting -->

            <div class="row">
                <?php include("components/footer.php")?>
            </div>

            <!-- footer ending -->
            <?php include("components/button.php")?>

        </div>
    </body>
</html>
