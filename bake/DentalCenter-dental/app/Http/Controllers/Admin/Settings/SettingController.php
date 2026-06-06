<?php

namespace App\Http\Controllers\Admin\Settings;

use App\DataTables\Admin\SettingDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Settings\CreateSettingRequest;
use App\Http\Requests\Admin\Settings\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Request;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_settings|create_settings|update_settings|delete_settings', ['only' => ['index']]);
        // $this->middleware('permission:create_settings', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_settings', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete_settings', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SettingDataTable $settingDataTable
     * @return mixed
     */
    public function index(SettingDataTable $settingDataTable)
    {
        $settings = Setting::get();
        return $settingDataTable->render('admin.settings.edit', compact('settings'));

    }


    public function update(CreateSettingRequest $request)
    {
        try {
            Alert::success('success message', 'Settings Updated');
            $request_general = $request->except('type_page_setting', '_token');
//            $request_general = collect($request_general)->filter(function ($item, $key) {
//                return $item != null;
//            })->toArray();

            foreach ($request_general as $key => $value) {

                Setting::updateOrCreate(['key' => $key],
                    [
                        'plain_value' => $value
                    ]);
            }
            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error('error message', $exception->getMessage());
            return redirect()->back();
        }
    }


}
