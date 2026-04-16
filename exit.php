<?php
// exit.php
include 'includes/header.php';
require_once 'includes/config.php';

// Optional: fetch active vehicles for quick selection/reference
$active_q = "SELECT v.number_plate, s.slot_number 
             FROM ParkingRecords pr
             JOIN Vehicles v ON pr.vehicle_id = v.vehicle_id
             JOIN ParkingSlots s ON pr.slot_id = s.slot_id
             WHERE pr.exit_time IS NULL";
$active_res = $conn->query($active_q);
?>

<div class="card animate-fade-in delay-100" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header">
        <h2 class="card-title"><i class="fa-solid fa-arrow-right-from-bracket"></i> Vehicle Exit</h2>
    </div>

    <form action="actions/exit_vehicle.php" method="POST">
        <div class="form-group">
            <label for="number_plate">Search Number Plate to Checkout</label>
            <input type="search" id="number_plate" name="number_plate" placeholder="Enter Vehicle Number Plate" required autocomplete="off">
        </div>
        
        <button type="submit" class="btn btn-danger btn-block">
            <i class="fa-solid fa-clock-rotate-left"></i> Checkout Vehicle & Free Slot
        </button>
    </form>
    
    <?php if($active_res->num_rows > 0): ?>
        <div style="margin-top: 2rem;">
            <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0.5rem;">Currently Parked (Quick Reference):</p>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <?php while($row = $active_res->fetch_assoc()): ?>
                    <span class="badge badge-danger" style="cursor: pointer;" onclick="document.getElementById('number_plate').value = '<?= htmlspecialchars($row['number_plate']) ?>'">
                        <?= htmlspecialchars($row['number_plate']) ?> (<?= htmlspecialchars($row['slot_number']) ?>)
                    </span>
                <?php endwhile; ?>
            </div>
            <small style="color: var(--text-secondary); display: block; margin-top: 0.5rem;">* Click a plate above to auto-fill the search box.</small>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
