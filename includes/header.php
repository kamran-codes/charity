<?php
session_start();
?>

<header class="site-header">

    <nav class="nav">

        <a href="/charity/index.php" class="logo">
            <i class="fa-solid fa-hands-holding"></i>
            <span>Hope Rise</span>
        </a>

        <ul class="nav3">

            <li>
                <a href="/charity/includes/getinvolved.php">
                    <i class="fa-regular fa-circle-info"></i>
                    Get Involved
                </a>
            </li>

            <li>
                <a href="/charity/about.php">
                    <i class="fa-solid fa-briefcase"></i>
                    About Us
                </a>
            </li>

            <li>
                <a href="/charity/includes/ourwork.php">
                    <i class="fa-solid fa-download"></i>
                    Our Work
                </a>
            </li>

            <li>
                <a href="/charity/contact.php">
                    <i class="fa-solid fa-phone"></i>
                    Contact
                </a>
            </li>

        </ul>

        <ul class="nav3">

            <!-- DONATE -->
            <li>
                <a href="/charity/card.php" id="card">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    Donate
                </a>
            </li>


            <!-- LOGIN / LOGOUT -->

            <?php if(isset($_SESSION['user_id'])){ ?>

                <li>
                    <a href="/charity/logoutuser.php">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Logout
                    </a>
                </li>

            <?php }else{ ?>

                <li>
                    <a href="/charity/signin.php">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Sign in
                    </a>
                </li>

            <?php } ?>

        </ul>

    </nav>

</header>