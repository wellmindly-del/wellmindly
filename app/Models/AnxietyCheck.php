<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;



class AnxietyCheck extends Model

{

    use HasFactory;

 protected $table = 'anxiety_checks';

    protected $fillable = [

        'user_id',

        'answers',

        'total_score',

        'severity',

    ];



    protected $casts = [

        'answers'     => 'array',

        'total_score' => 'integer',

    ];



    public function user()

    {

        return $this->belongsTo(User::class);

    }



    /**

     * Severity color for UI

     */

    public function getSeverityColorAttribute(): string

    {

        return match($this->severity) {

            'high'     => '#ef4444',

            'moderate' => '#f59e0b',

            default    => '#10b981',

        };

    }



    /**

     * Severity emoji

     */

    public function getSeverityEmojiAttribute(): string

    {

        return match($this->severity) {

            'high'     => '🔴',

            'moderate' => '🟡',

            default    => '🟢',

        };

    }

}