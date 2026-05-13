<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MentalHealthAssessment extends Model
{
    use HasFactory;

    protected $table = 'mental_health_assessments';

    protected $fillable = [
        'user_id',

        // DSM Questions
        'q1','q2','q3','q4','q5','q6','q7','q8','q9','q10',
        'q11','q12','q13','q14','q15','q16','q17','q18','q19','q20',
        'q21','q22','q23',

        // Columbia Scale
        'c1','c2','c3','c4','c5','c6','c6f',

        // Post assessment
        'feeling',
        'grounding',
        'next_step',

        'risk_level'
    ];

    protected $casts = [
        'user_id' => 'integer',

        'q1' => 'integer','q2' => 'integer','q3' => 'integer',
        'q4' => 'integer','q5' => 'integer','q6' => 'integer',
        'q7' => 'integer','q8' => 'integer','q9' => 'integer',
        'q10' => 'integer','q11' => 'integer','q12' => 'integer',
        'q13' => 'integer','q14' => 'integer','q15' => 'integer',
        'q16' => 'integer','q17' => 'integer','q18' => 'integer',
        'q19' => 'integer','q20' => 'integer','q21' => 'integer',
        'q22' => 'integer','q23' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class); 
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getDsmTotalScoreAttribute()
    {
        $total = 0;

        for ($i = 1; $i <= 23; $i++) {
            $field = 'q' . $i;
            $total += $this->$field ?? 0;
        }

        return $total;
    }

    /*
    |--------------------------------------------------------------------------
    | Risk Logic
    |--------------------------------------------------------------------------
    */

    public function calculateRiskLevel()
    {
        $score = $this->dsm_total_score;

        // High risk if suicidal intent
        if ($this->c5 === 'yes' || $this->c6 === 'yes') {
            return 'high';
        }

        if ($score >= 50) {
            return 'moderate';
        }

        return 'low';
    }
}
