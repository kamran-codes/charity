<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hope Rise | Charity & Donation</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">


    <style>

        /* =========================
           BASIC
        ========================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Poppins", sans-serif;
            background: #fff;
            color: #222;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            width: 100%;
            display: block;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        .section {
            padding: 90px 0;
        }


        /* =========================
           HERO
        ========================= */

        .hero {
            padding: 90px 0;
            background: #fff8f5;
        }

        .hero-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 70px;
        }

        .small-heading {
            color: #e0522f;
            font-size: 14px;
            font-weight: 600;
        }

        .small-heading i {
            margin-right: 7px;
        }

        .hero h1 {
            font-size: 62px;
            line-height: 1.1;
            margin: 20px 0;
            color: #222;
        }

        .hero h1 span {
            color: #e0522f;
        }

        .hero p {
            color: #777;
            line-height: 1.8;
            max-width: 550px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .primary-btn {
            background: #e0522f;
            color: #fff;
            padding: 14px 25px;
            border-radius: 7px;
            font-weight: 600;
        }

        .primary-btn i {
            margin-left: 8px;
        }

        .secondary-btn {
            border: 1px solid #e0522f;
            color: #e0522f;
            padding: 14px 25px;
            border-radius: 7px;
            font-weight: 600;
        }

        .hero-stats {
            display: flex;
            gap: 45px;
            margin-top: 45px;
        }

        .hero-stats div {
            display: flex;
            flex-direction: column;
        }

        .hero-stats strong {
            color: #e0522f;
            font-size: 25px;
        }

        .hero-stats span {
            font-size: 12px;
            color: #777;
        }


        /* =========================
           HERO IMAGE
        ========================= */

        .image-card {
            position: relative;
        }

        .image-card img {
            height: 520px;
            object-fit: cover;
            border-radius: 25px;
        }

        .floating-card {
            position: absolute;
            bottom: 25px;
            left: -30px;

            background: #fff;
            padding: 17px;
            border-radius: 12px;

            display: flex;
            align-items: center;
            gap: 12px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }

        .floating-icon {
            width: 45px;
            height: 45px;

            background: #e0522f;
            color: #fff;

            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .floating-card strong {
            font-size: 13px;
        }

        .floating-card p {
            font-size: 10px;
            margin-top: 3px;
        }


        /* =========================
           SECTION HEADING
        ========================= */

        .section-heading {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .section-heading span,
        .donate-heading span {
            color: #e0522f;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .section-heading h2,
        .donate-heading h2 {
            font-size: 40px;
            line-height: 1.2;
            margin: 15px 0;
        }

        .section-heading p,
        .donate-heading p {
            color: #777;
            line-height: 1.8;
        }


        /* =========================
           ABOUT
        ========================= */

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }

        .about-image img {
            height: 450px;
            object-fit: cover;
            border-radius: 20px;
        }

        .about-content {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .about-item {
            display: flex;
            gap: 20px;
        }

        .about-icon {
            min-width: 55px;
            height: 55px;

            border-radius: 50%;

            background: #fff0eb;
            color: #e0522f;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 20px;
        }

        .about-item h3 {
            margin-bottom: 7px;
        }

        .about-item p {
            color: #777;
            line-height: 1.7;
            font-size: 14px;
        }


        /* =========================
           IMPACT
        ========================= */

        .impact {
            background: #fff8f5;
        }

        .impact-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .impact-card {
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            border: 1px solid #eee;
            transition: 0.3s;
        }

        .impact-card:hover {
            transform: translateY(-7px);
            border-color: #e0522f;
        }

        .impact-icon {
            width: 55px;
            height: 55px;

            background: #fff0eb;
            color: #e0522f;

            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 21px;
            margin-bottom: 20px;
        }

        .impact-card h3 {
            margin-bottom: 10px;
        }

        .impact-card p {
            color: #777;
            line-height: 1.7;
            font-size: 14px;
        }

        .impact-card a {
            display: inline-block;
            margin-top: 20px;

            color: #e0522f;
            font-size: 13px;
            font-weight: 600;
        }

        .impact-card a i {
            margin-left: 5px;
        }


        /* =========================
           DONATION
        ========================= */

        .donate-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 55px;
        }

        .donation-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 30px;
        }

        .qr-card,
        .account-card {
            border: 1px solid #eee;
            border-radius: 20px;
            padding: 40px;
            background: #fff;
        }

        .card-icon {
            width: 55px;
            height: 55px;

            border-radius: 12px;

            background: #e0522f;
            color: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 22px;
            margin-bottom: 20px;
        }

        .qr-card h3,
        .account-card h3 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .qr-card > p,
        .account-card > p {
            color: #777;
            font-size: 14px;
        }


        /* =========================
           QR
        ========================= */

        .qr-box {
            width: 250px;
            height: 250px;

            margin: 30px auto;

            padding: 12px;

            border: 2px solid #e0522f;
            border-radius: 12px;
        }

        .qr-box img {
            height: 100%;
            object-fit: contain;
        }

        .upi-text {
            display: flex;
            justify-content: center;
            gap: 8px;

            color: #777;
            font-size: 14px;
        }

        .upi-text i {
            color: #e0522f;
        }

        .upi-text strong {
            color: #e0522f;
        }


        /* =========================
           ACCOUNT DETAILS
        ========================= */

        .account-details {
            margin-top: 30px;
        }

        .account-row {
            display: flex;

            justify-content: space-between;
            align-items: center;

            padding: 16px 0;

            border-bottom: 1px solid #eee;

            gap: 20px;
        }

        .account-row span {
            color: #777;
            font-size: 14px;
        }

        .account-row span i {
            color: #e0522f;
            width: 22px;
        }

        .account-row strong {
            color: #222;
            font-size: 14px;
            text-align: right;
        }


        /* =========================
           DONATION MESSAGE
        ========================= */

        .donation-message {
            text-align: center;
            margin-top: 70px;
        }

        .donation-message > i {
            color: #e0522f;
            font-size: 30px;
        }

        .donation-message h3 {
            margin: 12px 0;
            font-size: 25px;
        }

        .donation-message p {
            color: #777;
            margin-bottom: 8px;
        }

        .donation-message strong {
            color: #e0522f;
        }


        /* =========================
           CTA
        ========================= */

        .cta {
            background: #e0522f;
            color: #fff;
            padding: 70px 0;
        }

        .cta-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .cta span {
            font-size: 12px;
            letter-spacing: 2px;
        }

        .cta h2 {
            font-size: 40px;
            margin: 8px 0;
        }

        .cta p {
            opacity: 0.9;
        }

        .white-btn {
            background: #fff;
            color: #e0522f;

            padding: 15px 25px;

            border-radius: 7px;

            font-weight: 600;
        }

        .white-btn i {
            margin-left: 7px;
        }



        /* =========================
           SCROLL & PAGE ANIMATIONS
        ========================= */

        /* Initial state for elements that reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(45px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            will-change: opacity, transform;
        }

        .reveal-left {
            opacity: 0;
            transform: translateX(-55px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            will-change: opacity, transform;
        }

        .reveal-right {
            opacity: 0;
            transform: translateX(55px);
            transition: opacity 0.8s ease, transform 0.8s ease;
            will-change: opacity, transform;
        }

        .reveal.show,
        .reveal-left.show,
        .reveal-right.show {
            opacity: 1;
            transform: translate(0, 0);
        }

        /* Hero entrance */
        .hero-content {
            animation: heroContent 1s ease both;
        }

        .hero-image {
            animation: heroImage 1s ease 0.2s both;
        }

        @keyframes heroContent {
            from {
                opacity: 0;
                transform: translateX(-45px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes heroImage {
            from {
                opacity: 0;
                transform: translateX(45px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        /* Floating donation card */
        .floating-card {
            animation: floatingCard 3s ease-in-out infinite;
        }

        @keyframes floatingCard {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Buttons */
        .primary-btn,
        .secondary-btn,
        .white-btn {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .primary-btn:hover,
        .secondary-btn:hover,
        .white-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(224, 82, 47, 0.20);
        }

        /* Impact cards */
        .impact-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }

        .impact-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
        }

        /* Icons gently pop on hover */
        .about-icon,
        .impact-icon,
        .card-icon {
            transition: transform 0.3s ease;
        }

        .about-item:hover .about-icon,
        .impact-card:hover .impact-icon,
        .qr-card:hover .card-icon,
        .account-card:hover .card-icon {
            transform: scale(1.08) rotate(3deg);
        }

        /* QR breathing effect */
        .qr-box {
            animation: qrPulse 2.5s ease-in-out infinite;
        }

        @keyframes qrPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.025);
            }
        }

        /* Stats number emphasis */
        .hero-stats strong {
            transition: transform 0.3s ease;
        }

        .hero-stats div:hover strong {
            transform: scale(1.08);
        }

        /* Respect users who prefer reduced motion */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }

            .reveal,
            .reveal-left,
            .reveal-right {
                opacity: 1;
                transform: none;
            }
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .hero-container,
            .about-grid,
            .donation-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 48px;
            }

            .hero-image {
                margin-top: 30px;
            }

            .impact-grid {
                grid-template-columns: 1fr;
            }

            .cta-content {
                flex-direction: column;
                text-align: center;
            }
        }


        @media (max-width: 600px) {

            .section {
                padding: 70px 0;
            }

            .hero {
                padding: 70px 0;
            }

            .hero h1 {
                font-size: 40px;
            }

            .hero-stats {
                gap: 20px;
            }

            .image-card img {
                height: 380px;
            }

            .floating-card {
                left: 10px;
            }

            .section-heading h2,
            .donate-heading h2 {
                font-size: 30px;
            }

            .account-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 5px;
            }

            .account-row strong {
                text-align: left;
            }

            .qr-card,
            .account-card {
                padding: 25px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     HERO SECTION
===================================================== -->

<section class="hero" id="home">

    <div class="container hero-container">


        <!-- LEFT CONTENT -->

        <div class="hero-content">

            <span class="small-heading">

                <i class="fa-solid fa-heart"></i>

                Together For Humanity

            </span>


            <h1>

                Small Acts

                <span>Can Change</span>

                Big Lives.

            </h1>


            <p>

                Hope Rise is a charity initiative dedicated to
                creating hope, supporting communities and helping
                people build a better future.

            </p>


            <div class="hero-buttons">

                <a href="#donate" class="primary-btn">

                    Donate Now

                    <i class="fa-solid fa-arrow-right"></i>

                </a>


                <a href="#about" class="secondary-btn">

                    Learn More

                </a>

            </div>


            <div class="hero-stats">

                <div>

                    <strong>100+</strong>

                    <span>Lives Helped</span>

                </div>


                <div>

                    <strong>25+</strong>

                    <span>Campaigns</span>

                </div>


                <div>

                    <strong>500+</strong>

                    <span>Donors</span>

                </div>

            </div>

        </div>



        <!-- RIGHT IMAGE -->

        <div class="hero-image">

            <div class="image-card">

                <img
                    src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80"
                    alt="Children receiving charity support">


                <div class="floating-card">

                    <div class="floating-icon">

                        <i class="fa-solid fa-hand-holding-heart"></i>

                    </div>


                    <div>

                        <strong>Your Help Matters</strong>

                        <p>
                            Every contribution creates hope.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     ABOUT SECTION
===================================================== -->

<section class="about section reveal" id="about">

    <div class="container">


        <div class="section-heading">

            <span>WHO WE ARE</span>

            <h2>

                We Believe Every Person

                <br>

                Deserves A Better Tomorrow

            </h2>


            <p>

                Hope Rise works to support people and communities
                through education, healthcare, food and essential
                resources.

            </p>

        </div>



        <div class="about-grid">


            <div class="about-image reveal-left">

                <img
                    src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=900&q=80"
                    alt="Charity volunteers">

            </div>



            <div class="about-content reveal-right">


                <div class="about-item">

                    <div class="about-icon">

                        <i class="fa-solid fa-heart"></i>

                    </div>


                    <div>

                        <h3>
                            Support The Needy
                        </h3>

                        <p>

                            Help families and individuals meet
                            their basic needs and live with dignity.

                        </p>

                    </div>

                </div>



                <div class="about-item">

                    <div class="about-icon">

                        <i class="fa-solid fa-book-open"></i>

                    </div>


                    <div>

                        <h3>
                            Support Education
                        </h3>

                        <p>

                            Help children access education and build
                            better opportunities for their future.

                        </p>

                    </div>

                </div>



                <div class="about-item">

                    <div class="about-icon">

                        <i class="fa-solid fa-house-medical"></i>

                    </div>


                    <div>

                        <h3>
                            Better Healthcare
                        </h3>

                        <p>

                            Support people who need access to basic
                            healthcare and medical assistance.

                        </p>

                    </div>

                </div>


            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     IMPACT SECTION
===================================================== -->

<section class="impact section reveal" id="campaigns">

    <div class="container">


        <div class="section-heading">

            <span>OUR IMPACT</span>

            <h2>

                Together We Can Make

                <br>

                A Real Difference

            </h2>

        </div>



        <div class="impact-grid">


            <div class="impact-card reveal" style="transition-delay: 0.05s;">

                <div class="impact-icon">

                    <i class="fa-solid fa-utensils"></i>

                </div>

                <h3>
                    Food Support
                </h3>

                <p>

                    Providing essential food and meals to
                    families facing difficult times.

                </p>

                <a href="#donate">

                    Support This Cause

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <div class="impact-card reveal" style="transition-delay: 0.15s;">

                <div class="impact-icon">

                    <i class="fa-solid fa-graduation-cap"></i>

                </div>

                <h3>
                    Education
                </h3>

                <p>

                    Helping children receive the education
                    they need to build a brighter future.

                </p>

                <a href="#donate">

                    Support This Cause

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <div class="impact-card reveal" style="transition-delay: 0.25s;">

                <div class="impact-icon">

                    <i class="fa-solid fa-kit-medical"></i>

                </div>

                <h3>
                    Healthcare
                </h3>

                <p>

                    Supporting access to essential medical
                    care for people in need.

                </p>

                <a href="#donate">

                    Support This Cause

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     DONATION SECTION
===================================================== -->

<section class="donate section reveal" id="donate">

    <div class="container">


        <div class="donate-heading">

            <span>MAKE A DONATION</span>

            <h2>

                Your Contribution

                <br>

                Can Create Hope

            </h2>


            <p>

                You can support Hope Rise through UPI or directly
                transfer your contribution to our bank account.

            </p>

        </div>



        <div class="donation-grid">


            <!-- QR CARD -->

            <div class="qr-card reveal-left">


                <div class="card-icon">

                    <i class="fa-solid fa-qrcode"></i>

                </div>


                <h3>
                    Scan & Donate
                </h3>


                <p>

                    Scan the QR code using any UPI app
                    to make your contribution.

                </p>



                <div class="qr-box">

                    <!-- Replace with your real QR image -->

                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=upi%3A%2F%2Fpay%3Fpa%3Dhoperise%40upi%26pn%3DHope%2520Rise"
                        alt="Hope Rise Donation QR Code">

                </div>



                <div class="upi-text">

                    <i class="fa-solid fa-mobile-screen-button"></i>

                    <span>

                        UPI ID:

                        <strong>
                            hoperise@upi
                        </strong>

                    </span>

                </div>


            </div>



            <!-- ACCOUNT DETAILS -->

            <div class="account-card reveal-right">


                <div class="card-icon">

                    <i class="fa-solid fa-building-columns"></i>

                </div>


                <h3>
                    Bank Account Details
                </h3>


                <p>

                    You can also donate directly through
                    bank transfer.

                </p>



                <div class="account-details">


                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-user"></i>

                            Account Name

                        </span>

                        <strong>
                            Hope Rise
                        </strong>

                    </div>



                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-building-columns"></i>

                            Bank Name

                        </span>

                        <strong>
                            State Bank of India
                        </strong>

                    </div>



                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-credit-card"></i>

                            Account Number

                        </span>

                        <strong>
                            123456789012
                        </strong>

                    </div>



                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-code"></i>

                            IFSC Code

                        </span>

                        <strong>
                            SBIN0001234
                        </strong>

                    </div>



                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-location-dot"></i>

                            Branch

                        </span>

                        <strong>
                            Main Branch
                        </strong>

                    </div>



                    <div class="account-row">

                        <span>

                            <i class="fa-solid fa-wallet"></i>

                            Account Type

                        </span>

                        <strong>
                            Current Account
                        </strong>

                    </div>


                </div>

            </div>

        </div>



        <!-- DONATION MESSAGE -->

        <div class="donation-message reveal">

            <i class="fa-solid fa-heart"></i>

            <h3>
                Every Contribution Counts
            </h3>

            <p>

                Your kindness can give someone food,
                education, healthcare and hope.

            </p>

            <strong>

                Donate. Support. Spread Hope.

            </strong>

        </div>


    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="cta reveal" id="cta">

    <div class="container cta-content">


        <div>

            <span>
                BE THE CHANGE
            </span>

            <h2>
                Together, We Can Rise
            </h2>

            <p>

                Your support today can help create
                a better tomorrow.

            </p>

        </div>


        <a href="#donate" class="white-btn">

            Donate Now

            <i class="fa-solid fa-arrow-right"></i>

        </a>


    </div>

</section>



<script>
    // Reveal sections/cards when they enter the screen
    document.addEventListener("DOMContentLoaded", function () {

        const revealElements = document.querySelectorAll(
            ".reveal, .reveal-left, .reveal-right"
        );

        const observer = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("show");
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.15,
                rootMargin: "0px 0px -50px 0px"
            }
        );

        revealElements.forEach(function (element) {
            observer.observe(element);
        });
    });
</script>

</body>

</html>
