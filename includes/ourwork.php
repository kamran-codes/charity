<?php require __DIR__ . '/header.php'; ?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hope Rise | Our Work</title>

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


        img {
            width: 100%;
            display: block;
        }


        a {
            text-decoration: none;
        }


        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }


        /* ==========================================
           HERO
        ========================================== */

        .hero {
            min-height: 650px;
            padding: 80px 0;
            background: #fff8f5;

            display: flex;
            align-items: center;
        }


        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }


        .hero-content span {
            color: #e0522f;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
        }


        .hero-content h1 {
            font-size: 58px;
            line-height: 1.15;
            margin: 18px 0;
        }


        .hero-content h1 strong {
            color: #e0522f;
        }


        .hero-content p {
            color: #777;
            font-size: 15px;
            line-height: 1.9;
            max-width: 550px;
        }


        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }


        .btn {
            padding: 14px 25px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
        }


        .btn-orange {
            background: #e0522f;
            color: white;
        }


        .btn-orange:hover {
            transform: translateY(-3px);
        }


        .btn-white {
            border: 1px solid #e0522f;
            color: #e0522f;
            background: white;
        }


        .btn-white:hover {
            background: #e0522f;
            color: white;
        }


        .hero-image {
            position: relative;
        }


        .hero-image img {
            height: 510px;
            object-fit: cover;
            border-radius: 25px;
        }


        .hero-small-card {
            position: absolute;
            left: -30px;
            bottom: 30px;

            background: white;
            padding: 18px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            gap: 13px;

            box-shadow: 0 12px 35px rgba(0,0,0,.15);
        }


        .hero-small-card i {
            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #e0522f;
            color: white;

            border-radius: 50%;
        }


        .hero-small-card strong {
            font-size: 13px;
        }


        .hero-small-card p {
            font-size: 10px;
            color: #777;
            margin-top: 3px;
        }



        /* ==========================================
           INTRO
        ========================================== */

        .intro {
            padding: 100px 0;
            text-align: center;
        }


        .section-label {
            color: #e0522f;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
        }


        .intro h2 {
            font-size: 42px;
            max-width: 750px;
            margin: 15px auto;
            line-height: 1.25;
        }


        .intro p {
            color: #777;
            max-width: 700px;
            margin: auto;
            line-height: 1.9;
            font-size: 14px;
        }



        /* ==========================================
           OUR WORK
        ========================================== */

        .our-work {
            padding: 100px 0;
            background: #fff8f5;
        }


        .heading {
            text-align: center;
            margin-bottom: 55px;
        }


        .heading h2 {
            font-size: 42px;
            margin-top: 12px;
        }


        .heading p {
            color: #777;
            font-size: 14px;
            margin-top: 12px;
        }


        .work-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }


        .work-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: .3s;
        }


        .work-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(224,82,47,.12);
        }


        .work-image {
            height: 230px;
            overflow: hidden;
        }


        .work-image img {
            height: 100%;
            object-fit: cover;
            transition: .4s;
        }


        .work-card:hover .work-image img {
            transform: scale(1.06);
        }


        .work-content {
            padding: 25px;
        }


        .work-icon {
            width: 45px;
            height: 45px;

            background: #fff0eb;
            color: #e0522f;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            margin-bottom: 15px;
        }


        .work-content h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }


        .work-content p {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
        }


        .work-link {
            display: inline-block;
            margin-top: 15px;
            color: #e0522f;
            font-size: 12px;
            font-weight: 600;
        }



        /* ==========================================
           IMPACT
        ========================================== */

        .impact {
            padding: 100px 0;
            background: white;
        }


        .impact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }


        .impact-image img {
            height: 500px;
            object-fit: cover;
            border-radius: 22px;
        }


        .impact-content h2 {
            font-size: 40px;
            line-height: 1.25;
            margin: 15px 0;
        }


        .impact-content > p {
            color: #777;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 30px;
        }


        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }


        .stat-box {
            border: 1px solid #eee;
            padding: 22px;
            border-radius: 14px;
        }


        .stat-box strong {
            display: block;
            color: #e0522f;
            font-size: 30px;
        }


        .stat-box span {
            font-size: 12px;
            color: #777;
        }



        /* ==========================================
           HOW WE HELP
        ========================================== */

        .help {
            padding: 100px 0;
            background: #fff8f5;
        }


        .help-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }


        .help-card {
            text-align: center;
            background: white;
            padding: 30px 20px;
            border-radius: 16px;
            border: 1px solid #eee;
        }


        .help-card i {
            font-size: 30px;
            color: #e0522f;
            margin-bottom: 18px;
        }


        .help-card h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }


        .help-card p {
            color: #777;
            font-size: 12px;
            line-height: 1.7;
        }



        /* ==========================================
           GET INVOLVED
        ========================================== */

        .involved {
            padding: 100px 0;
        }


        .involved-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }


        .involved-card {
            position: relative;
            min-height: 300px;
            overflow: hidden;
            border-radius: 20px;
        }


        .involved-card img {
            height: 100%;
            object-fit: cover;
            position: absolute;
        }


        .involved-overlay {
            position: absolute;
            inset: 0;

            background: rgba(224,82,47,.82);

            color: white;

            padding: 40px;

            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }


        .involved-overlay h3 {
            font-size: 28px;
            margin-bottom: 8px;
        }


        .involved-overlay p {
            font-size: 13px;
            line-height: 1.7;
            max-width: 450px;
        }


        .involved-overlay a {
            color: #e0522f;
            background: white;

            width: fit-content;

            padding: 11px 20px;

            border-radius: 6px;

            font-size: 12px;

            font-weight: 600;

            margin-top: 18px;
        }



        /* ==========================================
           DONATION PROCESS
        ========================================== */

        .process {
            padding: 100px 0;
            background: #fff8f5;
        }


        .process-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }


        .process-card {
            background: white;
            padding: 35px 25px;
            border-radius: 18px;
            text-align: center;
            border: 1px solid #eee;
        }


        .process-number {
            width: 55px;
            height: 55px;

            margin: auto auto 20px;

            border-radius: 50%;

            background: #e0522f;
            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: 700;
        }


        .process-card h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }


        .process-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
        }



        /* ==========================================
           STORY
        ========================================== */

        .story {
            padding: 100px 0;
        }


        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }


        .story-content h2 {
            font-size: 40px;
            line-height: 1.3;
            margin: 15px 0;
        }


        .story-content p {
            color: #777;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 20px;
        }


        .story-image img {
            height: 450px;
            object-fit: cover;
            border-radius: 20px;
        }



        /* ==========================================
           FINAL CTA
        ========================================== */

        .cta {
            margin-top: 20px;
            padding: 80px 0;
            background: #e0522f;
            color: white;
        }


        .cta-content {
            text-align: center;
        }


        .cta-content h2 {
            font-size: 42px;
            margin-bottom: 15px;
        }


        .cta-content p {
            font-size: 14px;
            opacity: .9;
            max-width: 650px;
            margin: auto;
            line-height: 1.8;
        }


        .cta-buttons {
            margin-top: 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }


        .cta-buttons a {
            padding: 14px 25px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
        }


        .cta-donate {
            background: white;
            color: #e0522f;
        }


        .cta-work {
            border: 1px solid white;
            color: white;
        }



        /* ==========================================
           RESPONSIVE
        ========================================== */

        @media(max-width: 1000px) {

            .hero-grid,
            .impact-grid,
            .story-grid {
                grid-template-columns: 1fr;
            }


            .work-grid {
                grid-template-columns: 1fr 1fr;
            }


            .help-grid {
                grid-template-columns: 1fr 1fr;
            }


            .hero-content {
                text-align: center;
            }


            .hero-content p {
                margin: auto;
            }


            .hero-buttons {
                justify-content: center;
            }

        }


        @media(max-width: 650px) {

            .hero {
                padding: 60px 0;
            }


            .hero-content h1 {
                font-size: 40px;
            }


            .hero-image img {
                height: 380px;
            }


            .hero-small-card {
                left: 10px;
            }


            .work-grid,
            .help-grid,
            .process-grid,
            .involved-grid {
                grid-template-columns: 1fr;
            }


            .intro h2,
            .heading h2 {
                font-size: 30px;
            }


            .impact-content h2,
            .story-content h2 {
                font-size: 30px;
            }


            .stats {
                grid-template-columns: 1fr;
            }


            .cta-content h2 {
                font-size: 30px;
            }


            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

        }


        /* ==========================================
           ANIMATION ON SCROLL
        ========================================== */

        .aos {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .aos-left {
            opacity: 0;
            transform: translateX(-60px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .aos-right {
            opacity: 0;
            transform: translateX(60px);
            transition: opacity .8s ease, transform .8s ease;
        }

        .aos.show,
        .aos-left.show,
        .aos-right.show {
            opacity: 1;
            transform: translate(0);
        }

        .work-card:nth-child(1),
        .help-card:nth-child(1),
        .process-card:nth-child(1) {
            transition-delay: .05s;
        }

        .work-card:nth-child(2),
        .help-card:nth-child(2),
        .process-card:nth-child(2) {
            transition-delay: .15s;
        }

        .work-card:nth-child(3),
        .help-card:nth-child(3),
        .process-card:nth-child(3) {
            transition-delay: .25s;
        }

        .work-card:nth-child(4) {
            transition-delay: .35s;
        }

        .work-card:nth-child(5) {
            transition-delay: .45s;
        }

        .work-card:nth-child(6) {
            transition-delay: .55s;
        }

        .hero-content {
            animation: heroText .9s ease both;
        }

        .hero-image {
            animation: heroImage .9s ease .15s both;
        }

        .hero-small-card {
            animation: floatCard 3s ease-in-out infinite;
        }

        @keyframes heroText {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes heroImage {
            from {
                opacity: 0;
                transform: translateX(50px) scale(.96);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }

        @keyframes floatCard {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .btn,
        .work-card,
        .help-card,
        .process-card,
        .stat-box,
        .involved-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        @media (prefers-reduced-motion: reduce) {
            .aos,
            .aos-left,
            .aos-right {
                opacity: 1;
                transform: none;
                transition: none;
            }

            .hero-content,
            .hero-image,
            .hero-small-card {
                animation: none;
            }
        }

    </style>

</head>


<body>


<!-- ==================================================
     HERO
================================================== -->

<section class="hero">

    <div class="container hero-grid">

        <div class="hero-content">

            <span>OUR WORK</span>

            <h1>
                Together We Can
                <strong>Make A Difference.</strong>
            </h1>

            <p>
                Hope Rise works to create opportunities, support
                communities and bring hope to people facing difficult
                circumstances. Every contribution helps us move one
                step closer to a better future.
            </p>


            <div class="hero-buttons">

                <a href="#work" class="btn btn-orange">
                    Explore Our Work
                </a>

                <a href="#involved" class="btn btn-white">
                    Get Involved
                </a>

            </div>

        </div>


        <div class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1000&q=80"
                alt="People volunteering">

            <div class="hero-small-card">

                <i class="fa-solid fa-heart"></i>

                <div>

                    <strong>
                        Together We Rise
                    </strong>

                    <p>
                        Your support creates hope.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ==================================================
     INTRO
================================================== -->

<section class="intro">

    <div class="container">

        <span class="section-label">
            MAKING AN IMPACT
        </span>

        <h2>
            Turning Kindness Into Real Change
        </h2>

        <p>
            Our work focuses on supporting people and communities
            through meaningful initiatives. We believe that when
            people come together, even a small action can create
            a lasting impact.
        </p>

    </div>

</section>



<!-- ==================================================
     OUR WORK
================================================== -->

<section class="our-work" id="work">

    <div class="container">

        <div class="heading aos">

            <span class="section-label">
                WHAT WE DO
            </span>

            <h2>
                Our Work
            </h2>

            <p>
                Creating support and opportunities where they are needed most.
            </p>

        </div>


        <div class="work-grid">


            <!-- EDUCATION -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80"
                        alt="Children education">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-book-open"></i>

                    </div>

                    <h3>
                        Education
                    </h3>

                    <p>
                        Helping children and young people access
                        learning opportunities and build brighter futures.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>



            <!-- FOOD -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=800&q=80"
                        alt="Food distribution">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-bowl-food"></i>

                    </div>

                    <h3>
                        Food & Essentials
                    </h3>

                    <p>
                        Supporting families with essential food and
                        resources during challenging times.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>



            <!-- HEALTH -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=800&q=80"
                        alt="Healthcare support">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-heart-pulse"></i>

                    </div>

                    <h3>
                        Healthcare
                    </h3>

                    <p>
                        Supporting access to healthcare and helping
                        vulnerable people receive essential assistance.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>



            <!-- COMMUNITY -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=800&q=80"
                        alt="Community volunteers">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-people-group"></i>

                    </div>

                    <h3>
                        Community Support
                    </h3>

                    <p>
                        Working with communities to create support
                        networks and meaningful opportunities.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>



            <!-- WOMEN -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1594708767771-a7502209ff51?auto=format&fit=crop&w=800&q=80"
                        alt="Women support">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-hands-holding-child"></i>

                    </div>

                    <h3>
                        Empowerment
                    </h3>

                    <p>
                        Creating opportunities that help individuals
                        become more independent and confident.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>



            <!-- EMERGENCY -->

            <div class="work-card aos">

                <div class="work-image">

                    <img
                        src="https://images.unsplash.com/photo-1593113646773-028c64a8f1b8?auto=format&fit=crop&w=800&q=80"
                        alt="Emergency support">

                </div>


                <div class="work-content">

                    <div class="work-icon">

                        <i class="fa-solid fa-hand-holding-medical"></i>

                    </div>

                    <h3>
                        Emergency Support
                    </h3>

                    <p>
                        Responding to urgent needs and providing
                        assistance when communities need it most.
                    </p>

                    <a href="#" class="work-link">
                        Learn More →
                    </a>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- ==================================================
     IMPACT
================================================== -->

<section class="impact">

    <div class="container impact-grid">


        <div class="impact-image aos-left">

            <img
                src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1000&q=80"
                alt="Children receiving support">

        </div>


        <div class="impact-content aos-right">

            <span class="section-label">
                OUR IMPACT
            </span>

            <h2>
                Every Contribution
                Creates A Ripple Of Hope.
            </h2>

            <p>
                When people choose to support a cause, their
                contribution becomes part of something bigger.
                At Hope Rise, we aim to turn generosity into
                meaningful support for people and communities.
            </p>


            <div class="stats">

                <div class="stat-box aos">

                    <strong>500+</strong>

                    <span>
                        People Supported
                    </span>

                </div>


                <div class="stat-box aos">

                    <strong>25+</strong>

                    <span>
                        Community Programs
                    </span>

                </div>


                <div class="stat-box aos">

                    <strong>100+</strong>

                    <span>
                        Volunteers
                    </span>

                </div>


                <div class="stat-box aos">

                    <strong>10+</strong>

                    <span>
                        Active Causes
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- ==================================================
     HOW WE HELP
================================================== -->

<section class="help">

    <div class="container">

        <div class="heading aos">

            <span class="section-label">
                HOW WE HELP
            </span>

            <h2>
                Support That Matters
            </h2>

            <p>
                Our approach is built around people, dignity and community.
            </p>

        </div>


        <div class="help-grid">


            <div class="help-card aos">

                <i class="fa-solid fa-hand-holding-heart"></i>

                <h3>
                    Direct Support
                </h3>

                <p>
                    Providing assistance where it can have
                    the greatest practical impact.
                </p>

            </div>


            <div class="help-card aos">

                <i class="fa-solid fa-graduation-cap"></i>

                <h3>
                    Better Opportunities
                </h3>

                <p>
                    Helping people access education,
                    resources and new opportunities.
                </p>

            </div>


            <div class="help-card aos">

                <i class="fa-solid fa-users"></i>

                <h3>
                    Community
                </h3>

                <p>
                    Bringing people together to support
                    one another and create positive change.
                </p>

            </div>


            <div class="help-card aos">

                <i class="fa-solid fa-seedling"></i>

                <h3>
                    Long-Term Change
                </h3>

                <p>
                    Working toward sustainable solutions
                    that can benefit communities over time.
                </p>

            </div>


        </div>

    </div>

</section>



<!-- ==================================================
     GET INVOLVED
================================================== -->

<section class="involved" id="involved">

    <div class="container">

        <div class="heading aos">

            <span class="section-label">
                GET INVOLVED
            </span>

            <h2>
                You Can Be Part Of The Change
            </h2>

            <p>
                There are many ways you can support the Hope Rise mission.
            </p>

        </div>


        <div class="involved-grid">


            <div class="involved-card aos">

                <img
                    src="https://images.unsplash.com/photo-1599059813005-11265ba4b4d1?auto=format&fit=crop&w=1000&q=80"
                    alt="Volunteers">

                <div class="involved-overlay">

                    <h3>
                        Volunteer
                    </h3>

                    <p>
                        Give your time, skills and energy to
                        help support our work and community programs.
                    </p>

                    <a href="#">
                        Become A Volunteer
                    </a>

                </div>

            </div>



            <div class="involved-card aos">

                <img
                    src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1000&q=80"
                    alt="Donation">

                <div class="involved-overlay">

                    <h3>
                        Donate
                    </h3>

                    <p>
                        Your contribution can help provide essential
                        support and create opportunities for people in need.
                    </p>

                    <a href="#">
                        Donate Now
                    </a>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- ==================================================
     DONATION PROCESS
================================================== -->

<section class="process">

    <div class="container">

        <div class="heading aos">

            <span class="section-label">
                MAKE AN IMPACT
            </span>

            <h2>
                Your Support In Three Steps
            </h2>

            <p>
                Making a contribution can be simple and meaningful.
            </p>

        </div>


        <div class="process-grid">


            <div class="process-card aos">

                <div class="process-number">
                    01
                </div>

                <h3>
                    Choose A Cause
                </h3>

                <p>
                    Explore the causes and campaigns
                    you would like to support.
                </p>

            </div>


            <div class="process-card aos">

                <div class="process-number">
                    02
                </div>

                <h3>
                    Make Your Contribution
                </h3>

                <p>
                    Choose an amount and make your
                    contribution securely.
                </p>

            </div>


            <div class="process-card aos">

                <div class="process-number">
                    03
                </div>

                <h3>
                    Create Hope
                </h3>

                <p>
                    Your support becomes part of a larger
                    effort to create meaningful change.
                </p>

            </div>


        </div>

    </div>

</section>



<!-- ==================================================
     OUR STORY
================================================== -->

<section class="story">

    <div class="container story-grid">


        <div class="story-content aos-left">

            <span class="section-label">
                OUR MISSION
            </span>

            <h2>
                Hope Begins When
                Someone Decides To Help.
            </h2>

            <p>
                Hope Rise was created with a simple belief:
                everyone deserves an opportunity to live with
                dignity, hope and opportunity.
            </p>

            <p>
                Through donations, volunteers and community
                partnerships, we work to support meaningful
                causes and help create positive change.
            </p>

            <a href="#" class="btn btn-orange">
                Support Our Mission
            </a>

        </div>


        <div class="story-image aos-right">

            <img
                src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1000&q=80"
                alt="People helping each other">

        </div>


    </div>

</section>



<!-- ==================================================
     FINAL CTA
================================================== -->

<section class="cta">

    <div class="container cta-content aos">

        <h2>
            Be The Reason Someone Has Hope.
        </h2>

        <p>
            Whether you donate, volunteer or simply spread
            awareness, your action can help make a difference.
        </p>


        <div class="cta-buttons">

            <a href="#" class="cta-donate">
                Donate Now
            </a>

            <a href="#" class="cta-work">
                Get Involved
            </a>

        </div>

    </div>

</section>



<script>
document.addEventListener("DOMContentLoaded", function () {

    const animatedElements = document.querySelectorAll(
        ".aos, .aos-left, .aos-right"
    );

    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {
                entry.target.classList.add("show");
            } else {
                entry.target.classList.remove("show");
            }

        });

    }, {
        threshold: 0.15,
        rootMargin: "0px 0px -60px 0px"
    });

    animatedElements.forEach((element) => {
        observer.observe(element);
    });

});
</script>

</body>

</html>

<?php require __DIR__ . '/footer.php'; ?>

