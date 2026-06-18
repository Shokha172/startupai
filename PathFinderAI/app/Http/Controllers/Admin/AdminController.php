<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\User;
// use App\Models\CareerAssessment;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Mock data for Admin Panel
        $stats = [
            'total_users' => 15420,
            'active_roadmaps' => 8340,
            'premium_subscribers' => 1250,
            'ai_requests_today' => 45000
        ];

        $recentUsers = [
            (object)['name' => 'Azizbek', 'email' => 'aziz@example.com', 'role' => 'Premium', 'date' => '2026-06-18'],
            (object)['name' => 'Malika', 'email' => 'malika@example.com', 'role' => 'Free', 'date' => '2026-06-17'],
            (object)['name' => 'Javohir', 'email' => 'javohir@example.com', 'role' => 'Premium', 'date' => '2026-06-17']
        ];

        return view('admin.index', compact('stats', 'recentUsers'));
    }

    public function generateReport()
    {
        // Mocking PDF Generation
        return response()->json(['message' => 'PDF Report Generation Started']);
    }
}
