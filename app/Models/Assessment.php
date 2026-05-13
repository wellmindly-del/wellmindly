<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
		'is_completed',
        'assessment_data',
        'columbia_responses',
        'total_score',
        'depression_score',
        'anxiety_score',
        'mania_score',
        'psychosis_score',
        'sleep_score',
        'memory_score',
        'substance_score',
        'risk_level',
        'feeling_response',
        'grounding_response',
        'next_step',
        'report_emailed',
        'report_emailed_at',
        'shared_with_university',
        'shared_at',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'assessment_data' => 'array',
        'columbia_responses' => 'array',
        'report_emailed' => 'boolean',
        'report_emailed_at' => 'datetime',
        'shared_with_university' => 'boolean',
        'shared_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    /**
     * Get the user that owns the assessment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get risk level color
     */
    public function getRiskColorAttribute()
    {
        return match($this->risk_level) {
            'low' => '#10b981',
            'moderate' => '#f59e0b',
            'high' => '#ef4444',
            default => '#6b7280',
        };
    }
    
    /**
     * Get severity percentage
     */
    public function getSeverityPercentageAttribute()
    {
        return round(($this->total_score / 92) * 100, 1);
    }
    
    /**
     * Check if high risk
     */
    public function isHighRisk()
    {
        return $this->risk_level === 'high';
    }
    
    /**
     * Scope for high risk assessments
     */
    public function scopeHighRisk($query)
    {
        return $query->where('risk_level', 'high');
    }
    
    /**
     * Scope for recent assessments
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
	
	
	/**
 * Get DSM questions with labels and scores
 */
public function getDsmQuestionsWithScores()
{
    $data = json_decode($this->assessment_data, true);
    
    $questions = [
        // Depression (q1-q2)
        'depression' => [
            'label' => 'Depression Symptoms',
            'color' => '#E85D2C',
            'questions' => [
                'q1' => 'Little interest or pleasure in doing things',
                'q2' => 'Feeling down, depressed, or hopeless',
            ]
        ],
        // Mania (q3-q5)
        'mania' => [
            'label' => 'Mania/Hypomania Symptoms',
            'color' => '#f59e0b',
            'questions' => [
                'q3' => 'Feeling more irritated, grouchy, or angry than usual',
                'q4' => 'Sleeping less but still feeling energetic',
                'q5' => 'Talking more or faster than usual',
            ]
        ],
        // Anxiety (q6-q11)
        'anxiety' => [
            'label' => 'Anxiety & Panic Symptoms',
            'color' => '#10b981',
            'questions' => [
                'q6' => 'Feeling nervous, anxious, or on edge',
                'q7' => 'Feeling panic or being frightened',
                'q8' => 'Avoiding situations that make you anxious',
                'q9' => 'Feeling your heart race or pound',
                'q10' => 'Feeling dizzy, lightheaded, or faint',
                'q11' => 'Thoughts of hurting yourself',
            ]
        ],
        // Psychosis (q12-q13)
        'psychosis' => [
            'label' => 'Psychosis Symptoms',
            'color' => '#8b5cf6',
            'questions' => [
                'q12' => 'Hearing things others cannot hear',
                'q13' => 'Seeing things others cannot see',
            ]
        ],
        // Sleep (q14)
        'sleep' => [
            'label' => 'Sleep Disturbances',
            'color' => '#06b6d4',
            'questions' => [
                'q14' => 'Problems with sleep quality or quantity',
            ]
        ],
        // Memory (q15)
        'memory' => [
            'label' => 'Cognitive/Memory Issues',
            'color' => '#ec4899',
            'questions' => [
                'q15' => 'Problems with memory or concentration',
            ]
        ],
        // Additional (q16-q20)
        'additional' => [
            'label' => 'Additional Mental Health Symptoms',
            'color' => '#6b7280',
            'questions' => [
                'q16' => 'Feeling easily distracted',
                'q17' => 'Moving or speaking slowly',
                'q18' => 'Feeling fidgety or restless',
                'q19' => 'Feeling guilty or worthless',
                'q20' => 'Not feeling close to other people',
            ]
        ],
        // Substance (q21-q23)
        'substance' => [
            'label' => 'Substance Use',
            'color' => '#ef4444',
            'questions' => [
                'q21' => 'Using alcohol or drugs more than intended',
                'q22' => 'Wanting to cut down on substance use',
                'q23' => 'Having health problems due to substance use',
            ]
        ],
    ];
    
    $severityLabels = [
        0 => ['label' => 'Not at all', 'class' => 'severity-none', 'color' => '#10b981'],
        1 => ['label' => 'Rarely', 'class' => 'severity-mild', 'color' => '#f59e0b'],
        2 => ['label' => 'Several days', 'class' => 'severity-mild', 'color' => '#f59e0b'],
        3 => ['label' => 'More than half the days', 'class' => 'severity-moderate', 'color' => '#f97316'],
        4 => ['label' => 'Nearly every day', 'class' => 'severity-severe', 'color' => '#ef4444'],
    ];
    
    $results = [];
    foreach ($questions as $category => $info) {
        $categoryScore = 0;
        $categoryMax = 0;
        $questionsList = [];
        
        foreach ($info['questions'] as $qKey => $qLabel) {
            $score = (int)($data[$qKey] ?? 0);
            $categoryScore += $score;
            $categoryMax += 4;
            
            $questionsList[] = [
                'key' => $qKey,
                'label' => $qLabel,
                'score' => $score,
                'severity' => $severityLabels[$score] ?? $severityLabels[0],
            ];
        }
        
        $results[$category] = [
            'label' => $info['label'],
            'color' => $info['color'],
            'score' => $categoryScore,
            'max' => $categoryMax,
            'percentage' => $categoryMax > 0 ? round(($categoryScore / $categoryMax) * 100) : 0,
            'questions' => $questionsList,
        ];
    }
    
    return $results;
}

