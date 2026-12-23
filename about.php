<?php require __DIR__ . '/includes/header.php'; ?>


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
    <link rel="stylesheet" href="assets/css/style.css">


    <style>
* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: #fffaf8;
    color: #222;
}

/* ---------- HERO ---------- */
.about-hero {
    min-height: 520px;
    padding: 80px 7%;
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    gap: 60px;
    align-items: center;
    background: linear-gradient(135deg, #fff8f5, #ffffff);
    overflow: hidden;
}

.about-hero-content {
    animation: heroLeft .9s ease both;
}

.about-label {
    display: inline-block;
    color: #c0392b;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 12px;
}

.about-hero h1 {
    font-size: clamp(42px, 5vw, 66px);
    line-height: 1.08;
    margin: 0 0 20px;
}

.about-hero h1 span {
    color: #c0392b;
}

.about-hero p {
    color: #666;
    max-width: 590px;
    line-height: 1.9;
    font-size: 15px;
    margin-bottom: 28px;
}

.about-btn {
    display: inline-block;
    padding: 14px 25px;
    border-radius: 8px;
    background: #c0392b;
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: .3s ease;
}

.about-btn:hover {
    color: #fff;
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(192,57,43,.25);
}

.about-hero-image {
    position: relative;
    animation: heroRight .9s ease .15s both;
}

.about-hero-image img {
    width: 100%;
    height: 430px;
    object-fit: cover;
    border-radius: 28px;
    box-shadow: 0 20px 50px rgba(0,0,0,.14);
}

.about-floating {
    position: absolute;
    left: -25px;
    bottom: 25px;
    background: #fff;
    padding: 17px 22px;
    border-radius: 14px;
    box-shadow: 0 12px 35px rgba(0,0,0,.15);
    display: flex;
    align-items: center;
    gap: 12px;
    animation: float 3s ease-in-out infinite;
}

.about-floating i {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    background: #c0392b;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.about-floating strong {
    font-size: 13px;
}

.about-floating small {
    display: block;
    color: #777;
    font-size: 10px;
    margin-top: 3px;
}

/* ---------- COMMON ---------- */
.about-container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
    padding: 85px 0;
}

.about-header {
    text-align: center;
    margin-bottom: 45px;
}

.about-header i {
    font-size: 50px;
    color: #c0392b;
    margin-bottom: 12px;
}

.about-header h2 {
    margin: 0 0 12px;
    font-size: 36px;
    line-height: 1.25;
}

.about-header p {
    margin: auto;
    max-width: 750px;
    color: #666;
    font-size: 14px;
    line-height: 1.9;
}

/* ---------- INTRO / STORY ---------- */
.about-story {
    background: #fff;
}

.story-box {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 55px;
    align-items: center;
}

.story-image img {
    width: 100%;
    height: 390px;
    object-fit: cover;
    border-radius: 22px;
    box-shadow: 0 15px 40px rgba(0,0,0,.12);
}

.story-content .about-label {
    margin-bottom: 8px;
}

.story-content h2 {
    font-size: 38px;
    line-height: 1.25;
    margin: 8px 0 15px;
}

.story-content p {
    color: #666;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 14px;
}

/* ---------- CARDS ---------- */
.about-section {
    background: #fff7f3;
}

.about-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.about-card {
    background: #fff;
    padding: 30px 25px;
    border-radius: 18px;
    border: 1px solid #f0e7e3;
    box-shadow: 0 5px 20px rgba(0,0,0,.05);
    text-align: center;
    transition: transform .35s ease, box-shadow .35s ease;
}

.about-card:hover {
    transform: translateY(-9px);
    box-shadow: 0 18px 38px rgba(192,57,43,.13);
}

.about-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 17px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff0ec;
    color: #c0392b;
    font-size: 25px;
    transition: .3s ease;
}

.about-card:hover .about-icon {
    background: #c0392b;
    color: #fff;
    transform: rotate(8deg) scale(1.08);
}

.about-card h3 {
    margin: 8px 0 10px;
    font-size: 19px;
}

.about-card p {
    margin: 0;
    color: #666;
    font-size: 13px;
    line-height: 1.75;
}

