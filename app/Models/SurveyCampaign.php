<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyCampaign extends Model
{
    protected $fillable = [
        'survey_template_id',
        'enterprise_id',
        'data_trigger_id',
        'name',
        'status',
        'channel_sequence',
'competitors',
        'total_recipients',
        'completed_count',
        'email_subject',
        'email_title',
        'email_description',
        'email_image',
         'schedule_type',
    'start_date',
    'end_date',
    'last_run_at',
    'next_run_at'
    ];

   protected $casts = [
    'channel_sequence' => 'array',
    'competitors' => 'array',
];
    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }

    public function template()
    {
        return $this->belongsTo(SurveyTemplates::class, 'survey_template_id');
    }
    public function scopeForUser($query)
{
    $user = auth()->user();

    if ($user->group_id != 1) {
        $query->where('enterprise_id', $user->enterprise_id);
    }

    return $query;
}



    public function recipients()
    {
        return $this->hasMany(Recipient::class, 'campaign_id');
    }

     // 🔗 Relationship to questions (IMPORTANT FIX)
    public function questions()
    {
        return $this->hasMany(
            Question::class,
            'survey_template_id',
            'survey_template_id'
        )->orderBy('question_order');
    }

    // 🔗 Responses
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class, 'campaign_id');
    }
 public function dataTrigger()
    {
        return $this->belongsTo(DataTrigger::class, 'data_trigger_id');
    }
public function dataTriggers()
{
    return $this->belongsToMany(
        DataTrigger::class,
        'campaign_data_trigger',
        'campaign_id',       // pivot column pointing to survey_campaigns.id
        'data_trigger_id'    // pivot column pointing to data_triggers.id
    );
}
    
}
