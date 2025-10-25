<?php include 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-graph-up"></i> Analytics Dashboard</h1>
        <p class="text-muted mb-0">Comprehensive insights into student enrollment data</p>
    </div>
    <div>
        <a href="index.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Back to Students
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Print Report
        </button>
    </div>
</div>

<!-- Quick Stats Row -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="mb-0"><?= $total_stats['total_students'] ?></h2>
                        <p class="mb-0">Total Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="mb-0"><?= $total_stats['total_courses'] ?></h2>
                        <p class="mb-0">Courses</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-book display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="mb-0">
                            <?= $total_stats['first_registration'] ? date('M Y', strtotime($total_stats['first_registration'])) : 'N/A' ?>
                        </h2>
                        <p class="mb-0">First Registration</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-plus display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h2 class="mb-0">
                            <?= $total_stats['last_registration'] ? date('M Y', strtotime($total_stats['last_registration'])) : 'N/A' ?>
                        </h2>
                        <p class="mb-0">Last Registration</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-check display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Gender Distribution Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Gender Distribution</h5>
            </div>
            <div class="card-body">
                <canvas id="genderChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Course Distribution Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Top Courses</h5>
            </div>
            <div class="card-body">
                <canvas id="courseChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Registration Trends & Recent Students -->
<div class="row mb-4">
    <!-- Registration Trends -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Registration Trends (Last 6 Months)</h5>
            </div>
            <div class="card-body">
                <canvas id="trendsChart" height="200"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Recent Registrations -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Registrations</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php foreach ($recent_students as $student): ?>
                        <div class="list-group-item px-0">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?= htmlspecialchars($student['full_name']) ?></h6>
                                <small><?= date('M j', strtotime($student['registration_date'])) ?></small>
                            </div>
                            <p class="mb-1 small text-muted"><?= htmlspecialchars($student['course']) ?></p>
                            <small class="text-muted"><?= htmlspecialchars($student['email']) ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Statistics -->
<div class="row">
    <!-- Course Statistics -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-list-ol"></i> Course Statistics</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Students</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($course_distribution as $course): ?>
                                <tr>
                                    <td><?= htmlspecialchars($course['course']) ?></td>
                                    <td><?= $course['count'] ?></td>
                                    <td>
                                        <span class="badge bg-info"><?= $course['percentage'] ?>%</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gender Statistics -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-gender-ambiguous"></i> Gender Statistics</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Gender</th>
                                <th>Students</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($gender_distribution as $gender): ?>
                                <tr>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $gender['gender'] == 'Male' ? 'primary' : 
                                            ($gender['gender'] == 'Female' ? 'danger' : 'secondary') 
                                        ?>">
                                            <?= htmlspecialchars($gender['gender']) ?>
                                        </span>
                                    </td>
                                    <td><?= $gender['count'] ?></td>
                                    <td>
                                        <span class="badge bg-success"><?= $gender['percentage'] ?>%</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart data from PHP
const genderData = <?= json_encode($gender_distribution) ?>;
const courseData = <?= json_encode($course_distribution) ?>;
const trendsData = <?= json_encode($registration_trends) ?>;

// Initialize charts when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Gender Distribution Pie Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'pie',
        data: {
            labels: genderData.map(item => item.gender),
            datasets: [{
                data: genderData.map(item => item.count),
                backgroundColor: [
                    '#0d6efd', // Male - Blue
                    '#dc3545', // Female - Red
                    '#6c757d'  // Other - Gray
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Course Distribution Bar Chart
    const courseCtx = document.getElementById('courseChart').getContext('2d');
    new Chart(courseCtx, {
        type: 'bar',
        data: {
            labels: courseData.map(item => item.course.length > 15 ? item.course.substring(0, 15) + '...' : item.course),
            datasets: [{
                label: 'Number of Students',
                data: courseData.map(item => item.count),
                backgroundColor: '#20c997',
                borderColor: '#198754',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Registration Trends Line Chart
    const trendsCtx = document.getElementById('trendsChart').getContext('2d');
    new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: trendsData.map(item => {
                const date = new Date(item.month + '-01');
                return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
            }),
            datasets: [{
                label: 'Registrations',
                data: trendsData.map(item => item.count),
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
});

// Export functionality
function exportChartData() {
    const data = {
        gender_distribution: genderData,
        course_distribution: courseData,
        registration_trends: trendsData,
        total_statistics: <?= json_encode($total_stats) ?>
    };
    
    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(data, null, 2));
    const downloadAnchorNode = document.createElement('a');
    downloadAnchorNode.setAttribute("href", dataStr);
    downloadAnchorNode.setAttribute("download", "analytics_data_" + new Date().toISOString().split('T')[0] + ".json");
    document.body.appendChild(downloadAnchorNode);
    downloadAnchorNode.click();
    downloadAnchorNode.remove();
}
</script>

<div class="mt-4 text-center">
    <button onclick="exportChartData()" class="btn btn-outline-primary">
        <i class="bi bi-download"></i> Export Analytics Data
    </button>
</div>

<?php include 'app/views/templates/footer.php'; ?>