<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    protected $table = 'contact_us';

    protected $fillable = [
        'full_name',
        'email',
        'mobile_number',
        'subject',
        'message',
        'ip_address',
        'browser_info',
        'is_read',
        'status',
        'admin_reply',
    ];
}
