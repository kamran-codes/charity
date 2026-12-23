<?php
$conn = mysqli_connect("localhost", "root", "", "charity", 3307);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM campaigns";
$result = mysqli_query($conn, $sql);

$web = "SELECT * FROM users";
$user = mysqli_query($conn, $web);

$done = "SELECT * FROM donations";
$donation = mysqli_query($conn, $done);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hope Rise - Admin Dashboard</title>
    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer">
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f7f5f4;
        }
        /* =========================
           DASHBOARD LAYOUT
        ========================= */
        .dashboard {
            display: flex;
            min-height: 100vh;
        }
        /* =========================
           SIDEBAR
        ========================= */
        .sidebar {
            width: 250px;
            background-color: #c0392b;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 25px 0;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }
        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 20px 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
        .sidebar .brand i {
            font-size: 26px;
        }
        .sidebar .brand span {
            font-size: 20px;
            font-weight: bold;
        }
        .sidebar nav {
            flex: 1;
        }
        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            border-left: 4px solid transparent;
            cursor: pointer;
            transition: 0.2s;
        }
        .sidebar nav a i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }
        .sidebar nav a:hover {
            background-color: #a93226;
        }
        .sidebar nav a.active {
            background-color: #a93226;
            border-left: 4px solid white;
        }
        .sidebar .logout {
            padding: 12px 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }
        .sidebar .logout a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        /* =========================
           MAIN
        ========================= */
        .main {
            flex: 1;
            padding: 30px 35px;
            margin-left: 250px;
        }
        /* =========================
           TOPBAR
        ========================= */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .topbar h1 {
            font-size: 22px;
            margin: 0;
            color: #333;
        }
        .topbar .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 8px 14px;
            border-radius: 30px;
            border: 1px solid #eee;
        }
        .topbar .admin-info i {
            color: #c0392b;
            font-size: 20px;
        }
        .topbar .admin-info span {
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }
        /* =========================
           STATS
        ========================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            border: 1px solid #eee;
        }
        .stat-card .icon-box {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #fdf0ef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #c0392b;
            font-size: 18px;
            flex-shrink: 0;
        }
        .stat-card strong {
            display: block;
            font-size: 20px;
            color: #333;
        }
        .stat-card span {
            font-size: 12px;
            color: #888;
        }
        /* =========================
           PANEL
        ========================= */
        .panel {
            background: white;
            border-radius: 12px;
            border: 1px solid #eee;
            padding: 20px;
        }
        .panel h2 {
            font-size: 16px;
            margin: 0 0 20px 0;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .panel h2 i {
            color: #c0392b;
            font-size: 15px;
        }
        /* =========================
           TABLE
        ========================= */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        table th {
            text-align: left;
            padding: 12px 8px;
            color: #888;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        table td {
            padding: 12px 8px;
            border-bottom: 1px solid #f3f3f3;
            color: #444;
        }
        table tr:hover {
            background: #fafafa;
        }
        table td img {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 6px;
            display: block;
        }
        /* =========================
           BADGES
        ========================= */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge.donor {
            background: #fdf0ef;
            color: #c0392b;
        }
        .badge.admin {
            background: #eef6ee;
            color: #2e7d32;
        }
        .badge.pending {
            background: #fff4e5;
            color: #e67e22;
        }
        /* =========================
           CONTENT SECTIONS
        ========================= */
        .content-section {
            display: none;
            animation: sectionEnter 0.3s ease;
        }
        .content-section.active-section {
            display: block;
        }
        @keyframes sectionEnter {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        /* =========================
           FORM
        ========================= */
        .campaign-form {
            width: 100%;
            max-width: 700px;
            margin: 0 auto;
        }
        .about-charity {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fdf0ef;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #7a2e26;
        }
        .about-charity i {
            font-size: 18px;
            color: #c0392b;
        }
        .input-icon-group {
            position: relative;
            margin-bottom: 18px;
        }
        .input-icon-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        .input-icon-group > i {
            position: absolute;
            left: 10px;
            top: 34px;
            color: #c0392b;
            font-size: 15px;
        }
        .input-icon-group input,
        .input-icon-group select,
        .input-icon-group textarea {
            padding: 10px 10px 10px 32px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            outline: none;
        }
        .input-icon-group input:focus,
        .input-icon-group select:focus,
        .input-icon-group textarea:focus {
            border-color: #c0392b;
        }
        .input-icon-group textarea {
            padding-left: 12px;
            min-height: 100px;
            resize: vertical;
        }
        .input-icon-group textarea + i {
            top: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        button {
            margin-top: 10px;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            background-color: #c0392b;
            color: white;
            border: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }
        button:hover {
            background-color: #a93226;
        }
        button:active {
            transform: scale(0.97);
        }
        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .error {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }
        #message {
            margin-top: 14px;
            font-size: 14px;
            font-weight: bold;
            padding: 10px 12px;
            border-radius: 8px;
            display: none;
        }
        #message.success {
            background: #eef6ee;
            color: #2e7d32;
        }
        #message.fail {
            background: #fdecea;
            color: #c0392b;
        }
        #imagePreview {
            display: none;
            margin-top: 8px;
            border-radius: 8px;
            width: 100%;
            max-height: 160px;
            object-fit: cover;
        }
        #imagePreview.show {
            display: block;
        }
        /* =========================
           ABOUT
        ========================= */
        .about-box {
            max-width: 900px;
            margin: auto;
        }
        .about-box p {
            font-size: 14px;
            color: #555;
            line-height: 1.8;
            margin: 0;
        }
        .about-features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-top: 25px;
        }
        .about-feature {
            background: #fdf0ef;
            padding: 20px;
            border-radius: 10px;
        }
        .about-feature i {
            color: #c0392b;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .about-feature h3 {
            font-size: 14px;
            margin: 5px 0;
            color: #333;
        }
        .about-feature p {
            font-size: 12px;
            line-height: 1.5;
            color: #777;
        }
        /* =========================
           CONTACT
        ========================= */
        .contact-box {
            max-width: 700px;
            margin: auto;
        }
        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 18px 0;
            border-bottom: 1px solid #f3f3f3;
        }
        .contact-item:last-child {
            border-bottom: none;
        }
        .contact-item > i {
            width: 42px;
            height: 42px;
            background: #fdf0ef;
            color: #c0392b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }
        .contact-item strong {
            display: block;
            font-size: 13px;
            color: #333;
            margin-bottom: 5px;
        }
        .contact-item span {
            font-size: 13px;
            color: #888;
        }
        /* =========================
           RESPONSIVE
        ========================= */
        @media(max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .about-features {
                grid-template-columns: 1fr;
            }
        }
        @media(max-width: 700px) {
            .sidebar {
                width: 210px;
            }
            .main {
                margin-left: 210px;
                padding: 20px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        @media(max-width: 550px) {
            .sidebar {
                width: 65px;
                padding-top: 15px;
            }
            .sidebar .brand {
                justify-content: center;
                padding: 10px;
            }
            .sidebar .brand span {
                display: none;
            }
            .sidebar nav a {
                justify-content: center;
                padding: 15px 5px;
                border-left: none;
            }
            .sidebar nav a i {
                font-size: 18px;
            }
            .sidebar nav a {
                font-size: 0;
            }
            .sidebar .logout {
                padding: 15px 5px;
            }
            .sidebar .logout a {
                justify-content: center;
                font-size: 0;
            }
            .sidebar .logout i {
                font-size: 18px;
            }
            .main {
                margin-left: 65px;
                padding: 15px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .topbar {
                align-items: flex-start;
                gap: 10px;
            }
            .topbar h1 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
<div class="dashboard">
    <!-- =====================================================
         SIDEBAR
    ====================================================== -->
    <div class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-hands-holding"></i>
            <span>Hope Rise</span>
        </div>
        <nav>
            <a href="#"
               class="active"
               data-section="campaign"
               data-title="Campaign">
                <i class="fa-solid fa-bullhorn"></i>
                Campaign
            </a>
            <a href="#"
               data-section="users"
               data-title="Users">
                <i class="fa-solid fa-users"></i>
                Users
            </a>
            <a href="#"
               data-section="donation"
               data-title="Donations">
                <i class="fa-solid fa-hand-holding-heart"></i>
                Donation
            </a>
            <a href="#"
               data-section="Campaignlist"
               data-title="Campaign List">
                <i class="fa-solid fa-list"></i>
                Campaign List
            </a>
            <a href="#"
               data-section="about"
               data-title="About Us">
                <i class="fa-solid fa-circle-info"></i>
                About Us
            </a>
            <a href="#"
               data-section="contact"
               data-title="Contact Us">
                <i class="fa-solid fa-envelope-open-text"></i>
                Contact Us
            </a>
        </nav>
        <div class="logout">
            <a href="/charity/logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </div>
    </div>
    <!-- =====================================================
         MAIN CONTENT
    ====================================================== -->
    <div class="main">
        <!-- TOPBAR -->
        <div class="topbar">
            <h1 id="pageTitle">
                Campaign
            </h1>
            <div class="admin-info">
                <i class="fa-solid fa-circle-user"></i>
                <span>Admin</span>
            </div>
        </div>
        <!-- =====================================================
             CAMPAIGN
        ====================================================== -->
        <section id="campaign"
                 class="content-section active-section">
            <div class="panel campaign-form">
                <h2>
                    <i class="fa-solid fa-bullhorn"></i>
                    Add Campaign
                </h2>
                <div class="about-charity">
                    <i class="fa-solid fa-bullhorn"></i>
                    <span>
                        Fill in the details below to launch a new
                        fundraising campaign.
                    </span>
                </div>
                <form id="campaignForm" method="POST" enctype="multipart/form-data">
                    <!-- UPDATE-RELATED CHANGE: hidden fields so the same form can ADD or UPDATE -->
                    <input type="hidden" id="formAction" name="action" value="ADD">
                    <input type="hidden" id="campaignId" name="id" value="">
                    <!-- TITLE -->
                    <div class="input-icon-group">
                        <label for="title">Title</label>
                        <i class="fa-solid fa-heading"></i>
                        <input type="text" id="title" name="title">
                        <span class="error" id="titleErr"></span>
                    </div>
                    <!-- DESCRIPTION -->
                    <div class="input-icon-group">
                        <label for="description">
                            Description
                        </label>
                        <i class="fa-solid fa-align-left"></i>
                        <textarea id="description" name="description"></textarea>
                        <span class="error" id="descriptionErr"></span>
                    </div>
                    <!-- GOAL + RAISED -->
                    <div class="form-row">
                        <div class="input-icon-group">
                            <label for="goal_amount">
                                Goal Amount (₹)
                            </label>
                            <i class="fa-solid fa-bullseye"></i>
                            <input type="number"
                                   id="goal_amount"
                                   name="goal_amount"
                                   min="1"
                                   step="0.01">
                            <span class="error"
                                  id="goalErr"></span>
                        </div>
                        <div class="input-icon-group">
                            <label for="raised_amount">
                                Raised Amount (₹)
                            </label>
                            <i class="fa-solid fa-sack-dollar"></i>
                            <input type="number"
                                   id="raised_amount"
                                   name="raised_amount"
                                   min="0"
                                   step="0.01">
                            <span class="error"
                                  id="raisedErr"></span>
                        </div>
                    </div>
                    <!-- END DATE + CREATED DATE -->
                    <div class="form-row">
                        <div class="input-icon-group">
                            <label for="end_date">
                                End Date
                            </label>
                            <i class="fa-solid fa-calendar-days"></i>
                            <input type="date"
                                   id="end_date"
                                   name="end_date">
                            <span class="error"
                                  id="dateErr"></span>
                        </div>
                        <div class="input-icon-group">
                            <label for="created_at">
                                Created At
                            </label>
                            <i class="fa-solid fa-clock"></i>
                            <input type="date"
                                   id="created_at"
                                   name="created_at">
                            <span class="error"
                                  id="createdErr"></span>
                        </div>
                    </div>
                    <!-- IMAGE -->
                    <div class="input-icon-group">
                        <label for="image_path">
                            Campaign Image
                        </label>
                        <i class="fa-solid fa-image"></i>
                        <input type="file"
                               id="image_path"
                               name="image_path"
                               accept="image/*">
                        <span class="error"
                              id="imageErr"></span>
                        <img id="imagePreview"
                             src=""
                             alt="Preview">
                    </div>
                    <!-- STATUS -->
                    <div class="input-icon-group">
                        <label for="status">
                            Status
                        </label>
                        <i class="fa-solid fa-circle-check"></i>
                        <select id="status"
                                name="status">
                            <option value="active">
                                Active
                            </option>
                            <option value="completed">
                                Completed
                            </option>
                            <option value="archived">
                                Archived
                            </option>
                        </select>
                        <span class="error"
                              id="statusErr"></span>
                    </div>
                    <button type="submit">
                        <i class="fa-solid fa-plus"></i>
                        Add Campaign
                    </button>
                    <div id="message"></div>
                </form>
            </div>
        </section>
        <!-- =====================================================
             USERS
        ====================================================== -->
        <section id="users"
                 class="content-section">
            <div class="panel">
                <h2>
                    <i class="fa-solid fa-users"></i>
                    Users
                </h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created At</th>
                                <th>PhoneNumber</th>
                                <th>Address</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($r = mysqli_fetch_assoc($user)){ ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['id']) ?></td>

                            <td><?php echo $r['name'] ?></td>
                            <td><?php echo $r['email'] ?></td>
                            <td><?php echo $r['role'] ?></td>
                            <td><?php echo $r['created_at'] ?></td>
                            <td><?php echo $r['phone_number'] ?></td>
                            <td><?php echo $r['address'] ?></td>
                            <td><button type="button" class="usereditbtn" data-id="<?php echo $x['id']; ?>">  Edit</button></td>                       

                            <td><button>Delete</button></td>
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <!-- =====================================================
             DONATION
        ====================================================== -->
        <section id="donation"
                 class="content-section">
            <div class="panel">
                <h2>
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    Donations
                </h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>User_id</th>
                                <th>Campaign_id</th>
                                <th>Amount</th>
                                <th>Transaction_id</th>
                                <th>Status</th>
                                <th>Donated_at</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($x = mysqli_fetch_assoc($donation)){ ?>
                        <tr>
                            <td><?php echo $x['id'] ?></td>
                            <td><?php echo $x['user_id'] ?></td>
                            <td><?php echo $x['campaign_id'] ?></td>
                            <td><?php echo $x['amount'] ?></td>
                            <td><?php echo $x['transaction_id'] ?></td>
                            <td><?php echo $x['status'] ?></td>
                            <td><?php echo $x['donated_at'] ?></td>
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <!-- =====================================================
             ABOUT US
        ====================================================== -->
        <section id="about"
                 class="content-section">
            <div class="panel about-box">
                <h2>
                    <i class="fa-solid fa-circle-info"></i>
                    About Us
                </h2>
                <p>
                    Hope Rise connects donors with verified NGO
                    partners to bring transparent, trackable relief
                    to families in need. Every rupee raised is tied
                    to a real campaign, with live progress visible
                    to every donor.
                </p>
                <div class="about-features">
                    <div class="about-feature">
                        <i class="fa-solid fa-shield-heart"></i>
                        <h3>
                            Transparent
                        </h3>
                        <p>
                            We provide transparent information
                            about campaigns and donations.
                        </p>
                    </div>
                    <div class="about-feature">
                        <i class="fa-solid fa-hand-holding-heart"></i>
                        <h3>
                            Trusted
                        </h3>
                        <p>
                            Our platform connects donors with
                            genuine fundraising campaigns.
                        </p>
                    </div>
                    <div class="about-feature">
                        <i class="fa-solid fa-people-group"></i>
                        <h3>
                            Community
                        </h3>
                        <p>
                            Together we can support families
                            and communities in need.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- =====================================================
             CONTACT US
        ====================================================== -->
        <section id="contact"
                 class="content-section">
            <div class="panel contact-box">
                <h2>
                    <i class="fa-solid fa-envelope-open-text"></i>
                    Contact Us
                </h2>
                <div class="contact-item">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <strong>
                            Email
                        </strong>
                        <span>
                            support@hoperise.org
                        </span>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <strong>
                            Phone
                        </strong>
                        <span>
                            +91 98765 43210
                        </span>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <strong>
                            Address
                        </strong>
                        <span>
                            Meerut, Uttar Pradesh, India
                        </span>
                    </div>
                </div>
            </div>
        </section>
        <!-- =====================================================
             CAMPAIGN LIST
        ====================================================== -->
        <section id="Campaignlist"
                 class="content-section">
            <div class="panel">
                <h2>
                    <i class="fa-solid fa-bullhorn"></i>
                    Campaign List
                </h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Goal Amount</th>
                                <th>Raised Amount</th>
                                <th>Image</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($x = mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td><?php echo htmlspecialchars($x['id']) ?></td>
                            <td><?php echo htmlspecialchars($x['title']) ?></td>
                            <td><?php echo htmlspecialchars($x['description']) ?></td>
                            <td><?php echo htmlspecialchars($x['goal_amount']) ?></td>
                            <td><?php echo htmlspecialchars($x['raised_amount']) ?></td>
                            <td>
                                <?php if (!empty($x['image_path'])) { ?>
           <a href="<?php echo htmlspecialchars($x['image_path']) ?>" target="_blank" rel="noopener noreferrer">View Image</a>                               
 
 <?php } else { ?>
                                &mdash;
                                <?php } ?>
                            </td>
                            <td><?php echo htmlspecialchars($x['end_date']) ?></td>
                            <td><?php echo htmlspecialchars($x['status']) ?></td>
                            <td><?php echo htmlspecialchars($x['created_at']) ?></td>
        <td><button type="button" class="editbtn" data-id="<?php echo $x['id']; ?>">  Edit</button></td>                       
     </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div><!-- /.main -->
</div><!-- /.dashboard -->

<script>
$(function () {
   
    let today = new Date()
        .toISOString()
        .split("T")[0];
    $("#created_at").val(today);
    
    $(".sidebar nav a").on("click", function (e) {
        e.preventDefault();
      
        $(".sidebar nav a")
            .removeClass("active");
   
        $(this)
            .addClass("active");
       
        let section = $(this)
            .data("section");
       
        let title = $(this)
            .data("title");
        
        $(".content-section")
            .removeClass("active-section")
            .hide();
        // Show selected section
        $("#" + section)
            .addClass("active-section")
            .fadeIn(250);
        // Change heading
        $("#pageTitle")
            .text(title);
    });
   
    $("#image_path").on("change", function () {
        let file = this.files && this.files[0];
        if (!file) {
            $("#imagePreview")
                .removeClass("show")
                .attr("src", "");
            return;
        }
        let reader = new FileReader();
        reader.onload = function (e) {
            $("#imagePreview")
                .attr("src", e.target.result)
                .addClass("show");
        };
        reader.readAsDataURL(file);
    });
    
    function validateTitle() {
        let val = $("#title")
            .val()
            .trim();
        if (val === "") {
            $("#titleErr")
                .text("Title is required");
            return false;
        }
        $("#titleErr").text("");
        return true;
    }
    function validateDescription() {
        let val = $("#description")
            .val()
            .trim();
        if (val === "") {
            $("#descriptionErr")
                .text("Description is required");
            return false;
        }
        $("#descriptionErr").text("");
        return true;
    }
    function validateGoal() {
        let val = $("#goal_amount")
            .val();
        if (
            val === "" ||
            Number(val) <= 0
        ) {
            $("#goalErr")
                .text("Enter a valid goal amount");
            return false;
        }
        $("#goalErr").text("");
        return true;
    }
    function validateRaised() {
        let val = $("#raised_amount")
            .val();
        let goal = $("#goal_amount")
            .val();
        if (
            val === "" ||
            Number(val) < 0
        ) {
            $("#raisedErr")
                .text("Enter a valid raised amount");
            return false;
        }
        if (
            goal !== "" &&
            Number(val) > Number(goal)
        ) {
            $("#raisedErr")
                .text(
                    "Raised amount cannot exceed goal amount"
                );
            return false;
        }
        $("#raisedErr").text("");
        return true;
    }
    function validateDate() {
        let val = $("#end_date")
            .val();
        if (val === "") {
            $("#dateErr")
                .text("End date is required");
            return false;
        }
        let today = new Date()
            .toISOString()
            .split("T")[0];
        if (val < today) {
            $("#dateErr")
                .text(
                    "End date cannot be in the past"
                );
            return false;
        }
        $("#dateErr").text("");
        return true;
    }
    function validateCreatedAt() {
        let val = $("#created_at").val();

        if (val === "") {
            $("#createdErr").text("Created date is required");
            return false;
        }
        $("#createdErr").text("");
        return true;
    }
    function validateImage() {
        let val = $("#image_path").val().trim();

        /* UPDATE-RELATED CHANGE: image not mandatory while editing,
           because the user may want to keep the existing image */
        let isEdit = $("#formAction").val() === "UPDATE";
        if (val === "" && !isEdit) {
            $("#imageErr").text("Image is required");
            return false;
        }
        $("#imageErr").text("");
        return true;
    }
    function validateStatus() {
        let val = $("#status").val();

        if (val === "") {
            $("#statusErr").text("Status is required");
            return false;
        }
        $("#statusErr").text("");
        return true;
    }
    /* =====================================================
       LIVE VALIDATION
    ====================================================== */
    $("#title").on("input", validateTitle);

    $("#description").on("input", validateDescription);

    $("#goal_amount").on("input", validateGoal);

    $("#raised_amount").on("input", validateRaised);

    $("#end_date").on("change", validateDate);

    $("#created_at").on("change", validateCreatedAt);

    $("#image_path").on("change", validateImage);

    $("#status").on("change", validateStatus);
    /* =====================================================
       CAMPAIGN FORM SUBMIT
    ====================================================== */
    $("#campaignForm").on("submit", function (event) {

        event.preventDefault();

        let isTitleValid = validateTitle();
        let isDescriptionValid = validateDescription();
        let isGoalValid = validateGoal();
        let isRaisedValid = validateRaised();
        let isDateValid = validateDate();
        let isCreatedValid = validateCreatedAt();
        let isImageValid = validateImage();
        let isStatusValid = validateStatus();

        if (
            !isTitleValid ||
            !isDescriptionValid ||
            !isGoalValid ||
            !isRaisedValid ||
            !isDateValid ||
            !isCreatedValid ||
            !isImageValid ||
            !isStatusValid
        ) {
            return;
        }

        // IMPORTANT
        let formData = new FormData(this);

        let $btn = $(this).find("button[type=submit]");

        /* UPDATE-RELATED CHANGE: decide which PHP file + button text to use */
        let isEdit = $("#formAction").val() === "UPDATE";
        let submitUrl = isEdit
            ? "/charity/config/updatecampaign.php"
            : "/charity/config/campaign.php";

        $btn
            .prop("disabled", true)
            .html(isEdit
                ? '<i class="fa-solid fa-spinner fa-spin"></i> Updating...'
                : '<i class="fa-solid fa-spinner fa-spin"></i> Adding...');

        $.ajax({
            url: submitUrl,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
                console.log(response);

                $("#message")
                    .removeClass("fail")
                    .addClass("success")
                    .text(response)
                    .show();

                alert(response);

                $("#campaignForm")[0].reset();

                /* UPDATE-RELATED CHANGE: reset back to ADD mode after success */
                $("#formAction").val("ADD");
                $("#campaignId").val("");

                $("#imagePreview")
                    .removeClass("show")
                    .attr("src", "");

                $("#created_at").val(today);

                $btn
                    .prop("disabled", false)
                    .html('<i class="fa-solid fa-plus"></i> Add Campaign');
            },

            error: function (xhr) {
                console.log(xhr.responseText);

                $("#message")
                    .removeClass("success")
                    .addClass("fail")
                    .text("Request failed. Please check the server path and PHP file.")
                    .show();

                $btn
                    .prop("disabled", false)
                    .html(isEdit
                        ? '<i class="fa-solid fa-pen"></i> Update Campaign'
                        : '<i class="fa-solid fa-plus"></i> Add Campaign');
            }
        });

    });

    
     function campaigndata(campaign){
        $("#title").val(campaign.title);
        $("#description").val(campaign.description);
        $("#goal_amount").val(campaign.goal_amount);
        $("#raised_amount").val(campaign.raised_amount);
        $("#end_date").val(campaign.end_date);
        $("#status").val(campaign.status);
        $("#created_at").val(campaign.created_at);

        if (campaign.image_path) {
            $("#imagePreview")
                .attr("src", "/charity/" + campaign.image_path)
                .addClass("show");
        }

        $("#formAction").val("UPDATE");
        $("#campaignId").val(campaign.id);
        $("button[type=submit]").html('<i class="fa-solid fa-pen"></i> Update Campaign');
    }

    $(".editbtn").on("click" , function(){

    let id = $(this).data('id');
        $.ajax({
            url:"/charity/config/updatecampaign.php",
            type:"POST",
            data:{
                action :"GET",
                id: id
            },
            
            dataType: "json",
            success: function(res){
                campaigndata(res);
                
                $(".sidebar nav a[data-section='campaign']").trigger("click");
            },
            error: function(){
                alert("id is not found");
            }
        })
    })


});
</script>
</body>
</html>