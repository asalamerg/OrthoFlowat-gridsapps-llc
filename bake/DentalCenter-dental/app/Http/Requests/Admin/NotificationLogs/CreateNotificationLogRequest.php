<?php

namespace App\Http\Requests\Admin\NotificationLogs;

use App\Models\NotificationLog;
use Astrotomic\Translatable\Validation\RuleFactory;
use Illuminate\Foundation\Http\FormRequest;

class CreateNotificationLogRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = NotificationLog::$rules;
        return RuleFactory::make(array_merge([], $rules));
    }
}
