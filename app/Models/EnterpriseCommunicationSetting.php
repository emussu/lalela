<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnterpriseCommunicationSetting extends Model
{
    protected $table = 'enterprise_communication_settings';

    protected $fillable = [
        'enterprise_id',

        // SMS
        'sms_sender',

        // WhatsApp
        'whatsapp_token',
        'whatsapp_phone_number_id',
        'whatsapp_api_version',

        // Email (SMTP)
        'smtp_host',
        'smtp_port',
        'smtp_user',
        'smtp_pass',
        'smtp_from',
        'mail_from_name',
    ];

    /**
     * 🔐 Encrypt sensitive fields
     */
    protected $casts = [
        'whatsapp_token' => 'encrypted',
        'smtp_pass' => 'encrypted',
    ];

    /**
     * =====================================================
     * RELATIONSHIP
     * =====================================================
     */

    /**
     * Each config belongs to one enterprise
     */
    public function enterprise()
    {
        return $this->belongsTo(Enterprises::class);
    }
}