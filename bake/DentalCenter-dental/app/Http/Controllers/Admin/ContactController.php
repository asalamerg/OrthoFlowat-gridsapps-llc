<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\ContactDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Contacts\CreateRequestQuoteRequest;
use App\Http\Requests\Admin\Contacts\UpdateContactRequest;
use App\Models\Contact;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_contacts|create_contacts|update_contacts|delete_contacts', ['only' => ['index']]);
         $this->middleware('permission:create_contacts', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_contacts', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_contacts', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ContactDataTable $contactDataTable
     * @return mixed
     */
    public function index(ContactDataTable $contactDataTable)
    {
        return $contactDataTable->render('admin.contacts.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.contacts.create');
    }

    /**
     * Store
     * @param CreateRequestQuoteRequest $request
     * @return RedirectResponse
     */
    public function store(CreateRequestQuoteRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $contact = Contact::create($request_data);
            Alert::success(trans('contacts.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('contacts.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Contact $contact */
        $contact = Contact::find($id);


        if (empty($contact)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('contacts.index'));
        }
        return view('admin.contacts.edit', compact('contact'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateContactRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateContactRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Contact $Contact */
            $contact = Contact::find($id);

            if (empty($contact)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $contact->fill($request_data);
            $contact->save();

            Alert::success(trans('contacts.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('contacts.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete contact
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $contact = Contact::find($id);
            // Delete contact
            $contact->delete();

            DB::commit();
            Alert::success(trans('contacts.plural'), __('lang.deleted_successfully'));
            return redirect()->route('contacts.index');

        } catch (\Throwable $th) {
            Alert::error(trans('contacts.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
