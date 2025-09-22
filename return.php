<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy</title>

    <!-- css and js link strat here  -->
    <?php include("components/header.php")?>
    <!-- css and js link end here  -->

    <style>
        body {
            font-family: "Josefin Sans", sans-serif !important;
        }
        
        .return-text {
            color: #6b6b6b;
        }

        .return-text h2 {
            font-size: 27px;
        }

        .return-text h5 {
            font-size: 17px;
        }

        .return-text p {
            font-size: 14px;
        }

        .question-text{
            color: #6b6b6b;
        }

        .question-text h6{
            font-size: 13px;
        }

        .question-text h2{
            font-size: 25px;
        }

        .dropdown{
            font-size: 15px;
        }

        .dropdown-text{
            font-size: 14px;
        }

        .dropdown-text a{
            color: #6b6b6b;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <!--navbar-->
        <?php include("components/navbar.php")?>
        <!--navbar-->
        <div class="row border align-items-center justify-content-center py-5">
            <div class="col-md-9 text-center return-text">
                <h2>Return Policy</h2>
                <h5 class="py-3">ALL SALES FINAL </h5>
                <p>We do not offer returns or exchange services on any purchases. All sales are final.</p>
                <h5 class="py-3">MANUFACTURING DEFECTS</h5>
                <p>In case there are any manufacturing defects in the products shipped, the customer needs to notify us
                    via email at info@rugberry.in within 24 hours of receiving the goods and we will replace the item
                    for another piece of the same item.</p>
                <h5 class="py-3">LOGISTICAL COSTS</h5>
                <p>The logistics cost and arrangement of sending the item back to our facility shall be borne by the
                    customer which will be reimbursed to the customer via their preferred payment gateway within 10 days
                    of the item being replaced. </p>
            </div>
        </div>

        <div class="row border align-items-center justify-content-center py-5">
            <div class="col-md-6 question-text">
                <h6 class="text-center mt-3">Need help?</h6>
                <h2 class="text-center py-4">Frequently Asked Questions</h2>
                <hr>
                <details class="py-3">
                    <summary class="dropdown"><span class="dropdown-icon"></span>I did
                        not receive an email after initiating a return?</summary>
                    <p class="dropdown-text mt-4">WhatsApp us or email us to re-request a copy of the email. We will
                        resend it on your registered email address.</p>
                </details>

                <hr>
                <details class="py-3">
                    <summary class="dropdown"><span class="dropdown-icon"></span>I am an
                        international customer, does return policy apply to me?</summary>
                    <p class="dropdown-text mt-4">No, as of now the return policy is valid for customers in India only.
                    </p>
                </details>

                <hr>
                <details class="py-3">
                    <summary class="dropdown"><span class="dropdown-icon"></span>When
                        can I cancel my order?</summary>
                    <p class="dropdown-text mt-4">You can cancel your order online before the shipment of the product is
                        complete, after which the entire amount will be refunded. However, an order cannot be cancelled
                        once the shipment has been made or if the production for the same has already begun.</p>
                </details>

                <hr>
                <details class="py-3">
                    <summary class="dropdown"><span class="dropdown-icon"></span>I still
                        have a question that you did not answer?</summary>
                    <p class="dropdown-text mt-4">We are here to help. Contact our customer service team on WhatsApp <a href="">+91
                        80900 11999 </a>or email us at – info@rugberry.in</p>
                </details>
            </div>
        </div>
        <!--footer-->
        <div class="row">
            <?php include("components/footer.php")?>
        </div>
        <!--footer-->
        <?php include("components/button.php")?>
    </div>
</body>

</html>