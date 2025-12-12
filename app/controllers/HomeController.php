<?php

class HomeController extends Controller {
    public function index() {
        // Sample data for the dashboard
        $data = [
            'title' => 'Dashboard | Business Health CRM',
            'active_menu' => 'dashboard',
            'stats' => [
                'leads' => 150,
                'conversion_rate' => 53,
                'active_deals' => 44,
                'revenue' => '12,500'
            ],
            'recent_activities' => [
                ['id' => 1, 'title' => 'Follow up with client', 'completed' => false, 'time' => '2 mins', 'badge' => 'danger'],
                ['id' => 2, 'title' => 'Send proposal', 'completed' => true, 'time' => '4 hours', 'badge' => 'info'],
                ['id' => 3, 'title' => 'Schedule meeting', 'completed' => false, 'time' => '1 day', 'badge' => 'warning']
            ]
        ];
        
        $this->view('dashboard/index', $data);
    }
}
