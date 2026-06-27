<?php
session_start();

$server = "localhost";
$user = "root";
$passdb = "";
$db = "onlclassroom";
$connect = mysqli_connect($server, $user, $passdb, $db) or die("Connection Error");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    
    if ($type === 'mobile') {
        $phone = $_POST['phone'];
        
        if (strlen($phone) != 10 || !ctype_digit($phone)) {
            echo json_encode(['success' => false, 'message' => 'Invalid phone number']);
            exit;
        }
        
        $otp = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $_SESSION['mobile_otp'] = $otp;
        $_SESSION['mobile_phone'] = $phone;
        $_SESSION['mobile_otp_time'] = time();
        
        echo json_encode(['success' => true, 'message' => 'OTP sent to your mobile. Note: For demo, OTP is: ' . $otp]);
        
    } elseif ($type === 'email') {
        $email = $_POST['email'];
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address']);
            exit;
        }
        
        $otp = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $_SESSION['email_otp'] = $otp;
        $_SESSION['email_address'] = $email;
        $_SESSION['email_otp_time'] = time();
        
        $subject = "Your OTP for Virtual Classroom Registration";
        $message = "Your One Time Password (OTP) for registration is: " . $otp . "\n\nThis OTP will expire in 10 minutes.\n\nDo not share this OTP with anyone.";
        $headers = "From: noreply@virtualclassroom.com";
        
        $mailSent = @mail($email, $subject, $message, $headers);
        
        if ($mailSent) {
            echo json_encode(['success' => true, 'message' => 'OTP sent to your email address']);
        } else {
            echo json_encode(['success' => true, 'message' => 'OTP generated. For demo, OTP is: ' . $otp . ' (Email sending failed, using demo mode)']);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
