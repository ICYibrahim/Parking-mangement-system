<?php
// index.php
require_once 'includes/config.php';
include 'includes/header.php';

// Fetch stats
$total_q = "SELECT COUNT(*) as total FROM ParkingSlots";
$avail_q = "SELECT COUNT(*) as avail FROM ParkingSlots WHERE status = 'Available'";
$occ_q = "SELECT COUNT(*) as occ FROM ParkingSlots WHERE status = 'Occupied'";

$total_slots = $conn->query($total_q)->fetch_assoc()['total'];
$avail_slots = $conn->query($avail_q)->fetch_assoc()['avail'];
$occ_slots = $conn->query($occ_q)->fetch_assoc()['occ'];

// Fetch Slots for Grid
$slots_res = $conn->query("SELECT * FROM ParkingSlots ORDER BY slot_id ASC");

// Fetch active parked vehicles
$active_q = "SELECT pr.entry_time, s.slot_number, v.number_plate, v.owner_name 
             FROM ParkingRecords pr
             JOIN Vehicles v ON pr.vehicle_id = v.vehicle_id
             JOIN ParkingSlots s ON pr.slot_id = s.slot_id
             WHERE pr.exit_time IS NULL
             ORDER BY pr.entry_time DESC";
$active_res = $conn->query($active_q);
?>

<div class="card animate-fade-in delay-100">
    <div class="card-header">
        <h2 class="card-title">Dashboard Overview</h2>
    </div>
    
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Slots</div>
            <div class="stat-value"><?= $total_slots ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Available</div>
            <div class="stat-value" style="background: var(--success-color); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $avail_slots ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Occupied</div>
            <div class="stat-value" style="background: var(--danger-color); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= $occ_slots ?></div>
        </div>
    </div>

    <!-- Parking Slots Grid Layout -->
    <div class="card-header" style="margin-top: 2rem;">
        <h2 class="card-title">Live Slot Status</h2>
    </div>
    <div class="slots-grid">
        <?php while($slot = $slots_res->fetch_assoc()): ?>
            <div class="slot <?= strtolower($slot['status']) ?>">
                <span><?= htmlspecialchars($slot['slot_number']) ?></span>
                <span class="slot-status"><?= htmlspecialchars($slot['status']) ?></span>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="card animate-fade-in delay-200">
    <div class="card-header">
        <h2 class="card-title">Currently Parked Vehicles</h2>
        <a href="entry.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">+ New Entry</a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Slot</th>
                    <th>Number Plate</th>
                    <th>Owner</th>
                    <th>Entry Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($active_res->num_rows > 0): ?>
                    <?php while($row = $active_res->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['slot_number']) ?></strong></td>
                            <td><?= htmlspecialchars($row['number_plate']) ?></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($row['entry_time'])) ?></td>
                            <td><span class="badge badge-danger">Parked</span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-secondary);">No vehicles are currently parked.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
