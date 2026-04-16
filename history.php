<?php
// history.php
include 'includes/header.php';
require_once 'includes/config.php';

// Handle Search
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string(trim($_GET['search']));
    $where_clause = "WHERE v.number_plate LIKE '%$search%'";
} else {
    $where_clause = "";
}

// Fetch history
$history_q = "SELECT pr.entry_time, pr.exit_time, s.slot_number, v.number_plate, v.owner_name 
             FROM ParkingRecords pr
             JOIN Vehicles v ON pr.vehicle_id = v.vehicle_id
             JOIN ParkingSlots s ON pr.slot_id = s.slot_id
             $where_clause
             ORDER BY pr.record_id DESC";
$history_res = $conn->query($history_q);
?>

<div class="card animate-fade-in delay-100">
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem;">
        <h2 class="card-title"><i class="fa-solid fa-clock-rotate-left"></i> Parking History</h2>
        
        <form action="history.php" method="GET" style="display: flex; gap: 0.5rem;">
            <input type="search" name="search" placeholder="Search Number Plate..." value="<?= htmlspecialchars($search) ?>" style="max-width: 250px;">
            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;">Search</button>
            <?php if(!empty($search)): ?>
                <a href="history.php" class="btn btn-danger" style="padding: 0.5rem 1rem;">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Record</th>
                    <th>Number Plate</th>
                    <th>Owner</th>
                    <th>Slot</th>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                    <th>Duration</th>
                </tr>
            </thead>
            <tbody>
                <?php if($history_res->num_rows > 0): ?>
                    <?php 
                    $count = 1;
                    while($row = $history_res->fetch_assoc()): 
                        // Duration Calculation
                        $duration_str = "-";
                        if ($row['exit_time'] != null) {
                            $entry = strtotime($row['entry_time']);
                            $exit = strtotime($row['exit_time']);
                            $diff = $exit - $entry;
                            
                            $hours = floor($diff / 3600);
                            $minutes = floor(($diff % 3600) / 60);
                            
                            $duration_str = "";
                            if ($hours > 0) $duration_str .= "{$hours}h ";
                            $duration_str .= "{$minutes}m";
                        }
                    ?>
                        <tr>
                            <td>#<?= $count++ ?></td>
                            <td><strong><?= htmlspecialchars($row['number_plate']) ?></strong></td>
                            <td><?= htmlspecialchars($row['owner_name']) ?></td>
                            <td><?= htmlspecialchars($row['slot_number']) ?></td>
                            <td><?= date('d M, h:i A', strtotime($row['entry_time'])) ?></td>
                            <td>
                                <?php if($row['exit_time']): ?>
                                    <?= date('d M, h:i A', strtotime($row['exit_time'])) ?>
                                <?php else: ?>
                                    <span class="badge badge-success">Active</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $duration_str ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-secondary);">No parking records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
