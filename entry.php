<?php
// entry.php
include 'includes/header.php';
require_once 'includes/config.php';

// Check if any slots are available to disable form if full
$avail_q = "SELECT COUNT(*) as avail FROM ParkingSlots WHERE status = 'Available'";
$avail_slots = $conn->query($avail_q)->fetch_assoc()['avail'];
$is_full = ($avail_slots == 0);
?>

<div class="card animate-fade-in delay-100" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-arrow-right-to-bracket"></i> Vehicle Entry</h2>
    </div>

    <?php if($is_full): ?>
        <div class="alert alert-danger">
            <strong>Warning:</strong> Parking facility is currently full. No slots available.
        </div>
    <?php else: ?>
        <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.05); border: none;">
            <strong><?= $avail_slots ?></strong> slots currently available.
        </div>
    <?php endif; ?>

    <form action="actions/add_vehicle.php" method="POST">
        <div class="form-group">
            <label for="number_plate">Number Plate</label>
            <input type="text" id="number_plate" name="number_plate" placeholder="e.g. AB-12-CD-3456" required autocomplete="off" <?= $is_full ? 'disabled' : '' ?>>
        </div>
        
        <div class="form-group">
            <label for="owner_name">Owner Name</label>
            <input type="text" id="owner_name" name="owner_name" placeholder="Enter owner's full name" required autocomplete="off" <?= $is_full ? 'disabled' : '' ?>>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block" <?= $is_full ? 'disabled' : '' ?>>
            <i class="fa-solid fa-check"></i> Register Entry & Assign Slot
        </button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
