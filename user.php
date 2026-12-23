<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Form</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
        crossorigin="anonymous"
        referrerpolicy="no-referrer">

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        form {
            width: 70%;
            border: 1px solid black;
            border-radius: 15px;
            margin: 40px auto;
            padding: 30px;
            display: flex;
            gap: 20px;
        }

        form .form-fields {
            flex: 1;
            min-width: 0;
        }

        form .line {
            width: 1px;
            background-color: black;
            align-self: stretch;
        }

        form .input-icon-group {
            position: relative;
            margin-bottom: 15px;
        }

        form .input-icon-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        form .input-icon-group i {
            position: absolute;
            left: 10px;
            top: 34px;
            color: #c0392b;
            font-size: 15px;
        }

        form .input-icon-group input,
        form .input-icon-group select {
            padding: 8px 8px 8px 32px;
            width: 90%;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        form button {
            margin-top: 10px;
            padding: 10px 15px;
            border-radius: 10px;
            width: 30%;
            cursor: pointer;
            background-color: #c0392b;
            color: white;
            border: none;
        }

        form button:hover {
            background-color: #a93226;
        }

        form .about-charity {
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

        form .about-charity i {
            font-size: 18px;
            color: #c0392b;
        }

        form .brand-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 14px;
            padding: 0 10px;
        }

        form .brand-side > i {
            font-size: 48px;
            color: #c0392b;
        }

        form .brand-side > span {
            font-size: 22px;
            font-weight: bold;
        }

        form .brand-side > p {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            margin: 0;
        }

        form .impact-stats {
            display: flex;
            gap: 18px;
            margin-top: 6px;
        }

        form .impact-stats .stat {
            text-align: center;
        }

        form .impact-stats .stat strong {
            display: block;
            font-size: 20px;
            color: #c0392b;
        }

        form .impact-stats .stat span {
            font-size: 11px;
            color: #777;
        }

        form .mission-points {
            list-style: none;
            padding: 0;
            margin: 10px 0 0 0;
            text-align: left;
            width: 100%;
        }

        form .mission-points li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #444;
            margin-bottom: 10px;
        }

        form .mission-points li i {
            color: #c0392b;
            font-size: 14px;
            width: 18px;
        }

        form .testimonial {
            background: #fdf0ef;
            border-radius: 8px;
            padding: 12px 14px;
            margin-top: 10px;
            font-size: 12px;
            color: #7a2e26;
            font-style: italic;
        }

        form .testimonial .author {
            display: block;
            margin-top: 6px;
            font-style: normal;
            font-weight: bold;
            font-size: 11px;
        }

        form .signup-link a {
            color: #c0392b;
            text-decoration: none;
            font-weight: 600;
        }

        .error {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }

        #message {
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <form id="signupForm" method="POST" action="insert.php">

        <!-- Left side -->
        <div class="form-fields">

            <h2>Sign Up Form</h2>

            <div class="about-charity">
                <i class="fa-solid fa-heart"></i>
                <span>
                    Every sign-up helps us reach one more family in need.
                </span>
            </div>

            <!-- Name -->
            <div class="input-icon-group">
                <label for="name">Name</label>
                <i class="fa-solid fa-user"></i>
                <input type="text" id="name" name="name" required>
                <span class="error" id="nameErr"></span>
            </div>

            <!-- Email -->
            <div class="input-icon-group">
                <label for="email">Email</label>
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email" name="email" required>
                <span class="error" id="emailErr"></span>
            </div>

            <!-- Password -->
            <div class="input-icon-group">
                <label for="password">Password</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" required>
                <span class="error" id="passwordErr"></span>
            </div>

            <!-- Address -->
            <div class="input-icon-group">
                <label for="address">Address</label>
                <i class="fa-solid fa-location-dot"></i>
                <input type="text" id="address" name="address" required>
                <span class="error" id="addressErr"></span>
            </div>

            <!-- Phone -->
            <div class="input-icon-group">
                <label for="phone">Phone Number</label>
                <i class="fa-solid fa-phone"></i>
                <input type="text" id="phone" name="phone" required>
                <span class="error" id="phoneErr"></span>
            </div>

            <!-- Role -->
            <div class="input-icon-group">
                <label for="role">Role</label>
                <i class="fa-solid fa-hand-holding-heart"></i>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