/**
 * Get Columbia scale detailed results
 */
public function getColumbiaDetailed()
{
    $columbiaData = json_decode($this->columbia_responses, true);
    
    $questions = [
        'c1' => [
            'label' => 'Wished you were dead or could go to sleep and not wake up?',
            'critical' => false,
        ],
        'c2' => [
            'label' => 'Had thoughts of killing yourself?',
            'critical' => true,
        ],
        'c3' => [
            'label' => 'Thought about how you might do this (e.g., taking pills, hurting yourself)?',
            'critical' => true,
        ],
        'c4' => [
            'label' => 'Had intention of acting on these thoughts?',
            'critical' => true,
        ],
        'c5' => [
            'label' => 'Worked out details of how to kill yourself?',
            'critical' => true,
        ],
        'c6' => [
            'label' => 'Done anything to end your life?',
            'critical' => true,
        ],
        'c6f' => [
            'label' => 'If yes to c6, please describe:',
            'critical' => false,
        ],
    ];
    
    $results = [];
    foreach ($questions as $key => $info) {
        $answer = $columbiaData[$key] ?? 'no';
        $results[] = [
            'key' => $key,
            'label' => $info['label'],
            'answer' => ucfirst($answer),
            'is_yes' => strtolower($answer) === 'yes',
            'critical' => $info['critical'],
        ];
    }
    
    return $results;
}

/**
 * Get category scores array for chart
 */
public function getCategoryScoresForChart()
{
    return [
        'depression' => $this->depression_score ?? 0,
        'anxiety' => $this->anxiety_score ?? 0,
        'mania' => $this->mania_score ?? 0,
        'psychosis' => $this->psychosis_score ?? 0,
        'sleep' => $this->sleep_score ?? 0,
        'memory' => $this->memory_score ?? 0,
        'substance' => $this->substance_score ?? 0,
    ];
}

/**
 * Get interpretation based on score
 */
public function getScoreInterpretation($score, $max)
{
    $percentage = ($score / $max) * 100;
    
    if ($percentage >= 75) {
        return ['text' => 'Severe', 'class' => 'severity-severe', 'icon' => '🔴'];
    } elseif ($percentage >= 50) {
        return ['text' => 'Moderate', 'class' => 'severity-moderate', 'icon' => '🟠'];
    } elseif ($percentage >= 25) {
        return ['text' => 'Mild', 'class' => 'severity-mild', 'icon' => '🟡'];
    } else {
        return ['text' => 'Minimal', 'class' => 'severity-none', 'icon' => '🟢'];
    }
}
}