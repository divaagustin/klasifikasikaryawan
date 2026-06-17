<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreeningResult extends Model
{
    protected $table = 'screening_results';
    protected $fillable = ['applicant_id', 'final_result', 'probability_score', 'processed_at'];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class, 'applicant_id');
    }
}
