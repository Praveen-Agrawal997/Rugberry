<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Rugberry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Header Include -->
    <?php include("components/header.php"); ?>

    <style>
    body {
        background-color: #f6f4f2;
        /* Light grayish background */
        font-family: "Josefin Sans", sans-serif !important;
    }

    .card {
        background: #fff;
        border: none;
    }

    .btn-custom {
        background-color: #d3cdc3;
        color: black;
        border: none;
    }

    .btn-custom:hover {
        background-color: #c2b9af;
    }

    .footer-link {
        color: #d3cdc3;
        font-size: 14px;
        text-decoration: none;
    }

    .footer-link:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <div class="container-fluid bg-light d-flex justify-content-center align-items-center vh-100">
        <div class="row w-100 justify-content-center">
            <div class="col-md-4 col-sm-8 col-10">
                <div class="card shadow-sm p-4 rounded-4">
                    <!-- Logo -->
                    <img src="images/logo.png" alt="Logo" class="mx-auto d-block mb-2" style="width: 100px;">

                    <!-- Sign-in content -->
                    <h4 class="fw-bold">Sign in</h4>
                    <p class="text-muted">Enter your email and we'll send you a verification code</p>

                    <!-- Email input -->
                    <form action="backend/send_email.php" method="post">
                        <input type="hidden" name="page" value="sendemail">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control rounded-3 py-2 my-3"
                                placeholder="Full Name" required>
                            <input type="email" name="email" class="form-control rounded-3 py-2" placeholder="Email"
                                required>
                        </div>
                        <button type="submit" class="btn btn-custom w-100 py-2 fw-bold rounded-3">Continue</button>
                    </form>

                    <!-- Footer Links -->
                    <div class="mt-3">
                        <a href="policy.php" class="footer-link me-3">Privacy policy</a>
                        <a href="terms.php" class="footer-link me-3">Terms of service</a>
                        <a href="index.php" class="footer-link">Back To Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>