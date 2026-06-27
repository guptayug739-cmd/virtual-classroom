<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">

    <title>Student Registration - Virtual Classroom</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 50%, #0f3460 100%);
            min-height: 100vh;
            padding: 100px 20px 50px;
        }

        .reg-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .reg-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .reg-header {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
            padding: 35px 30px;
            text-align: center;
            color: #fff;
        }

        .reg-header-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
        }

        .reg-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .reg-header p {
            opacity: 0.95;
            font-size: 0.95rem;
            font-weight: 500;
            color: #fff;
        }

        .reg-body {
            padding: 35px 30px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group label .required {
            color: #e74a3b;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 13px 13px 13px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control:focus {
            outline: none;
            border-color: #1cc88a;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(28, 200, 138, 0.1);
        }

        .form-control::placeholder {
            color: #a0aec0;
        }

        select.form-control {
            padding-left: 45px;
            cursor: pointer;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .gender-group {
            display: flex;
            gap: 20px;
            margin-top: 5px;
        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .gender-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #1cc88a;
            cursor: pointer;
        }

        .otp-section {
            background: #f7fafc;
            border-radius: 12px;
            padding: 15px;
            margin-top: 5px;
        }

        .otp-row {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .otp-input {
            flex: 1;
        }

        .otp-btn {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .otp-btn-send {
            background: #3498db;
            color: #fff;
        }

        .otp-btn-send:hover {
            background: #2980b9;
        }

        .otp-btn-verify {
            background: #1cc88a;
            color: #fff;
        }

        .otp-btn-verify:hover {
            background: #17a673;
        }

        .otp-status {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #e74a3b;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(28, 200, 138, 0.3);
        }

        .btn-clear {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            color: #718096;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-clear:hover {
            border-color: #cbd5e0;
            background: #f7fafc;
        }

        .alert-success {
            background: rgba(28, 200, 138, 0.15);
            border: 1px solid rgba(28, 200, 138, 0.4);
            color: #1cc88a;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
        }

        .alert-success h3 {
            margin: 10px 0;
            font-size: 1.2rem;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .login-link a {
            color: #1cc88a;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: #718096;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .back-link a:hover {
            color: #1cc88a;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .reg-header, .reg-body {
                padding: 25px 20px;
            }
            .otp-row {
                flex-direction: column;
            }
            .otp-btn {
                width: 100%;
            }
        }
    </style>

    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>

<body>
    <div class="reg-container">
        <div class="reg-card">
            <div class="reg-header">
                <div class="reg-header-icon">
                    <i class="fa fa-user-plus"></i>
                </div>
                <h2>Student Registration</h2>
                <p>Create your student account</p>
            </div>

            <div class="reg-body">
                <?php
                include("database.php");
                if (isset($_POST['submit'])) {
                    $fname = $_POST['fname'];
                    $lname = $_POST['lname'];
                    $faname = $_POST['faname'];
                    $course = $_POST['course'];
                    $dob = $_POST['dob'];
                    $addrs = $_POST['addrs'];
                    $gender = $_POST['gender'];
                    $phno = $_POST['phno'];
                    $email = $_POST['email'];
                    $pass = $_POST['pass'];

                    $sql = "INSERT INTO `studenttable` (`FName`, `LName`, `FaName`, `DOB`, `Addrs`, `Gender`, `PhNo`, `Eid`, `Pass`, `Course`) VALUES ('$fname','$lname','$faname','$dob','$addrs','$gender','$phno','$email','$pass','$course')";
                    mysqli_query($connect, $sql);

                    echo "<div class='alert-success'>
                        <i class='fa fa-check-circle' style='font-size: 2rem; margin-bottom: 10px;'></i>
                        <h3>Registration Successful!</h3>
                        <p>You can now login with your email and password.</p>
                    </div>";
                }
                ?>

                <form name="register" action="" method="POST" onsubmit="return validateForm()">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-user"></i>
                                <input type="text" class="form-control" name="fname" id="fname" placeholder="Enter first name" maxlength="30" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Last Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-user"></i>
                                <input type="text" class="form-control" name="lname" id="lname" placeholder="Enter last name" maxlength="30" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Father's Name <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-user-tie"></i>
                                <input type="text" class="form-control" name="faname" id="faname" placeholder="Enter father's name" maxlength="30" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Course <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-graduation-cap"></i>
                                <select class="form-control" name="course" id="course" required>
                                    <option value="">-- Select Course --</option>
                                    <option value="BBA">BBA - Bachelor of Business Administration</option>
                                    <option value="BCA">BCA - Bachelor of Computer Applications</option>
                                    <option value="B.Com">B.Com - Bachelor of Commerce</option>
                                    <option value="BSc">BSc - Bachelor of Science</option>
                                    <option value="BA">BA - Bachelor of Arts</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Date of Birth <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-calendar"></i>
                                <input type="date" class="form-control" name="dob" id="dob" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Gender <span class="required">*</span></label>
                            <div class="gender-group">
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="Male" checked>
                                    <span>Male</span>
                                </label>
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="Female">
                                    <span>Female</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label>Address <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-map-marker-alt" style="top: 15px; transform: none;"></i>
                                <textarea class="form-control" name="addrs" id="addrs" placeholder="Enter your address" style="padding-left: 45px;" required></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Mobile Number <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-phone"></i>
                                <input type="tel" class="form-control" name="phno" id="phno" placeholder="10-digit mobile number" pattern="^\d{10}$" maxlength="10" required>
                            </div>
                            <div class="otp-section">
                                <div class="otp-row">
                                    <input type="text" class="form-control otp-input" id="mobile_otp" placeholder="Enter OTP" maxlength="6">
                                    <button type="button" class="otp-btn otp-btn-send" id="sendMobileOTP" onclick="sendOTP('mobile')">Send OTP</button>
                                    <button type="button" class="otp-btn otp-btn-verify" id="verifyMobileOTP" onclick="verifyOTP('mobile')">Verify</button>
                                </div>
                                <p class="otp-status" id="mobile_otp_status"></p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email Address <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-envelope"></i>
                                <input type="email" class="form-control" name="email" id="email" placeholder="Enter email address" maxlength="50" required>
                            </div>
                            <div class="otp-section">
                                <div class="otp-row">
                                    <input type="text" class="form-control otp-input" id="email_otp" placeholder="Enter OTP" maxlength="6">
                                    <button type="button" class="otp-btn otp-btn-send" id="sendEmailOTP" onclick="sendOTP('email')">Send OTP</button>
                                    <button type="button" class="otp-btn otp-btn-verify" id="verifyEmailOTP" onclick="verifyOTP('email')">Verify</button>
                                </div>
                                <p class="otp-status" id="email_otp_status"></p>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-lock"></i>
                                <input type="password" class="form-control" name="pass" id="pass" placeholder="Create a password (max 30 chars)" maxlength="30" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Confirm Password <span class="required">*</span></label>
                            <div class="input-wrapper">
                                <i class="fa fa-lock"></i>
                                <input type="password" class="form-control" name="cpass" id="cpass" placeholder="Confirm your password" maxlength="30" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="submit" class="btn-register">
                        <i class="fa fa-user-plus"></i>
                        Register
                    </button>
                    <button type="reset" class="btn-clear">
                        Clear All
                    </button>

                    <div class="login-link">
                        Already have an account? <a href="studentlogin">Login here</a>
                    </div>

                    <div class="back-link">
                        <a href="index">
                            <i class="fa fa-arrow-left"></i>
                            Back to Home
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <script>
        var mobileVerified = false;
        var emailVerified = false;

        function sendOTP(type) {
            if (type == 'mobile') {
                var phone = document.getElementById('phno').value;
                if (phone.length != 10 || !/^\d{10}$/.test(phone)) {
                    alert('Please enter a valid 10-digit mobile number');
                    return;
                }
                var btn = document.getElementById('sendMobileOTP');
                btn.disabled = true;
                btn.innerHTML = 'Sending...';

                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'send_otp.php', true);
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        document.getElementById('mobile_otp_status').innerHTML = response.message;
                        if (response.success) {
                            document.getElementById('mobile_otp_status').style.color = '#1cc88a';
                        } else {
                            btn.disabled = false;
                            btn.innerHTML = 'Send OTP';
                        }
                    }
                };
                xhr.send('type=mobile&phone=' + phone);
            } else {
                var email = document.getElementById('email').value;
                var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(email)) {
                    alert('Please enter a valid email address');
                    return;
                }
                var btn = document.getElementById('sendEmailOTP');
                btn.disabled = true;
                btn.innerHTML = 'Sending...';

                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'send_otp.php', true);
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        document.getElementById('email_otp_status').innerHTML = response.message;
                        if (response.success) {
                            document.getElementById('email_otp_status').style.color = '#1cc88a';
                        } else {
                            btn.disabled = false;
                            btn.innerHTML = 'Send OTP';
                        }
                    }
                };
                xhr.send('type=email&email=' + email);
            }
        }

        function verifyOTP(type) {
            if (type == 'mobile') {
                var otp = document.getElementById('mobile_otp').value;
                if (otp.length != 6) {
                    alert('Please enter 6-digit OTP');
                    return;
                }
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'verify_otp.php', true);
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            mobileVerified = true;
                            document.getElementById('mobile_otp_status').innerHTML = 'Mobile number verified!';
                            document.getElementById('mobile_otp_status').style.color = '#1cc88a';
                            document.getElementById('phno').readOnly = true;
                            document.getElementById('sendMobileOTP').style.display = 'none';
                            document.getElementById('mobile_otp').readOnly = true;
                        } else {
                            alert('Invalid OTP');
                        }
                    }
                };
                xhr.send('type=mobile&otp=' + otp);
            } else {
                var otp = document.getElementById('email_otp').value;
                if (otp.length != 6) {
                    alert('Please enter 6-digit OTP');
                    return;
                }
                var xhr = new XMLHttpRequest();
                xhr.open('POST', 'verify_otp.php', true);
                xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            emailVerified = true;
                            document.getElementById('email_otp_status').innerHTML = 'Email verified!';
                            document.getElementById('email_otp_status').style.color = '#1cc88a';
                            document.getElementById('email').readOnly = true;
                            document.getElementById('sendEmailOTP').style.display = 'none';
                            document.getElementById('email_otp').readOnly = true;
                        } else {
                            alert('Invalid OTP');
                        }
                    }
                };
                xhr.send('type=email&otp=' + otp);
            }
        }

        function validateForm() {
            var pass = document.getElementById('pass').value;
            var cpass = document.getElementById('cpass').value;
            
            if (pass != cpass) {
                alert("Password and Confirm Password do not match!");
                return false;
            }
            if (!mobileVerified) {
                alert("Please verify your mobile number with OTP");
                return false;
            }
            if (!emailVerified) {
                alert("Please verify your email with OTP");
                return false;
            }
            return true;
        }
    </script>
</body>

</html>
