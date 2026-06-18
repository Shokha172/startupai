<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAIService
{
    protected $apiKey;
    protected $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-pro:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function generateResponse($prompt)
    {
        try {
            $response = Http::post("{$this->apiUrl}?key={$this->apiKey}", [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1000,
                ]
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }
            Log::error('Gemini API Error: ' . $response->body());
            return null;
        } catch (\Exception $e) {
            Log::error('Gemini API Exception: ' . $e->getMessage());
            return null;
        }
    }

    public function calculateCareerMatch($user, $assessment)
    {
        $prompt = "Act as an expert AI Career Navigator for students in Uzbekistan.
        User age: {$user->age}. 
        Interests: " . implode(', ', json_decode($assessment->interests)) . ". 
        Strong subjects: " . implode(', ', json_decode($assessment->strong_subjects)) . ". 
        English Level: {$user->english_level}. IT Level: {$user->it_knowledge_level}.
        Goal: {$assessment->future_goal}. 
        Return the top 3 matching careers for this user with a match percentage (0-100).
        Format the output ONLY as a valid JSON array like this: 
        [{\"career_title\": \"Frontend Developer\", \"match_percentage\": 92, \"description\": \"...\"}]";

        return $this->generateResponse($prompt);
    }

    public function generateFuturePrediction($user, $career)
    {
        $prompt = "Act as a Life Simulator AI. The user is a student in Uzbekistan pursuing the career of {$career}. 
        Write a highly motivational, premium, and realistic text simulation of their future in 1 year, 3 years, and 5 years if they study hard. 
        Format as JSON with keys: prediction_1_year, prediction_3_year, prediction_5_year.";

        return $this->generateResponse($prompt);
    }

    public function generateRoadmap($user, $career)
    {
        $prompt = "Act as an expert AI Education Roadmap Generator. The user wants to become a {$career} in Uzbekistan.
        Create a practical, step-by-step roadmap for Year 1, Year 2, Year 3, and Year 5.
        Format as JSON with keys: year_1, year_2, year_3, year_5.";

        return $this->generateResponse($prompt);
    }
}
