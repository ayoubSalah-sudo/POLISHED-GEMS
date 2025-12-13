<?php
if (!function_exists('url')) {
    require_once __DIR__ . '/../helpers.php';
}
ob_start();
?>

<!-- Page Header -->
<section class="page-title" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 100px 0 60px;">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="block text-center">
          <h1 class="text-white font-weight-bold mb-3">
            <i class="lni lni-bar-chart"></i> Analytics Dashboard
          </h1>
          <p class="text-white" style="font-size: 1.1rem; opacity: 0.9;">Real-time statistics and insights</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Dashboard Content -->
<section class="section" style="padding: 60px 0; background: #f8f9fa;">
  <div class="container">
    
    <!-- KPI Cards -->
    <div class="row mb-4">
      <!-- Total Reclamations -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
          <div style="height: 4px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"></div>
          <div class="card-body text-center p-4">
            <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
              <i class="lni lni-files" style="font-size: 28px; color: white;"></i>
            </div>
            <h2 class="mb-2" style="color: #2c3e50; font-weight: 700;"><?= $stats['total'] ?></h2>
            <p class="mb-0 text-muted">Total Reclamations</p>
          </div>
        </div>
      </div>

      <!-- Pending -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
          <div style="height: 4px; background: #dc3545;"></div>
          <div class="card-body text-center p-4">
            <div style="width: 60px; height: 60px; background: #dc3545; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
              <i class="lni lni-alarm-clock" style="font-size: 28px; color: white;"></i>
            </div>
            <h2 class="mb-2" style="color: #2c3e50; font-weight: 700;"><?= $stats['open'] ?></h2>
            <p class="mb-0 text-muted">Pending</p>
          </div>
        </div>
      </div>

      <!-- In Progress -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
          <div style="height: 4px; background: #ffc107;"></div>
          <div class="card-body text-center p-4">
            <div style="width: 60px; height: 60px; background: #ffc107; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
              <i class="lni lni-reload" style="font-size: 28px; color: white;"></i>
            </div>
            <h2 class="mb-2" style="color: #2c3e50; font-weight: 700;"><?= $stats['in_progress'] ?></h2>
            <p class="mb-0 text-muted">In Progress</p>
          </div>
        </div>
      </div>

      <!-- Resolved -->
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden;">
          <div style="height: 4px; background: #28a745;"></div>
          <div class="card-body text-center p-4">
            <div style="width: 60px; height: 60px; background: #28a745; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
              <i class="lni lni-checkmark-circle" style="font-size: 28px; color: white;"></i>
            </div>
            <h2 class="mb-2" style="color: #2c3e50; font-weight: 700;"><?= $stats['resolved'] ?></h2>
            <p class="mb-0 text-muted">Resolved</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
      <!-- Status Distribution -->
      <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
          <div class="card-body p-4">
            <h5 class="mb-4" style="color: #2c3e50; font-weight: 600;">
              <i class="lni lni-pie-chart"></i> Status Distribution
            </h5>
            <canvas id="statusChart" height="300"></canvas>
          </div>
        </div>
      </div>

      <!-- Priority Distribution -->
      <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
          <div class="card-body p-4">
            <h5 class="mb-4" style="color: #2c3e50; font-weight: 600;">
              <i class="lni lni-bar-chart"></i> Priority Levels
            </h5>
            <canvas id="priorityChart" height="300"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Monthly Trend -->
    <div class="row">
      <div class="col-lg-12 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
          <div class="card-body p-4">
            <h5 class="mb-4" style="color: #2c3e50; font-weight: 600;">
              <i class="lni lni-graph"></i> Monthly Trend (Last 6 Months)
            </h5>
            <canvas id="monthlyChart" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Sections Ranking -->
    <div class="row">
      <div class="col-lg-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
          <div class="card-body p-4">
            <h5 class="mb-4" style="color: #2c3e50; font-weight: 600;">
              <i class="lni lni-graduation"></i> Top Sections by Reclamations
            </h5>
            <canvas id="sectionsChart" height="100"></canvas>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
// Prepare data
const stats = <?= json_encode($stats) ?>;
const sectionStats = <?= json_encode($sectionStats) ?>;
const monthlyStats = <?= json_encode($monthlyStats) ?>;

// Chart colors
const colors = {
  primary: '#667eea',
  danger: '#dc3545',
  warning: '#ffc107',
  success: '#28a745',
  info: '#17a2b8',
  purple: '#e83e8c',
  orange: '#fd7e14'
};

// Status Chart
new Chart(document.getElementById('statusChart'), {
  type: 'doughnut',
  data: {
    labels: ['Pending', 'In Progress', 'Resolved'],
    datasets: [{
      data: [stats.open, stats.in_progress, stats.resolved],
      backgroundColor: [colors.danger, colors.warning, colors.success],
      borderWidth: 0
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'bottom',
        labels: {
          padding: 20,
          font: { size: 14 }
        }
      }
    }
  }
});

// Priority Chart
new Chart(document.getElementById('priorityChart'), {
  type: 'bar',
  data: {
    labels: ['Urgent', 'High', 'Medium', 'Low'],
    datasets: [{
      label: 'Reclamations',
      data: [stats.urgent, stats.high, stats.medium, stats.low],
      backgroundColor: [colors.purple, colors.orange, colors.info, colors.success],
      borderRadius: 8
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: { stepSize: 1 }
      }
    }
  }
});

// Monthly Trend Chart
const monthLabels = Object.keys(monthlyStats).map(month => {
  const date = new Date(month + '-01');
  return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
});

new Chart(document.getElementById('monthlyChart'), {
  type: 'line',
  data: {
    labels: monthLabels,
    datasets: [{
      label: 'Reclamations',
      data: Object.values(monthlyStats),
      borderColor: colors.primary,
      backgroundColor: 'rgba(102, 126, 234, 0.1)',
      fill: true,
      tension: 0.4,
      borderWidth: 3,
      pointBackgroundColor: colors.primary,
      pointRadius: 5,
      pointHoverRadius: 7
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: { stepSize: 1 }
      }
    }
  }
});

// Sections Chart
new Chart(document.getElementById('sectionsChart'), {
  type: 'bar',
  data: {
    labels: Object.keys(sectionStats),
    datasets: [{
      label: 'Reclamations',
      data: Object.values(sectionStats),
      backgroundColor: colors.primary,
      borderRadius: 8
    }]
  },
  options: {
    indexAxis: 'y',
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false }
    },
    scales: {
      x: {
        beginAtZero: true,
        ticks: { stepSize: 1 }
      }
    }
  }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/frontt.php';
?>
