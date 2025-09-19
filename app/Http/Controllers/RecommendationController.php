<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->role !== 'pelamar') {
            return redirect()->route('welcome');
        }

        $user = Auth::user();
        $activeJobs = Job::with('mitra')->where('status', 'active')->get();
        
        $recommendations = [];
        
        foreach ($activeJobs as $job) {
            // Calculate similarity score
            $similarityScore = $job->calculateSimilarityScore($user);
            
            // Only include jobs with similarity score >= 0.3
            if ($similarityScore >= 0.3) {
                $matchingReasons = $job->getMatchingReasons($user);
                
                $recommendations[] = [
                    'job' => $job,
                    'similarity_score' => $similarityScore,
                    'matching_reasons' => $matchingReasons,
                ];
            }
        }
        
        // Sort by similarity score (highest first)
        usort($recommendations, function ($a, $b) {
            return $b['similarity_score'] <=> $a['similarity_score'];
        });
        
        // Limit to top 10 recommendations
        $recommendations = array_slice($recommendations, 0, 10);
        
        return view('pelamar.recommendations.index', compact('recommendations'));
    }

    public function show($id)
    {
        $job = Job::with('mitra')->findOrFail($id);
        $user = Auth::user();
        
        $similarityScore = $job->calculateSimilarityScore($user);
        $matchingReasons = $job->getMatchingReasons($user);
        
        return view('pelamar.recommendations.show', compact('job', 'similarityScore', 'matchingReasons'));
    }
}
