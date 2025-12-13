<?php
// Ensure helpers are loaded
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<div class="container-fluid">
    <div class="row mt-3">
        <div class="col-12">
            <h2 class="mb-4 text-primary"><i class="zmdi zmdi-view-dashboard mr-2"></i> Dashboard</h2>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <!-- Total Reclamations -->
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-white">Total Reclamations</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 text-white"><?= $stats['total']; ?></h2>
                        <i class="zmdi zmdi-collection-text zmdi-hc-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Breakdown -->
        <?php
        $statusCounts = [];
        foreach ($stats['by_status'] as $status) {
            $statusCounts[$status['status']] = $status['count'];
        }
        ?>

        <!-- Open -->
        <div class="col-md-3">
            <div class="card bg-danger text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-white">Open</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 text-white"><?= $statusCounts['open'] ?? 0; ?></h2>
                        <i class="zmdi zmdi-alert-circle-o zmdi-hc-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Progress -->
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-white">In Progress</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 text-white"><?= $statusCounts['in_progress'] ?? 0; ?></h2>
                        <i class="zmdi zmdi-spinner zmdi-hc-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resolved -->
        <div class="col-md-3">
            <div class="card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-white">Resolved</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="mb-0 text-white"><?= $statusCounts['resolved'] ?? 0; ?></h2>
                        <i class="zmdi zmdi-check-circle zmdi-hc-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-5">
        <!-- Reclamations by Section -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Reclamations by Section</h5>
                </div>
                <div class="card-body">
                    <canvas id="sectionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="<?= asset('admin/plugins/Chart.js/Chart.min.js'); ?>"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data for Section Chart
    const sectionData = <?= json_encode($stats['by_section']); ?>;
    const sectionLabels = sectionData.map(item => item.name);
    const sectionCounts = sectionData.map(item => item.count);

    new Chart(document.getElementById('sectionChart'), {
        type: 'bar',
        data: {
            labels: sectionLabels,
            datasets: [{
                label: 'Reclamations',
                data: sectionCounts,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true,
                        stepSize: 1
                    }
                }]
            }
        }
    });

    // Data for Status Chart
    const statusData = <?= json_encode($stats['by_status']); ?>;
    const statusLabels = statusData.map(item => item.status.charAt(0).toUpperCase() + item.status.slice(1).replace('_', ' '));
    const statusCounts = statusData.map(item => item.count);
    const statusColors = {
        'open': '#dc3545', // Danger
        'in_progress': '#ffc107', // Warning
        'resolved': '#28a745' // Success
    };
    const bgColors = statusData.map(item => statusColors[item.status] || '#ccc');

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: bgColors
            }]
        }
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/backk.php';
?>
