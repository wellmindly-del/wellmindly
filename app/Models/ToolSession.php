<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class ToolSession extends Model
{
    use HasFactory;
    
    protected $table = 'tool_sessions';
    
    protected $fillable = [
        'user_id',
        'recommended_tool',
        'started_at',
		'source',
		'emotion',
        'completed_at',
        'data'
    ];
    
    protected $casts = [
        'data' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get formatted duration
     */
    public function getFormattedDuration()
    {
        if (!$this->completed_at || !$this->started_at) {
            return null;
        }
        
        $seconds = $this->started_at->diffInSeconds($this->completed_at);
        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;
        $hours = floor($minutes / 60);
        
        if ($hours > 0) {
            return sprintf('%dh %dm %ds', $hours, $minutes % 60, $remainingSeconds);
        } elseif ($minutes > 0) {
            return sprintf('%dm %ds', $minutes, $remainingSeconds);
        } else {
            return sprintf('%ds', $remainingSeconds);
        }
    }
    
    /**
     * Get session completion status
     */
    public function getCompletionStatus()
    {
        if ($this->completed_at) {
            return ['status' => 'completed', 'label' => 'Completed', 'icon' => '✅', 'color' => '#10b981'];
        } elseif ($this->started_at) {
            return ['status' => 'abandoned', 'label' => 'Abandoned', 'icon' => '⚠️', 'color' => '#f59e0b'];
        } else {
            return ['status' => 'not_started', 'label' => 'Not Started', 'icon' => '⏸️', 'color' => '#6b7280'];
        }
    }
    
    /**
     * Get tool metadata
     */
    public function getToolMetadata()
    {
        $tools = [
            'calm_anxiety' => [
                'emoji' => '😮‍💨', 'label' => 'Calm Anxiety', 
                'category' => 'Anxiety Management', 'difficulty' => 'Beginner',
                'duration_estimate' => '5-7 min', 'benefits' => ['Reduces anxiety', 'Improves breathing', 'Lowers heart rate'],
                'scientific_basis' => 'Based on diaphragmatic breathing and CBT techniques'
            ],
            'clear_overwhelm' => [
                'emoji' => '🌀', 'label' => 'Clear Overwhelm',
                'category' => 'Stress Management', 'difficulty' => 'Intermediate',
                'duration_estimate' => '8-10 min', 'benefits' => ['Mental clarity', 'Reduced stress', 'Better focus'],
                'scientific_basis' => 'Cognitive defusion techniques from ACT therapy'
            ],
            'lift_low_energy' => [
                'emoji' => '⚡', 'label' => 'Lift Low Energy',
                'category' => 'Energy & Motivation', 'difficulty' => 'Beginner',
                'duration_estimate' => '4-6 min', 'benefits' => ['Increased energy', 'Better mood', 'Physical activation'],
                'scientific_basis' => 'Behavioral activation for depression'
            ],
            'ground_yourself' => [
                'emoji' => '🌿', 'label' => 'Ground Yourself',
                'category' => 'Mindfulness', 'difficulty' => 'Beginner',
                'duration_estimate' => '3-5 min', 'benefits' => ['Present moment awareness', 'Reduced dissociation', 'Emotional regulation'],
                'scientific_basis' => 'Mindfulness-based grounding techniques'
            ],
            'release_anger' => [
                'emoji' => '🎯', 'label' => 'Release Anger',
                'category' => 'Anger Management', 'difficulty' => 'Intermediate',
                'duration_estimate' => '6-8 min', 'benefits' => ['Anger reduction', 'Emotional release', 'Better communication'],
                'scientific_basis' => 'Cognitive restructuring and emotional regulation'
            ],
            'reset_from_screens' => [
                'emoji' => '📵', 'label' => 'Reset from Screens',
                'category' => 'Digital Wellness', 'difficulty' => 'Beginner',
                'duration_estimate' => '5-10 min', 'benefits' => ['Reduced eye strain', 'Mental reset', 'Better sleep'],
                'scientific_basis' => 'Digital detox and attention restoration theory'
            ],
            'grounding-breath' => [
                'emoji' => '🌬️', 'label' => 'CalmMindly',
                'category' => 'Breathing Exercises', 'difficulty' => 'Beginner',
                'duration_estimate' => '3-5 min', 'benefits' => ['Stress reduction', 'Better focus', 'Calm mind'],
                'scientific_basis' => 'Pranayama and mindful breathing'
            ],
            'clarity-tool' => [
                'emoji' => '🔍', 'label' => 'ClearMindly',
                'category' => 'Cognitive Clarity', 'difficulty' => 'Intermediate',
                'duration_estimate' => '5-7 min', 'benefits' => ['Mental clarity', 'Decision making', 'Focus'],
                'scientific_basis' => 'Cognitive restructuring techniques'
            ],
        ];
        
        $defaultTool = [
            'emoji' => '🛠️', 'label' => ucfirst(str_replace(['-', '_'], ' ', $this->recommended_tool ?? 'Wellbeing Tool')),
            'category' => 'Wellbeing Tool', 'difficulty' => 'Beginner',
            'duration_estimate' => '5-10 min', 'benefits' => ['Improved wellbeing', 'Stress reduction', 'Better mental health'],
            'scientific_basis' => 'Evidence-based psychological techniques'
        ];
        
        return $tools[$this->recommended_tool] ?? $defaultTool;
    }
    
    /**
     * Calculate engagement score
     */
    public function getEngagementScore()
    {
        $score = 0;
        
        // Completion bonus
        if ($this->completed_at) $score += 40;
        
        // Duration bonus (more time = more engagement, but capped)
        if ($this->started_at && $this->completed_at) {
            $durationMinutes = $this->started_at->diffInMinutes($this->completed_at);
            $score += min(30, $durationMinutes * 3);
        }
        
        // Feedback bonus
        $feedback = $this->data['post_feedback'] ?? null;
        if ($feedback === 'better') $score += 20;
        elseif ($feedback === 'about_the_same') $score += 10;
        elseif ($feedback === 'still_struggling') $score += 5;
        
        // Data completeness
        if (!empty($this->data)) $score += 10;
        
        return min(100, $score);
    }
    
    /**
     * Get engagement level
     */
    public function getEngagementLevel()
    {
        $score = $this->getEngagementScore();
        if ($score >= 80) return ['level' => 'High', 'color' => '#10b981', 'icon' => '🔥'];
        if ($score >= 50) return ['level' => 'Medium', 'color' => '#f59e0b', 'icon' => '👍'];
        return ['level' => 'Low', 'color' => '#6b7280', 'icon' => '👋'];
    }
    
    /**
     * Get all user responses from session data
     */
    public function getAllResponses()
    {
        if (empty($this->data)) return [];
        
        $responses = [];
        $excludeKeys = ['post_feedback', 'tool_name', 'session_id', 'timestamp'];
        
        foreach ($this->data as $key => $value) {
            if (in_array($key, $excludeKeys)) continue;
            
            // Format key nicely
            $formattedKey = ucfirst(str_replace(['_', '-'], ' ', $key));
            
            // Format value based on type
            $formattedValue = $value;
            if (is_array($value)) {
                $formattedValue = implode(', ', $value);
            } elseif (is_bool($value)) {
                $formattedValue = $value ? 'Yes' : 'No';
            } elseif (is_numeric($value)) {
                if (strpos($key, 'rating') !== false || strpos($key, 'score') !== false) {
                    $formattedValue = $value . '/10';
                }
            }
            
            $responses[] = [
                'key' => $key,
                'label' => $formattedKey,
                'value' => $formattedValue,
                'type' => $this->guessResponseType($key, $value)
            ];
        }
        
        return $responses;
    }
    
    /**
     * Guess response type for better display
     */
    private function guessResponseType($key, $value)
    {
        if (strpos($key, 'feeling') !== false || strpos($key, 'mood') !== false) return 'emotion';
        if (strpos($key, 'rating') !== false || strpos($key, 'score') !== false) return 'rating';
        if (strpos($key, 'reason') !== false || strpos($key, 'why') !== false) return 'text';
        if (strpos($key, 'step') !== false || strpos($key, 'action') !== false) return 'action';
        if (is_array($value)) return 'multi';
        return 'default';
    }
    
    /**
     * Get time of day analysis
     */
    public function getTimeOfDayAnalysis()
    {
        $startTime = $this->started_at ?? $this->completed_at ?? null;
        if (!$startTime) return null;
        
        $hour = Carbon::parse($startTime)->hour;
        
        if ($hour >= 5 && $hour < 12) return ['period' => 'Morning', 'icon' => '🌅', 'tip' => 'Great time for setting intentions and starting your day mindfully!'];
        if ($hour >= 12 && $hour < 17) return ['period' => 'Afternoon', 'icon' => '☀️', 'tip' => 'Perfect for a mental reset during your work/study break.'];
        if ($hour >= 17 && $hour < 21) return ['period' => 'Evening', 'icon' => '🌆', 'tip' => 'Good way to decompress and transition from day to night.'];
        return ['period' => 'Night', 'icon' => '🌙', 'tip' => 'Consider winding down - this is a peaceful time for reflection.'];
    }
}