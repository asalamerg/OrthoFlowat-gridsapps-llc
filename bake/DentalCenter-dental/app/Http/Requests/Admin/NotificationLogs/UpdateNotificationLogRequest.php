<?php

namespace App\Http\Requests\Admin\NotificationLogs;

use App\Models\NotificationLog;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationLogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return NotificationLog::$rules;
    }
}
