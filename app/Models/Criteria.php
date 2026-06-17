<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criteria extends Model
{
    protected $table = 'criterias';
    protected $fillable = ['code', 'criteria_name', 'weight'];

    public function scores()
    {
        return $this->hasMany(ApplicantScore::class, 'criteria_id');
    }
}
