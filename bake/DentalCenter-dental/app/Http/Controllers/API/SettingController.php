<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends AppBaseController
{
    public function getSettingsData()
    {
        try {
            $settings = Setting::NotMAIL()->get();
            if ($settings->count() > 0) {
                return $this->sendResponse(
                    $settings,
                    __('lang.api.retrieved', ['model' => __('settings.plural')])
                );
            }
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getSettingDetails($key)
    {
        try {
            $setting = Setting::NotMAIL()->where('key', $key)->first();
            if ($setting) {

                return $this->sendResponse(
                    $setting,
                    __('lang.api.retrieved', ['model' => __('settings.plural')])
                );
            }
            return $this->sendError(
                __('lang.api.not_found', ['model' => __('links.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getSocial()
    {
        try {

            return $this->sendResponse(
                getSocialMedia('api'),
                __('lang.api.retrieved', ['model' => __('settings.plural')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function section_status()
    {
        try {

            return $this->sendResponse(
                get_all_sections_status(),
                __('lang.api.retrieved', ['model' => __('settings.plural')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function modules_status()
    {
        try {

            return $this->sendResponse(
                get_all_modules_status(),
                __('lang.api.retrieved', ['model' => __('settings.plural')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }
}