<!--                      <option value="admin">Admin</option> 
                      //pass 123456789
 -->                    <option value="donor">Donor</option>
                </select>
                <span class="error" id="roleErr"></span>
            </div>

            <!-- Date -->
            <div class="input-icon-group">
                <label for="date">Date</label>
                <i class="fa-solid fa-calendar-days"></i>
                <input type="date" id="date" name="date" required>
                <span class="error" id="dateErr"></span>
            </div>

            <!-- Submit -->
            <button type="submit">Add</button>

            <!-- AJAX Response -->
            <div id="message"></div>

            <!-- Sign In -->
            <p class="signup-link">
                If you already have an account please sign in
                <a href="signin.php">Sign In</a>
            </p>

        </div>

        <!-- Divider -->
        <div class="line"></div>

        <!-- Right side -->
        <div class="brand-side">

            <i class="fa-solid fa-hands-holding"></i>
            <span>Hope Rise</span>
            <p>Create an account and make a difference</p>

            <div class="impact-stats">
                <div class="stat">
                    <strong>12K+</strong>
                    <span>Donors</span>
                </div>
                <div class="stat">
                    <strong>50K+</strong>
                    <span>Families Helped</span>
                </div>
                <div class="stat">
                    <strong>120+</strong>
                    <span>Active Drives</span>
                </div>
            </div>

            <ul class="mission-points">
                <li><i class="fa-solid fa-check"></i> 100% transparent fund usage</li>
                <li><i class="fa-solid fa-check"></i> Verified NGO partners only</li>
                <li><i class="fa-solid fa-check"></i> Track your donation impact live</li>
            </ul>

            <div class="testimonial">
                "Hope Rise made it so easy to give back and actually see the impact."
                <span class="author">— Priya S., Donor</span>
            </div>

        </div>

    </form>

    <!-- jQuery Validation + AJAX -->
    <script>

        $(function () {

            // NAME
            function validateName() {
                let name = $("#name").val().trim();
                let namePattern = /^[a-zA-Z\s]+$/;

                if (name === "") {
                    $("#nameErr").text("Name is required");
                    return false;
                }
                else if (!namePattern.test(name)) {
                    $("#nameErr").text("Only alphabets are allowed");
                    return false;
                }
                else {
                    $("#nameErr").text("");
                    return true;
                }
            }

            // EMAIL
            function validateEmail() {
                let email = $("#email").val().trim();
                let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

                if (email === "") {
                    $("#emailErr").text("Email is required");
                    return false;
                }
                else if (!emailPattern.test(email)) {
                    $("#emailErr").text("Enter a valid email");
                    return false;
                }
                else {
                    $("#emailErr").text("");
                    return true;
                }
            }

            // PASSWORD
            function validatePassword() {
                let password = $("#password").val();

                if (password === "") {
                    $("#passwordErr").text("Password is required");
                    return false;
                }
                else if (password.length < 9) {
                    $("#passwordErr").text("Password must contain at least 9 characters");
                    return false;
                }
                else {
                    $("#passwordErr").text("");
                    return true;
                }
            }

            // ADDRESS (fixed)
            function validateAddres() {
                let address = $("#address").val().trim();

                if (address === "") {
                    $("#addressErr").text("Address is required");
                    return false;
                }
                else {
                    $("#addressErr").text("");
                    return true;
                }
            }

            // PHONE (fixed)
            function validatePhone() {
                let phone = $("#phone").val().trim();
                let phonePattern = /^[0-9]{10}$/;

                if (phone === "") {
                    $("#phoneErr").text("Phone number is required");
                    return false;
                }
                else if (!phonePattern.test(phone)) {
                    $("#phoneErr").text("Enter a valid 10-digit number");
                    return false;
                }
                else {
                    $("#phoneErr").text("");
                    return true;
                }
            }

            // ROLE
            function validateRole() {
                let role = $("#role").val();

                if (role === "") {
                    $("#roleErr").text("Role is required");
                    return false;
                }
                else {
                    $("#roleErr").text("");
                    return true;
                }
            }

            // DATE
            function validateDate() {
                let date = $("#date").val();

                if (date === "") {
                    $("#dateErr").text("Date is required");
                    return false;
                }
                else {
                    $("#dateErr").text("");
                    return true;
                }
            }

            // Live validation on input
            $("#name").on("input", function () { validateName(); });
            $("#email").on("input", function () { validateEmail(); });
            $("#password").on("input", function () { validatePassword(); });
            $("#address").on("input", function () { validateAddres(); });
            $("#phone").on("input", function () { validatePhone(); });
            $("#role").on("change", function () { validateRole(); });
            $("#date").on("change", function () { validateDate(); });

            // FORM SUBMIT (typo fixed)
            $("#signupForm").on("submit", function (event) {

                event.preventDefault();

                let isNameValid = validateName();
                let isEmailValid = validateEmail();
                let isPasswordValid = validatePassword();
                let isAddressValid = validateAddres();
                let isPhoneValid = validatePhone();
                let isRoleValid = validateRole();
                let isDateValid = validateDate();

                if (
                    !isNameValid ||
                    !isEmailValid ||
                    !isPasswordValid ||
                    !isAddressValid ||
                    !isPhoneValid ||
                    !isRoleValid ||
                    !isDateValid
                ) {
                    return;
                }

                $.ajax({
                    url: "insert.php",
                    type: "POST",
                    data: $("#signupForm").serialize(),

                    success: function (result) {
                        $("#message").text(result);
                        $("#signupForm")[0].reset();
                        alert("Successfully");
                    },

                    error: function (xhr) {
                        $("#message").text("Something went wrong!");
                        console.log(xhr.responseText);
                    }
                });

            });

        });

    </script>

</body>

</html>