/* ---------- PLATFORM ---------- */
.platform {
    background: #fff;
}

.platform-box {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 55px;
    align-items: center;
}

.platform-image img {
    width: 100%;
    height: 370px;
    object-fit: cover;
    border-radius: 22px;
}

.platform-content h2 {
    font-size: 38px;
    margin: 10px 0 15px;
}

.platform-content p {
    color: #666;
    line-height: 1.9;
    font-size: 14px;
}

.platform-points {
    display: grid;
    gap: 12px;
    margin-top: 22px;
}

.platform-point {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13px;
    font-weight: 600;
}

.platform-point i {
    color: #c0392b;
}

/* ---------- CTA ---------- */
.about-cta {
    background: #c0392b;
    color: #fff;
    text-align: center;
    padding: 75px 20px;
}

.about-cta h2 {
    font-size: 40px;
    margin: 0 0 12px;
}

.about-cta p {
    max-width: 650px;
    margin: auto;
    line-height: 1.8;
    font-size: 14px;
    opacity: .92;
}

.about-cta .about-btn {
    margin-top: 25px;
    background: #fff;
    color: #c0392b;
}

.about-cta .about-btn:hover {
    color: #c0392b;
}

/* ---------- SCROLL ANIMATION ---------- */
.reveal {
    opacity: 0;
    transform: translateY(55px);
    transition: opacity .8s ease, transform .8s ease;
}

.reveal-left {
    opacity: 0;
    transform: translateX(-65px);
    transition: opacity .8s ease, transform .8s ease;
}

.reveal-right {
    opacity: 0;
    transform: translateX(65px);
    transition: opacity .8s ease, transform .8s ease;
}

.reveal.show,
.reveal-left.show,
.reveal-right.show {
    opacity: 1;
    transform: translate(0);
}

/* Stagger cards */
.about-card:nth-child(1) { transition-delay: .05s; }
.about-card:nth-child(2) { transition-delay: .15s; }
.about-card:nth-child(3) { transition-delay: .25s; }
.about-card:nth-child(4) { transition-delay: .35s; }
.about-card:nth-child(5) { transition-delay: .45s; }
.about-card:nth-child(6) { transition-delay: .55s; }

@keyframes heroLeft {
    from { opacity: 0; transform: translateX(-55px); }
    to { opacity: 1; transform: translateX(0); }
}

