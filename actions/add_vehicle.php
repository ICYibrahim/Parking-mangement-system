<?php
// actions/add_vehicle.php
session_start();
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $number_plate = $conn->real_escape_string(strtoupper(trim($_POST['number_plate'])));
    $owner_name = $conn->real_escape_string(trim($_POST['owner_name']));

    if (empty($number_plate) || empty($owner_name)) {
        $_SESSION['error_msg'] = "Please fill in all fields.";
        header("Location: ../entry.php");
        exit;
    }

    // 1. Check if vehicle is already parked
    $check_q = "SELECT pr.record_id FROM ParkingRecords pr 
                JOIN Vehicles v ON pr.vehicle_id = v.vehicle_id 
                WHERE v.number_plate = '$number_plate' AND pr.exit_time IS NULL";
    $check_res = $conn->query($check_q);
    
    if ($check_res->num_rows > 0) {
        $_SESSION['error_msg'] = "Vehicle with this number plate is already parked.";
        header("Location: ../entry.php");
        exit;
    }

    // 2. Find an available slot
    $slot_q = "SELECT slot_id, slot_number FROM ParkingSlots WHERE status = 'Available' LIMIT 1";
    $slot_res = $conn->query($slot_q);

    if ($slot_res->num_rows == 0) {
        $_SESSION['error_msg'] = "No parking slots available!";
        header("Location: ../entry.php");
        exit;
    }

    $slot_row = $slot_res->fetch_assoc();
    $slot_id = $slot_row['slot_id'];
    $slot_number = $slot_row['slot_number'];

    // 3. Handle Vehicle entry (insert or get existing)
    $vehicle_q = "SELECT vehicle_id FROM Vehicles WHERE number_plate = '$number_plate'";
    $v_res = $conn->query($vehicle_q);
    
    if ($v_res->num_rows > 0) {
        $v_row = $v_res->fetch_assoc();
        $vehicle_id = $v_row['vehicle_id'];
        
        // Optionally update owner name if changed
        $conn->query("UPDATE Vehicles SET owner_name = '$owner_name' WHERE vehicle_id = $vehicle_id");
    } else {
        $conn->query("INSERT INTO Vehicles (number_plate, owner_name) VALUES ('$number_plate', '$owner_name')");
        $vehicle_id = $conn->insert_id;
    }

    // 4. Create Parking Record
    $record_q = "INSERT INTO ParkingRecords (vehicle_id, slot_id, entry_time) VALUES ($vehicle_id, $slot_id, NOW())";
    
    if ($conn->query($record_q)) {
        // 5. Update slot status
        $conn->query("UPDATE ParkingSlots SET status = 'Occupied' WHERE slot_id = $slot_id");
        
        $_SESSION['success_msg'] = "Vehicle $number_plate successfully parked in slot $slot_number.";
    } else {
        $_SESSION['error_msg'] = "Error creating parking record.";
    }

    header("Location: ../index.php");
    exit;
} else {
    header("Location: ../entry.php");
    exit;
}
?>
