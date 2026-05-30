<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary-light">
                <i class="fas fa-file-contract"></i>
            </div>
            <h6 class="text-muted mb-1">Total Policies</h6>
            <h3 class="fw-bold mb-0"><?= $stats['total'] ?></h3>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card border-success">
            <div class="stat-icon bg-success-light">
                <i class="fas fa-check-circle"></i>
            </div>
            <h6 class="text-muted mb-1">Active Policies</h6>
            <h3 class="fw-bold mb-0"><?= $stats['active'] ?></h3>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card border-warning">
            <div class="stat-icon bg-warning-light">
                <i class="fas fa-clock"></i>
            </div>
            <h6 class="text-muted mb-1">Expiring Soon</h6>
            <h3 class="fw-bold mb-0"><?= count($expiringSoon) ?></h3>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card border-danger">
            <div class="stat-icon bg-danger-light">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h6 class="text-muted mb-1">Expired Policies</h6>
            <h3 class="fw-bold mb-0"><?= $stats['expired'] ?></h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Policies</h5>
                <a href="<?= APP_URL ?>/index.php?route=policies" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table premium-table mb-0">
                        <thead>
                            <tr>
                                <th>Policy #</th>
                                <th>Client Name</th>
                                <th>Renewal Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentPolicies as $policy): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($policy['client_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= date('M d, Y', strtotime($policy['renewal_date'])) ?></td>
                                <td>
                                    <?php 
                                        $statusClass = 'badge-active';
                                        if ($policy['status'] === 'Expired') $statusClass = 'badge-expired';
                                        if ($policy['status'] === 'Pending Renewal') $statusClass = 'badge-pending';
                                    ?>
                                    <span class="badge <?= $statusClass ?> rounded-pill"><?= htmlspecialchars($policy['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td>
                                    <a href="<?= APP_URL ?>/index.php?route=policies&action=view&id=<?= htmlspecialchars($policy['id'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-light"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; if (empty($recentPolicies)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No policies found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Renewal Analytics</h5>
            </div>
            <div class="card-body">
                <canvas id="renewalChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <!-- Expiring Soon Alerts -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Renewal Alerts (30 Days)</h5>
            </div>
            <div class="card-body">
                <?php foreach ($expiringSoon as $policy): ?>
                <div class="d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                    <div class="me-3 text-warning">
                        <i class="fas fa-bell fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($policy['client_name'], ENT_QUOTES, 'UTF-8') ?></h6>
                            <span class="small text-muted"><?= date('M d', strtotime($policy['renewal_date'])) ?></span>
                        </div>
                        <p class="small text-muted mb-0">Policy: <?= htmlspecialchars($policy['policy_number'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
                <?php endforeach; if (empty($expiringSoon)): ?>
                    <div class="text-center py-3">
                        <i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i>
                        <p class="text-muted">All policies up to date</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Recent Activity</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($recentLogs as $log): ?>
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex">
                            <div class="me-3">
                                <span class="bg-light p-2 rounded-circle d-inline-block">
                                    <i class="fas fa-info-circle text-primary"></i>
                                </span>
                            </div>
                            <div>
                                <p class="mb-0 small"><span class="fw-bold"><?= htmlspecialchars($log['full_name'], ENT_QUOTES, 'UTF-8') ?></span> <?= htmlspecialchars($log['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                <span class="text-muted" style="font-size: 0.7rem;"><?= date('M d, H:i', strtotime($log['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; if (empty($recentLogs)): ?>
                        <p class="text-center py-4 text-muted">No recent activity.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Chart Logic -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php
        $labels = [];
        $counts = [];
        foreach ($chartData as $row) {
            $labels[] = $row['month'];
            $counts[] = $row['count'];
        }
        // Fallback for empty data
        if (empty($labels)) {
            $labels = ['No Data'];
            $counts = [0];
        }
    ?>
    
    const ctx = document.getElementById('renewalChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Policy Renewals',
                data: <?= json_encode($counts) ?>,
                borderColor: '#1D4ED8',
                backgroundColor: 'rgba(29, 78, 216, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#1D4ED8',
                pointBorderColor: '#fff',
                pointHoverRadius: 6,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: '#0F172A',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { borderDash: [5, 5] }
                },
                x: {
                    grid: { display: false }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            }
        }
    });
});
</script>
