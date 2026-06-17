<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicantScore extends Model
{
    protected $table = 'applicant_scores';
    protected $fillable = ['applicant_id', 'criteria_id', 'score_value'];

    public function applicant()
    {
        return $this->belongsTo(Applicant::class, 'applicant_id');
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class, 'criteria_id');
    }
}
