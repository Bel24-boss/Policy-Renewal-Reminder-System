<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Policy;
use App\Models\ActivityLog;

class DashboardController extends Controller {
    private $policyModel;
    private $logger;

    public function __construct() {
        $this->policyModel = new Policy();
        $this->logger = new ActivityLog();
    }

    public function index() {
        $stats = $this->policyModel->getStats();
        $recentPolicies = $this->policyModel->getRecent(5);
        $expiringSoon = $this->policyModel->getExpiringSoon(30);
        $recentLogs = $this->logger->getRecent(5);
        $chartData = $this->policyModel->getMonthlyRenewals();

        $this->render('dashboard/index', [
            'title' => 'Dashboard Overview',
            'route' => 'dashboard',
            'stats' => $stats,
            'recentPolicies' => $recentPolicies,
            'expiringSoon' => $expiringSoon,
            'recentLogs' => $recentLogs,
            'chartData' => $chartData
        ]);
    }
}
