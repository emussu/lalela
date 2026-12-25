<?php

namespace App\Models;

use App\Models\Enterprises;
use App\Models\EnterpriseCommunicationSetting;
use App\Models\user_group;
use App\Notifications\CustomVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
 use App\Notifications\CustomResetPassword;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'fname',
        'lname',
        'mobile',
        'email',
        'location',
        'group_id',
        'enterprise_id',
        'password',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * =========================
     * RELATION: USER GROUP
     * =========================
     */
    public function user_group()
    {
        return $this->belongsTo(user_group::class, 'group_id');
    }

    /**
     * =========================
     * RELATION: ENTERPRISE
     * =========================
     */
    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class, 'enterprise_id');
    }

    /**
     * =========================
     * RELATION: COMMUNICATION SETTINGS
     * =========================
     */
    public function communicationSettings()
    {
        return $this->hasOne(
            EnterpriseCommunicationSetting::class,
            'enterprise_id',
            'enterprise_id'
        );
    }

    /**
     * =========================
     * CUSTOM EMAIL VERIFICATION
     * =========================
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }
   

public function sendPasswordResetNotification($token)
{
    $this->notify(new CustomResetPassword($token));
}
}