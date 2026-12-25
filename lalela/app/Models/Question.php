<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'survey_template_id',
        'question_order',
        'question_text',
        'question_type',
        'predefined_options',
        'is_required'
    ];

    protected $casts = [
        'predefined_options' => 'array'
    ];

    public function template()
    {
        return $this->belongsTo(SurveyTemplates::class, 'survey_template_id');
    }

       // 🔗 Responses for this question
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class, 'question_id');
    }

    // 🔥 SAFE ACCESSOR (optional but powerful)
    public function getOptionsAttribute()
    {
        return $this->predefined_options ?? [];
    }
}
