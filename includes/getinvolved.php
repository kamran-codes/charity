<?php require __DIR__ . '/header.php'; ?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hope Rise | Make a Difference</title>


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

        /* ========================================
           BASIC
        ======================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {
            font-family: "Poppins", sans-serif;

            background: #fff;

            color: #222;
        }


        a {
            text-decoration: none;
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


        /* ========================================
           HERO
        ======================================== */

        .difference-hero {

            padding: 100px 0;

            background: #fff8f5;
        }


        .hero-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            align-items: center;

            gap: 70px;
        }


        .hero-text span {

            color: #e0522f;

            font-size: 13px;

            font-weight: 700;

            letter-spacing: 2px;
        }


        .hero-text h1 {

            font-size: 58px;

            line-height: 1.15;

            margin: 18px 0;
        }


        .hero-text h1 strong {

            color: #e0522f;
        }


        .hero-text p {

            color: #777;

            line-height: 1.8;

            max-width: 550px;

            font-size: 15px;
        }


        .hero-buttons {

            display: flex;

            gap: 15px;

            margin-top: 30px;
        }


        .btn-primary {

            background: #e0522f;

            color: #fff;

            padding: 14px 25px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;
        }


        .btn-outline {

            border: 1px solid #e0522f;

            color: #e0522f;

            padding: 14px 25px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;
        }


        /* HERO IMAGE */

        .hero-image {

            position: relative;
        }


        .hero-image img {

            height: 500px;

            object-fit: cover;

            border-radius: 25px;
        }


        .hero-image-card {

            position: absolute;

            bottom: 25px;

            left: -25px;

            background: #fff;

            padding: 18px 22px;

            border-radius: 12px;

            display: flex;

            align-items: center;

            gap: 12px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }


        .hero-image-icon {

            width: 45px;

            height: 45px;

            background: #e0522f;

            color: #fff;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .hero-image-card strong {

            font-size: 13px;
        }


        .hero-image-card p {

            color: #777;

            font-size: 10px;

            margin-top: 3px;
        }



        /* ========================================
           GET INVOLVED
        ======================================== */

        .get-involved {

            padding: 100px 0;

            background: #fff;
        }


        .section-heading {

            text-align: center;

            max-width: 700px;

            margin: 0 auto 60px;
        }


        .section-heading span {

            color: #e0522f;

            font-size: 12px;

            font-weight: 700;

            letter-spacing: 2px;
        }


        .section-heading h2 {

            font-size: 42px;

            line-height: 1.2;

            margin: 15px 0;
        }


        .section-heading p {

            color: #777;

            line-height: 1.8;

            font-size: 14px;
        }


        /* INVOLVED GRID */

        .involved-grid {

            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 22px;
        }


        .involved-card {

            background: #fff;

            border: 1px solid #eee;

            border-radius: 18px;

            padding: 30px 25px;

            transition: 0.3s;
        }


        .involved-card:hover {

            transform: translateY(-8px);

            border-color: #e0522f;

            box-shadow:
                0 15px 35px rgba(224,82,47,0.10);
        }


        .involved-icon {

            width: 58px;

            height: 58px;

            background: #fff0eb;

            color: #e0522f;

            border-radius: 14px;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 22px;

            margin-bottom: 22px;
        }


        .involved-card h3 {

            font-size: 19px;

            margin-bottom: 12px;
        }


        .involved-card p {

            color: #777;

            font-size: 13px;

            line-height: 1.8;

            min-height: 120px;
        }


        .involved-card a {

            color: #e0522f;

            font-size: 13px;

            font-weight: 600;

            display: inline-flex;

            gap: 7px;

            align-items: center;

            margin-top: 20px;
        }


        .involved-card a i {

            transition: 0.3s;
        }


        .involved-card:hover a i {

            transform: translateX(5px);
        }



        /* ========================================
           WAYS TO HELP
        ======================================== */

        .ways-help {

            padding: 100px 0;

            background: #fff8f5;
        }


        .ways-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 60px;

            align-items: center;
        }


        .ways-image img {

            height: 480px;

            object-fit: cover;

            border-radius: 22px;
        }


        .ways-content h2 {

            font-size: 38px;

            line-height: 1.2;

            margin-bottom: 18px;
        }


        .ways-content > p {

            color: #777;

            line-height: 1.8;

            font-size: 14px;

            margin-bottom: 30px;
        }


        .way-item {

            display: flex;

            gap: 18px;

            margin-bottom: 25px;
        }


        .way-number {

            min-width: 42px;

            height: 42px;

            background: #e0522f;

            color: #fff;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: 600;
        }


        .way-item h3 {

            font-size: 17px;

            margin-bottom: 5px;
        }


        .way-item p {

            color: #777;

            font-size: 13px;

            line-height: 1.7;
        }



        /* ========================================
           WHY SUPPORT
        ======================================== */

        .why-support {

            padding: 100px 0;

            background: #fff;
        }


        .support-grid {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 25px;
        }


        .support-card {

            text-align: center;

            padding: 35px 25px;

            border: 1px solid #eee;

            border-radius: 18px;
        }


        .support-card i {

            font-size: 30px;

            color: #e0522f;

            margin-bottom: 18px;
        }


        .support-card h3 {

            font-size: 18px;

            margin-bottom: 10px;
        }


        .support-card p {

            color: #777;

            font-size: 13px;

            line-height: 1.8;
        }



        /* ========================================
           CTA
        ======================================== */

        .difference-cta {

            padding: 80px 0;

            background: #e0522f;

            color: #fff;
        }


        .cta-content {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 30px;
        }


        .cta-content span {

            font-size: 12px;

            letter-spacing: 2px;
        }


        .cta-content h2 {

            font-size: 40px;

            margin: 8px 0;
        }


        .cta-content p {

            font-size: 14px;

            opacity: 0.9;
        }


        .cta-button {

            background: #fff;

            color: #e0522f;

            padding: 15px 28px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;

            white-space: nowrap;
        }


        .cta-button i {

            margin-left: 7px;
        }




        /* ANIMATION ON SCROLL */
        .aos { opacity:0; transform:translateY(50px); transition:opacity .8s ease, transform .8s ease; }
        .aos-left { opacity:0; transform:translateX(-60px); transition:opacity .8s ease, transform .8s ease; }
        .aos-right { opacity:0; transform:translateX(60px); transition:opacity .8s ease, transform .8s ease; }
        .aos.show, .aos-left.show, .aos-right.show { opacity:1; transform:translate(0); }
        .involved-card:nth-child(1), .support-card:nth-child(1) { transition-delay:.05s; }
        .involved-card:nth-child(2), .support-card:nth-child(2) { transition-delay:.15s; }
        .involved-card:nth-child(3), .support-card:nth-child(3) { transition-delay:.25s; }
        .involved-card:nth-child(4) { transition-delay:.35s; }
        .hero-text { animation:heroText .9s ease both; }
        .hero-image { animation:heroImage .9s ease .15s both; }
        @keyframes heroText { from {opacity:0;transform:translateX(-50px)} to {opacity:1;transform:translateX(0)} }
        @keyframes heroImage { from {opacity:0;transform:translateX(50px) scale(.96)} to {opacity:1;transform:translateX(0) scale(1)} }
        .hero-image-card { animation:floatCard 3s ease-in-out infinite; }
        @keyframes floatCard { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        .btn-primary,.btn-outline,.cta-button { transition:transform .3s ease,box-shadow .3s ease; }
        .btn-primary:hover,.btn-outline:hover,.cta-button:hover { transform:translateY(-3px); }
        @media (prefers-reduced-motion: reduce) { .aos,.aos-left,.aos-right{opacity:1;transform:none;transition:none}.hero-text,.hero-image,.hero-image-card{animation:none} }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 1000px) {

            .hero-grid,
            .ways-grid {

                grid-template-columns: 1fr;
            }


            .involved-grid {

                grid-template-columns: repeat(2, 1fr);
            }


            .hero-text {

                text-align: center;
            }


            .hero-text p {

                margin: auto;
            }


            .hero-buttons {

                justify-content: center;
            }


            .support-grid {

                grid-template-columns: 1fr 1fr;
            }

        }


        @media (max-width: 600px) {

            .difference-hero {

                padding: 70px 0;
            }


            .hero-text h1 {

                font-size: 40px;
            }


            .hero-image img {

                height: 380px;
            }


            .hero-image-card {

                left: 10px;
            }


            .involved-grid,
            .support-grid {

                grid-template-columns: 1fr;
            }


            .section-heading h2 {

                font-size: 30px;
            }


            .ways-content h2 {

                font-size: 30px;
            }


            .ways-image img {

                height: 350px;
            }


            .cta-content {

                flex-direction: column;

                text-align: center;
            }

        }

    </style>

