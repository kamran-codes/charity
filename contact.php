
<?php require __DIR__ . '/includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
        }


        /* =========================
           MAIN CONTAINER
        ========================== */

        .contact-container {

            width: 100%;
            max-width: 1100px;

            margin: 0 auto;

            padding: 25px;

            animation: pageShow 0.8s ease;
        }


        /* =========================
           TOP IMAGE
        ========================== */

        .contact-image {

            width: 100%;
            height: 280px;

            overflow: hidden;

            border-radius: 15px;

            margin-bottom: 25px;

            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.10);

            animation: imageShow 1s ease;
        }


        .contact-image img {

            width: 100%;
            height: 100%;

            object-fit: cover;

            display: block;

            transition: transform 0.6s ease;
        }


        .contact-image:hover img {

            transform: scale(1.05);
        }


        /* =========================
           HEADER
        ========================== */

        .contact-header {

            background: #ffffff;

            padding: 25px 30px;

            border-radius: 12px;

            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);

            margin-bottom: 25px;

            animation: slideUp 0.8s ease;
        }


        .contact-header h2 {

            margin: 0 0 8px;

            font-size: 24px;

            font-weight: 600;

            color: #333;
        }


        .contact-header p {

            margin: 0;

            color: #666;

            font-size: 15px;

            line-height: 1.6;
        }


        /* =========================
           CONTACT CARDS
        ========================== */

        .contact-cards {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 20px;
        }


        .contact-card {

            background: #ffffff;

            padding: 25px 20px;

            border-radius: 12px;

            text-align: center;

            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;

            opacity: 0;

            animation: cardShow 0.7s ease forwards;
        }


        /* Card delay */

        .contact-card:nth-child(1) {
            animation-delay: 0.2s;
        }

        .contact-card:nth-child(2) {
            animation-delay: 0.4s;
        }

        .contact-card:nth-child(3) {
            animation-delay: 0.6s;
        }


        .contact-card:hover {

            transform: translateY(-8px);

            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
        }


        /* =========================
           ICON
        ========================== */

        .contact-icon {

            width: 60px;
            height: 60px;

            margin: 0 auto 15px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #fff0eb;

            font-size: 23px;

            color: #e0522f;

            transition: all 0.3s ease;
        }


        .contact-card:hover .contact-icon {

            transform: rotate(8deg) scale(1.1);

            background: #e0522f;

            color: #ffffff;
        }


        /* =========================
           CARD HEADING
        ========================== */

        .contact-card h3 {

            margin: 8px 0;

            font-size: 18px;

            font-weight: 600;

            color: #333;
        }


        /* =========================
           CARD TEXT
        ========================== */

        .contact-card p {

            margin: 0;

            color: #666;

            font-size: 14px;

            line-height: 1.5;
        }


        /* =========================
           ANIMATIONS
        ========================== */

        @keyframes pageShow {

            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }


        @keyframes imageShow {

            from {

                opacity: 0;

                transform: scale(0.95);
            }

            to {

                opacity: 1;

                transform: scale(1);
            }
        }


        @keyframes slideUp {

            from {

                opacity: 0;

                transform: translateY(30px);
            }

            to {

                opacity: 1;

                transform: translateY(0);
            }
        }


        @keyframes cardShow {

            from {

                opacity: 0;

                transform: translateY(40px);
            }

            to {

                opacity: 1;

                transform: translateY(0);
            }
        }


        /* =========================
           TABLET
        ========================== */

        @media (max-width: 900px) {

            .contact-cards {

                grid-template-columns: repeat(2, 1fr);
            }

        }


        /* =========================
           MOBILE
        ========================== */

        @media (max-width: 600px) {

            .contact-container {

                padding: 15px;
            }


            .contact-image {

                height: 200px;
            }


            .contact-header {

                padding: 20px;
            }


            .contact-header h2 {

                font-size: 21px;
            }


            .contact-header p {

                font-size: 14px;
            }


            .contact-cards {

                grid-template-columns: 1fr;
            }


            .contact-card {

                padding: 22px 18px;
            }

        }

    </style>

</head>


<body>


    <div class="contact-container">


        <!-- =========================
             CONTACT IMAGE
        ========================== -->

        <div class="contact-image">

            <img
                src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80"
                alt="Hope Rise Team">

        </div>


        <!-- =========================
             HEADER
        ========================== -->

        <div class="contact-header">

            <h2>Get in Touch</h2>

            <p>
                Have a question or need assistance?
                Our team is here to help.
                Reach out to us through any of the options below.
            </p>

        </div>


        <!-- =========================
             CONTACT CARDS
        ========================== -->

        <div class="contact-cards">


            <!-- EMAIL -->

            <div class="contact-card">

                <div class="contact-icon">

                    <i class="fa-solid fa-envelope"></i>

                </div>

                <h3>Email</h3>

                <p>
                    support@hoperise.com
                </p>

            </div>


            <!-- PHONE -->

            <div class="contact-card">

                <div class="contact-icon">

                    <i class="fa-solid fa-phone"></i>

                </div>

                <h3>Phone</h3>

                <p>
                    +91 XXX XXX XXXX
                </p>

            </div>


            <!-- ADDRESS -->

            <div class="contact-card">

                <div class="contact-icon">

                    <i class="fa-solid fa-location-dot"></i>

                </div>

                <h3>Address</h3>

                <p>
                    Uttar Pradesh, India
                </p>

            </div>


        </div>


    </div>


</body>

</html>


<?php require __DIR__ . '/includes/footer.php'; ?>
