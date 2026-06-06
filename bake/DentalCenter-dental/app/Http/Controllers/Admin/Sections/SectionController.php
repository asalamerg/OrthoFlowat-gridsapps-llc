<?php

namespace App\Http\Controllers\Admin\Sections;

use App\Http\Controllers\Controller;


use App\Models\Section;

use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_sections|create_sections|update_sections|delete_sections', ['only' => ['index']]);
        // $this->middleware('permission:create_sections', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_sections', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete_sections', ['only' => ['delete']]);
    }


    /**
     * List
     * @param $type
     * @param Request $request
     * @return mixed
     */
    public function index($type, Request $request)
    {

        return view("admin.sections.edit", compact('type'));

    }


    public function update(Request $request)
    {
        try {
            Alert::success('success message', 'Section Updated');
            $request_general = $request->except(['type_page','section_key', '_token']);

//            Section::where('type', $request->type_page)->delete();

        $section_key = $request->input('section_key'); // تأكد أنه مرسل من الفورم

        $targetKey = "pages_{$section_key}_list";

        // حذف الـ section إذا لم يُرسل في الريكوست
            if (!array_key_exists($targetKey, $request_general)) {
               Section::where('key', $targetKey)->delete();
            }
//dd(setting_section("pages_{$section_key}_list") ,$row,$request_general,$targetKey,array_key_exists($targetKey, $request_general));
            foreach ($request_general as $key => $value) {


                Section::updateOrCreate(['key' => $key],
                    [
                        'value' => is_array($value) ? json_encode($value) : $value,
                        'type' => $request->type_page,
                    ]);
            }

            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error('error message', $exception->getMessage());
            return redirect()->back();
        }
    }


}