</head>


<body>



<!-- =====================================================
     HERO
===================================================== -->

<section class="difference-hero">

    <div class="container hero-grid">


        <div class="hero-text">

            <span>
                MAKE A DIFFERENCE
            </span>


            <h1>

                Your Actions

                <br>

                <strong>Create Hope.</strong>

            </h1>


            <p>

                Every person has the power to make a difference.
                At Hope Rise, we believe that small acts of kindness
                can create meaningful change in people's lives.

            </p>


            <div class="hero-buttons">

                <a href="#get-involved" class="btn-primary">

                    Get Involved

                    <i class="fa-solid fa-arrow-right"></i>

                </a>


                <a href="#ways" class="btn-outline">

                    Learn More

                </a>

            </div>

        </div>



        <div class="hero-image">

            <img
                src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1000&q=80"
                alt="Volunteers helping people">


            <div class="hero-image-card">

                <div class="hero-image-icon">

                    <i class="fa-solid fa-heart"></i>

                </div>


                <div>

                    <strong>
                        Together We Rise
                    </strong>

                    <p>
                        Every helping hand matters.
                    </p>

                </div>

            </div>

        </div>


    </div>

</section>



<!-- =====================================================
     GET INVOLVED
===================================================== -->

<section class="get-involved" id="get-involved">

    <div class="container">


        <div class="section-heading aos">

            <span>
                GET INVOLVED
            </span>


            <h2>

                There Are Many Ways

                <br>

                To Make A Difference

            </h2>


            <p>

                Whether you donate your time, resources or skills,
                there is always a way to help someone in need.

            </p>

        </div>



        <div class="involved-grid">


            <!-- DONATE -->

            <div class="involved-card aos">

                <div class="involved-icon">

                    <i class="fa-solid fa-hand-holding-heart"></i>

                </div>


                <h3>
                    Donate
                </h3>


                <p>

                    Your contribution can help provide food,
                    education, healthcare and essential support
                    to people in need.

                </p>


                <a href="#ways">

                    Donate Now

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- VOLUNTEER -->

            <div class="involved-card aos">

                <div class="involved-icon">

                    <i class="fa-solid fa-people-group"></i>

                </div>


                <h3>
                    Volunteer
                </h3>


                <p>

                    Give your time and skills to support our
                    campaigns and make a meaningful difference
                    in your community.

                </p>


                <a href="#ways">

                    Become A Volunteer

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- FUNDRAISE -->

            <div class="involved-card aos">

                <div class="involved-icon">

                    <i class="fa-solid fa-bullhorn"></i>

                </div>


                <h3>
                    Fundraise
                </h3>


                <p>

                    Start a fundraising initiative and encourage
                    your friends and community to support a
                    meaningful cause.

                </p>


                <a href="#ways">

                    Start Fundraising

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- AWARENESS -->

            <div class="involved-card aos">

                <div class="involved-icon">

                    <i class="fa-solid fa-share-nodes"></i>

                </div>


                <h3>
                    Spread Awareness
                </h3>


                <p>

                    Share our mission with friends and family
                    and help more people discover the importance
                    of giving.

                </p>


                <a href="#ways">

                    Spread The Word

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     WAYS TO HELP
===================================================== -->

