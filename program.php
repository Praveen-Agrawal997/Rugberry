<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Rugberry Trade Program</title>
        <?php include("components/header.php")?>
        <link rel="stylesheet" href="css/program.css">

        <!-- css and js link end here  -->
    </head>

    <body>
        <div class="container-fluid">

            <!--navbar starts-->
            <?php include("components/navbar.php")?>
            <!--navbar ends-->

            <!-- Slider 1 Starting -->

            <div class="row">
                <div class="card slider1 p-0 border-0">
                    <img src="programimg/slider1.png" alt="Slider Image" class="w-100">
                    <div class="card-img-overlay image_text">
                        <h3 class="text-light">Rugberry Trade Program</h3>
                    </div>
                </div>
            </div>

            <!-- Slider 1 Ending -->

            <!-- Text Starting -->

            <div class="row text-center py-5">
                <p class="text py-3">Take advantage of unique perks & exclusive pricing with Maa VindhyaVasini Carpet Trade program
                    specially designed for Interior Designers & Architects.</p>
            </div>

            <!-- Text Ending -->

            <!-- Slider 2 Starting -->

            <div class="row">
                <div class="card slider2 p-0 border-0">
                    <img src="programimg/slider2.png" alt="Slider Image" class="w-100">
                </div>
            </div>

            <!-- Slider 2 Ending -->

            <!-- Heading Starting -->

            <div class="row text-center py-5">
                <p>
                <h4 class="heading">OPENING A TRADE ACCOUNT</h4><br><br>
                <i class="heading-text">Apply for a trade account to receive exclusive benefits and personalised support</i>
                </p>
            </div>

            <!-- Heading Ending -->

            <hr>

            <!-- Icon Starting -->
            <div class="row text-center ms-md-5">
                <div class="col-md-2 col-6 py-4">
                    <span class="icon"><i class="fa-regular fa-credit-card"></i></span>
                    <p class="icon-text">Access Exclusive Catalogs</p>
                </div>
                <div class="col-md-3 col-6 py-4">
                    <span class="icon"><i class="bi bi-gift"></i></span>
                    <p class="icon-text">Free Yarn Poms & Sample Box</p>
                </div>
                <div class="col-md-2 col-6 py-4">
                    <span class="icon"><i class="bi bi-camera"></i></span>
                    <p class="icon-text">Rent rugs for photoshoots</p>
                </div>
                <div class="col-md-3 col-6 py-4">
                    <span class="icon"><i class="fa-solid fa-clipboard-list"></i></span>
                    <p class="icon-text">Access to customisation</p>
                </div>
                <div class="col-md-2 col-12 py-4">
                    <span class="icon"><i class="bi bi-gem"></i></span>
                    <p class="icon-text">Special Trade Prices</p>
                </div>
            </div>
            <!-- Icon Ending -->

            <!-- Note Starting -->
            <div class="row note py-5 text-center ">
                <p class="note-text">NOTE : Trade accounts are restricted to interior designers, architects and property
                    developers.Once your application has been submitted, we may contact you to verify.</p>
            </div>
            <!-- Note Ending -->

            <!-- form Starting -->
            <div class="row w-100">
                <div class="col-md-6 mx-auto">
                    <div class="form-container">
                        <h3 class="text-center">Become a Trade Partner</h3>
                        <p class="text-center">Please fill the form to avail the benefits of our trade program designed for professionals.</p>
                        <form>
                            <div class="mb-3">
                                <input type="text" class="form-control py-2" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control py-2" placeholder="Email" required>
                            </div>
                            <div class="mb-3 d-flex">
                                <select class="form-select w-25 py-2">
                                    <option selected>+91</option>
                                    <option>+1</option>
                                    <option>+44</option>
                                </select>
                                <input type="tel" class="form-control ms-2 py-2" placeholder="Phone" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Which one of these describes you the best?</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="profession" value="architect" id="architect">
                                    <label class="form-check-label" for="architect">Architect</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="profession" value="interior" id="interior">
                                    <label class="form-check-label" for="interior">Interior Designer</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="profession" value="furnishing" id="furnishing">
                                    <label class="form-check-label" for="furnishing">Furnishing Store</label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <select class="form-select py-2" required>
                                    <option selected disabled>Country</option>
                                    <option>India</option>
                                    <option>Unites States</option>
                                    <option>Singapore</option>
                                    <option>United Arab Emirates</option>
                                    <option>Saudi Arabia</option>
                                    <option>Qatar</option>
                                    <option>Bahrain</option>
                                    <option>Oman</option>
                                    <option>Kuwait</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <input type="text" class="form-control py-2" placeholder="City" required>
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control py-2" placeholder="(Please let us know if you have any specific requirements)" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn w-100">Submit Application</button>
                        </form>
                        <p class="text-center mt-2" style="font-size: 9.5px;">By signing up, you agree to receive marketing messages at the phone number or email provided. Msg and data rates may apply. View our privacy policy and terms of service for more info.</p>
                    </div>
                </div>
            </div>
            <!-- Form Ending -->

            <!--footer starts-->
            <div class="row">
                <?php include("components/footer.php")?>
            </div>

            <!--footer ends-->

            <?php include("components/button.php")?>

        </div>
    </body>

</html>