@keyframes heroRight {
    from { opacity: 0; transform: translateX(55px) scale(.96); }
    to { opacity: 1; transform: translateX(0) scale(1); }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 900px) {
    .about-hero,
    .story-box,
    .platform-box {
        grid-template-columns: 1fr;
    }

    .about-hero {
        text-align: center;
        padding: 65px 7%;
    }

    .about-hero p {
        margin-left: auto;
        margin-right: auto;
    }

    .about-hero-image {
        max-width: 650px;
        width: 100%;
        margin: auto;
    }

    .about-cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .story-content,
    .platform-content {
        text-align: center;
    }

    .platform-points {
        text-align: left;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
}

@media (max-width: 600px) {
    .about-container {
        width: 92%;
        padding: 60px 0;
    }

    .about-cards {
        grid-template-columns: 1fr;
    }

    .about-hero h1 {
        font-size: 40px;
    }

    .about-hero-image img {
        height: 330px;
    }

    .about-floating {
        left: 10px;
        bottom: 15px;
    }

    .about-header h2,
    .story-content h2,
    .platform-content h2,
    .about-cta h2 {
        font-size: 29px;
    }

    .story-image img,
    .platform-image img {
        height: 300px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation: none !important;
        transition: none !important;
    }

    .reveal,
    .reveal-left,
    .reveal-right {
        opacity: 1;
        transform: none;
    }
}
</style>

</head>



<body>

<!-- HERO -->
<section class="about-hero">
    <div class="about-hero-content">
        <span class="about-label">ABOUT HOPE RISE</span>

        <h1>
            Creating Hope,<br>
            <span>Inspiring Change.</span>
        </h1>

        <p>
            Hope Rise is a charity platform created to connect people,
            campaigns and donors so that every contribution can help
            create a positive impact in society.
        </p>

        <a href="#mission" class="about-btn">
            Discover Our Mission <i class="fa-solid fa-arrow-down"></i>
        </a>
    </div>

    <div class="about-hero-image">
        <img
            src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=1000&q=80"
            alt="People volunteering for a community">

        <div class="about-floating">
            <i class="fa-solid fa-heart"></i>
            <div>
                <strong>Together We Rise</strong>
                <small>Your support creates hope.</small>
            </div>
        </div>
    </div>
</section>

<!-- STORY -->
<section class="about-story" id="mission">
    <div class="about-container">
        <div class="story-box">

            <div class="story-image reveal-left">
                <img
                    src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=1000&q=80"
                    alt="Community support">
            </div>

            <div class="story-content reveal-right">
                <span class="about-label">WHO WE ARE</span>

                <h2>Making Kindness Matter.</h2>

                <p>
                    At Hope Rise, we believe that every act of kindness matters.
                    Our platform helps connect generous people with campaigns
                    that truly need support.
                </p>

                <p>
                    We want to make charitable giving simple, transparent and
                    accessible while helping campaigns reach the support they need.
                </p>

                <a href="includes/ourwork.php" class="about-btn">
                    See Our Work <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- VALUES -->
<section class="about-section">
    <div class="about-container">

        <div class="about-header reveal">
            <span class="about-label">WHAT WE STAND FOR</span>
            <h2>Our Mission, Vision & Values</h2>
            <p>
                We believe that people, communities and organizations can work
                together to create meaningful and lasting positive change.
            </p>
        </div>

        <div class="about-cards">

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h3>Our Mission</h3>
                <p>
                    Our mission is to support people in need and provide
                    transparent opportunities for everyone to contribute.
                </p>
            </div>

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>
                    We want to build a community where every contribution
                    can create hope and bring meaningful change.
                </p>
            </div>

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>Community</h3>
                <p>
                    We believe that together, individuals and organizations
                    can make a bigger difference in society.
                </p>
            </div>

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <h3>Donations</h3>
                <p>
                    Every donation helps support important causes and
                    bring positive changes to people's lives.
                </p>
            </div>

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <h3>Transparency</h3>
                <p>
                    We believe in responsible handling of every contribution
                    made through our platform.
                </p>
            </div>

            <div class="about-card reveal">
                <div class="about-icon">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <h3>Our Impact</h3>
                <p>
                    Our goal is to create long-term positive impact by
                    connecting donors with meaningful campaigns.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- PLATFORM -->
<section class="platform">
    <div class="about-container">
        <div class="platform-box">

            <div class="platform-content reveal-left">
                <span class="about-label">OUR PLATFORM</span>

                <h2>Simple. Transparent. Accessible.</h2>

                <p>
                    Hope Rise is designed to make charitable giving easier.
                    Donors can discover meaningful campaigns while communities
                    can share the causes that need support.
                </p>

                <div class="platform-points">
                    <div class="platform-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Connect donors with meaningful campaigns
                    </div>

                    <div class="platform-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Make charitable support simple
                    </div>

                    <div class="platform-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Encourage community participation
                    </div>

                    <div class="platform-point">
                        <i class="fa-solid fa-circle-check"></i>
                        Promote responsible contribution
                    </div>
                </div>
            </div>

            <div class="platform-image reveal-right">
                <img
                    src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1000&q=80"
                    alt="Children receiving support">
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="about-cta">
    <div class="reveal">
        <h2>Be Part Of The Change.</h2>

        <p>
            Whether you donate, volunteer or simply spread awareness,
            your action can help create hope and meaningful change.
        </p>

        <a href="includes/getinvolved.php" class="about-btn">
            Get Involved <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const elements = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right"
    );

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                entry.target.classList.add("show");
            } else {
                entry.target.classList.remove("show");
            }

        });

    }, {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    });

    elements.forEach(function (element) {
        observer.observe(element);
    });

});
</script>

</body>


</html>

<?php require __DIR__ . '/includes/footer.php'; ?>

