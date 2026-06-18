<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GeminiAIService;
// Using placeholder models since we are not executing it
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $aiService;

    public function __construct(GeminiAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        // Mocking user for MVP demo
        $user = (object)[
            'id' => 1,
            'name' => 'Alisher',
            'email' => 'alisher@example.com',
            'age' => 18,
            'english_level' => 'B2',
            'it_knowledge_level' => 'Beginner'
        ];

        // Mock data
        $matches = [
            (object)['career_title' => 'Frontend Developer', 'match_percentage' => 92, 'description' => 'Creating modern web interfaces.'],
            (object)['career_title' => 'AI Engineer', 'match_percentage' => 81, 'description' => 'Building smart systems.'],
            (object)['career_title' => 'Product Manager', 'match_percentage' => 75, 'description' => 'Managing tech products.']
        ];
        
        $dailyTasks = [
            (object)['task_title' => 'Learn HTML basics', 'is_completed' => true],
            (object)['task_title' => 'Solve 2 problems on LeetCode', 'is_completed' => false],
            (object)['task_title' => 'Watch English speaking video', 'is_completed' => false]
        ];

        // For MVP, we pass mock data instead of real database to ensure the view works
        return view('dashboard.index', compact('user', 'matches', 'dailyTasks'));
    }

    public function generateFuture()
    {
        // This would use $this->aiService->generateFuturePrediction(...)
        // Let's assume we return to dashboard with success
        return redirect()->route('dashboard')->with('success', 'Future predicted successfully!');
    }
}