<section class="ways-help" id="ways">

    <div class="container ways-grid">


        <div class="ways-image aos-left">

            <img
                src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?auto=format&fit=crop&w=1000&q=80"
                alt="Charity volunteers">

        </div>



        <div class="ways-content aos-right">

            <h2>

                One Action Can

                <br>

                Start A Ripple Of Hope

            </h2>


            <p>

                You don't need to do something extraordinary.
                Sometimes, a simple act of kindness is enough
                to change someone's day or even their life.

            </p>



            <div class="way-item aos">

                <div class="way-number">
                    01
                </div>


                <div>

                    <h3>
                        Give What You Can
                    </h3>

                    <p>

                        Every contribution, big or small,
                        can help provide essential support.

                    </p>

                </div>

            </div>



            <div class="way-item aos">

                <div class="way-number">
                    02
                </div>


                <div>

                    <h3>
                        Give Your Time
                    </h3>

                    <p>

                        Volunteer your time and skills
                        to support people in your community.

                    </p>

                </div>

            </div>



            <div class="way-item aos">

                <div class="way-number">
                    03
                </div>


                <div>

                    <h3>
                        Share The Mission
                    </h3>

                    <p>

                        Tell others about Hope Rise and
                        help spread awareness about important causes.

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     WHY SUPPORT
===================================================== -->

<section class="why-support">

    <div class="container">


        <div class="section-heading aos">

            <span>
                WHY GET INVOLVED
            </span>


            <h2>

                Together, We Can

                <br>

                Create Lasting Change

            </h2>

        </div>



        <div class="support-grid">


            <div class="support-card aos">

                <i class="fa-solid fa-heart"></i>

                <h3>
                    Create Hope
                </h3>

                <p>

                    Your support can bring hope and
                    encouragement to people facing difficult times.

                </p>

            </div>



            <div class="support-card aos">

                <i class="fa-solid fa-users"></i>

                <h3>
                    Strengthen Communities
                </h3>

                <p>

                    Working together helps build stronger
                    and more supportive communities.

                </p>

            </div>



            <div class="support-card aos">

                <i class="fa-solid fa-seedling"></i>

                <h3>
                    Build A Better Future
                </h3>

                <p>

                    Your involvement can help create better
                    opportunities for future generations.

                </p>

            </div>


        </div>

    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="difference-cta">

    <div class="container cta-content aos">


        <div>

            <span>
                START TODAY
            </span>


            <h2>
                Be The Reason Someone Smiles
            </h2>


            <p>

                Your time, kindness and support can make
                a meaningful difference.

            </p>

        </div>


        <a href="#" class="cta-button">

            Get Involved

            <i class="fa-solid fa-arrow-right"></i>

        </a>


    </div>

</section>




<script>
document.addEventListener("DOMContentLoaded",function(){const e=document.querySelectorAll(".aos,.aos-left,.aos-right");const o=new IntersectionObserver((entries,observer)=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add("show");observer.unobserve(entry.target);}})},{threshold:.15,rootMargin:"0px 0px -60px 0px"});e.forEach(x=>o.observe(x));});
</script>
</body>

</html>

<?php require __DIR__ . '/footer.php'; ?>