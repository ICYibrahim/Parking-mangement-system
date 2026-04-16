<?php
// actions/exit_vehicle.php
session_start();
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number_plate = $conn->real_escape_string(strtoupper(trim($_POST['number_plate'])));

    if (empty($number_plate)) {
        $_SESSION['error_msg'] = "Please enter a number plate.";
        header("Location: ../exit.php");
        exit;
    }

    // Find the active parking record for this vehicle
    $q = "SELECT pr.record_id, pr.slot_id, pr.entry_time, s.slot_number 
          FROM ParkingRecords pr
          JOIN Vehicles v ON pr.vehicle_id = v.vehicle_id
          JOIN ParkingSlots s ON pr.slot_id = s.slot_id
          WHERE v.number_plate = '$number_plate' AND pr.exit_time IS NULL";
          
    $res = $conn->query($q);

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $record_id = $row['record_id'];
        $slot_id = $row['slot_id'];
        $slot_number = $row['slot_number'];
        $entry_time = strtotime($row['entry_time']);
        $exit_time = time();
        
        // Calculate duration safely
        $diff = $exit_time - $entry_time;
        $hours = floor($diff / 3600);
        $minutes = floor(($diff % 3600) / 60);
        $duration_str = "";
        if ($hours > 0) $duration_str .= "{$hours}h ";
        $duration_str .= "{$minutes}m";

        // Update Record
        $update_pr = "UPDATE ParkingRecords SET exit_time = NOW() WHERE record_id = $record_id";
        if ($conn->query($update_pr)) {
            // Free the slot
            $conn->query("UPDATE ParkingSlots SET status = 'Available' WHERE slot_id = $slot_id");
            
            $_SESSION['success_msg'] = "Vehicle $number_plate exited. Slot $slot_number is now free. Duration: $duration_str.";
        } else {
            $_SESSION['error_msg'] = "Error updating database.";
        }
    } else {
        $_SESSION['error_msg'] = "No active parking record found for vehicle $number_plate.";
    }

    header("Location: ../index.php");
    exit;
} else {
    header("Location: ../exit.php");
    exit;
}
?>
