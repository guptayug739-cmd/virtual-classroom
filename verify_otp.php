<?php
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $otp = $_POST['otp'];
    
    $otpExpiry = 600;
    
    if ($type === 'mobile') {
        if (!isset($_SESSION['mobile_otp'])) {
            echo json_encode(['success' => false, 'message' => 'OTP not requested']);
            exit;
        }
        
        $elapsed = time() - $_SESSION['mobile_otp_time'];
        if ($elapsed > $otpExpiry) {
            unset($_SESSION['mobile_otp']);
            unset($_SESSION['mobile_phone']);
            unset($_SESSION['mobile_otp_time']);
            echo json_encode(['success' => false, 'message' => 'OTP expired']);
            exit;
        }
        
        if ($otp === $_SESSION['mobile_otp']) {
            $_SESSION['mobile_verified'] = true;
            unset($_SESSION['mobile_otp']);
            unset($_SESSION['mobile_otp_time']);
            echo json_encode(['success' => true, 'message' => 'Mobile number verified']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid OTP']);
        }
        
    } elseif ($type === 'email') {
        if (!isset($_SESSION['email_otp'])) {
            echo json_encode(['success' => false, 'message' => 'OTP not requested']);
            exit;
        }
        
        $elapsed = time() - $_SESSION['email_otp_time'];
        if ($elapsed > $otpExpiry) {
            unset($_SESSION['email_otp']);
            unset($_SESSION['email_address']);
            unset($_SESSION['email_otp_time']);
            echo json_encode(['success' => false, 'message' => 'OTP expired']);
            exit;
        }
        
        if ($otp === $_SESSION['email_otp']) {
            $_SESSION['email_verified'] = true;
            unset($_SESSION['email_otp']);
            unset($_SESSION['email_otp_time']);
            echo json_encode(['success' => true, 'message' => 'Email verified']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid OTP']);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
