<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyTemplates extends Model
{
    protected $fillable = [
        'enterprise_id',
        'name',
        'intro_message',
        'description',
        'is_active'
    ];

    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }

 public function questions()
{
    return $this->hasMany(Question::class, 'survey_template_id')
        ->orderBy('question_order');
}

    public function campaigns()
    {
        return $this->hasMany(SurveyCampaign::class);
    }
}