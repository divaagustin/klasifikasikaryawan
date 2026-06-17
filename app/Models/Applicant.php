<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    protected $fillable = ['registration_number', 'name', 'email', 'phone'];

    public function scores()
    {
        return $this->hasMany(ApplicantScore::class, 'applicant_id');
    }

    public function screeningResult()
    {
        return $this->hasOne(ScreeningResult::class, 'applicant_id');
    }
}
