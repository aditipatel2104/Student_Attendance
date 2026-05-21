<?php
session_start();
include "db.php";

header('Content-Type: application/json');

// Suppress warnings
error_reporting(E_ERROR | E_PARSE);

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$scanner_id = $_SESSION['user_id'];
$scanner_role = $_SESSION['role'];
$qr_code = isset($_POST['qr_code']) ? mysqli_real_escape_string($conn, $_POST['qr_code']) : '';

if(empty($qr_code)){
    echo json_encode(['success' => false, 'message' => 'Invalid QR code']);
    exit;
}

// Check if this is a personal student QR code (format: STUDENT_ID|TIMESTAMP|HASH)
if(strpos($qr_code, '|') !== false){
    // Personal QR Code System (Anti-Proxy)
    $parts = explode('|', $qr_code);
    
    if(count($parts) != 3){
        echo json_encode(['success' => false, 'message' => 'Invalid QR code format']);
        exit;
    }
    
    $student_id = intval($parts[0]);
    $timestamp = intval($parts[1]);
    $provided_hash = $parts[2];
    
    // Validate hash
    $expected_hash = md5($student_id . $timestamp . 'SECRET_KEY_2026');
    if($provided_hash !== $expected_hash){
        echo json_encode(['success' => false, 'message' => 'QR code validation failed - tampering detected']);
        exit;
    }
    
    // Check timestamp (must be within 5 minutes)
    $current_time = time();
    $time_diff = abs($current_time - $timestamp);
    if($time_diff > 300){ // 5 minutes = 300 seconds
        echo json_encode(['success' => false, 'message' => 'QR code expired - please refresh your QR code']);
        exit;
    }
    
    // Only staff can scan student QR codes
    if($scanner_role !== 'staff'){
        echo json_encode(['success' => false, 'message' => 'Only teachers can scan student QR codes']);
        exit;
    }
    
    // Get student info
    $student_query = mysqli_query($conn, "SELECT * FROM users WHERE id = $student_id AND role = 'student'");
    if(mysqli_num_rows($student_query) == 0){
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit;
    }
    $student = mysqli_fetch_assoc($student_query);
    
    // Get subject from POST (admin must select subject before scanning)
    $subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : 0;
    if($subject_id == 0){
        echo json_encode(['success' => false, 'message' => 'Please select a subject first']);
        exit;
    }
    
    // Get subject info
    $subject_query = mysqli_query($conn, "SELECT * FROM subjects WHERE id = $subject_id");
    if(mysqli_num_rows($subject_query) == 0){
        echo json_encode(['success' => false, 'message' => 'Subject not found']);
        exit;
    }
    $subject = mysqli_fetch_assoc($subject_query);
    
    // Check if already marked today
    $today = date('Y-m-d');
    $check_query = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id = $student_id AND date = '$today' AND subject_id = $subject_id");
    if(mysqli_num_rows($check_query) > 0){
        echo json_encode(['success' => false, 'message' => 'Attendance already marked for ' . htmlspecialchars($student['name']) . ' today']);
        exit;
    }
    
    // Mark attendance
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $attendance_query = "INSERT INTO attendance (user_id, date, status, subject_id) 
                         VALUES ($student_id, '$today', 'Present', $subject_id)";
    
    if(mysqli_query($conn, $attendance_query)){
        $details = "<div style='background: #d4edda; padding: 15px; border-radius: 8px; margin-top: 15px; text-align: left; border: 1px solid #c3e6cb;'>
                        <p style='margin: 5px 0;'><strong>Student:</strong> " . htmlspecialchars($student['name']) . "</p>
                        <p style='margin: 5px 0;'><strong>Email:</strong> " . htmlspecialchars($student['email']) . "</p>
                        <p style='margin: 5px 0;'><strong>Subject:</strong> " . htmlspecialchars($subject['subject_name']) . " (" . htmlspecialchars($subject['subject_code']) . ")</p>
                        <p style='margin: 5px 0;'><strong>Date:</strong> " . date('d M Y') . "</p>
                        <p style='margin: 5px 0;'><strong>Time:</strong> " . date('h:i A') . "</p>
                        <p style='margin: 5px 0;'><strong>Status:</strong> <span style='color: #155724; font-weight: 600;'>✓ PRESENT</span></p>
                    </div>";
        
        echo json_encode([
            'success' => true, 
            'message' => 'Attendance marked successfully for ' . htmlspecialchars($student['name']) . '!',
            'details' => $details,
            'student_name' => htmlspecialchars($student['name'])
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
    
} else {
    // Old system - Session-based QR code (for backward compatibility)
    $session_query = mysqli_query($conn, "SELECT s.*, sub.subject_name, sub.subject_code 
                                           FROM qr_attendance_sessions s 
                                           LEFT JOIN subjects sub ON s.subject_id = sub.id 
                                           WHERE s.qr_code = '$qr_code' AND s.is_active = 1");

    if(mysqli_num_rows($session_query) == 0){
        echo json_encode(['success' => false, 'message' => 'Invalid or inactive QR code']);
        exit;
    }

    $session = mysqli_fetch_assoc($session_query);
    $session_id = $session['id'];
    $subject_id = $session['subject_id'];

    // Check if session is still valid (within time window)
    $current_time = time();
    $start_time = strtotime($session['start_time']);
    $end_time = strtotime($session['end_time']);

    if($current_time < $start_time){
        echo json_encode(['success' => false, 'message' => 'This session has not started yet']);
        exit;
    }

    if($current_time > $end_time){
        echo json_encode(['success' => false, 'message' => 'This session has expired']);
        exit;
    }

    // Check if already scanned
    $check_query = mysqli_query($conn, "SELECT * FROM qr_attendance_logs WHERE session_id = $session_id AND user_id = $scanner_id");
    if(mysqli_num_rows($check_query) > 0){
        echo json_encode(['success' => false, 'message' => 'You have already marked attendance for this session']);
        exit;
    }

    // Get user info
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = mysqli_real_escape_string($conn, $_SERVER['HTTP_USER_AGENT']);

    // Log the attendance
    $log_query = "INSERT INTO qr_attendance_logs (session_id, user_id, ip_address, user_agent) 
                  VALUES ($session_id, $scanner_id, '$ip_address', '$user_agent')";

    if(mysqli_query($conn, $log_query)){
        // Also mark in regular attendance table
        $session_date = $session['session_date'];
        $attendance_query = "INSERT INTO attendance (user_id, date, status, subject_id) 
                             VALUES ($scanner_id, '$session_date', 'Present', $subject_id)
                             ON DUPLICATE KEY UPDATE status = 'Present'";
        mysqli_query($conn, $attendance_query);
        
        $details = "<div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 15px; text-align: left;'>
                        <p style='margin: 5px 0;'><strong>Subject:</strong> {$session['subject_name']} ({$session['subject_code']})</p>
                        <p style='margin: 5px 0;'><strong>Date:</strong> " . date('d M Y', strtotime($session['session_date'])) . "</p>
                        <p style='margin: 5px 0;'><strong>Time:</strong> " . date('h:i A') . "</p>
                        <p style='margin: 5px 0;'><strong>Location:</strong> " . htmlspecialchars($session['location'] ? $session['location'] : 'Not specified') . "</p>
                    </div>";
        
        echo json_encode([
            'success' => true, 
            'message' => 'Your attendance has been marked successfully!',
            'details' => $details
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    }
}
?>
