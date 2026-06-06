<?php

namespace App\Http\Controllers\Admin\SupportTickets;

use App\DataTables\Admin\TicketDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\SupportTickets\CreateSupportTicketRequest;
use App\Http\Requests\Admin\SupportTickets\UpdateSupportTicketRequest;
use App\Models\SupportTicket;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;


class SupportTicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_tickets|create_tickets|update_tickets|delete_tickets', ['only' => ['index']]);
         $this->middleware('permission:create_tickets', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_tickets', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_tickets', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ticketDataTable $ticketDataTable
     * @return mixed
     */
    public function index(TicketDataTable $ticketDataTable)
    {

        return $ticketDataTable->render('admin.tickets.index');

    }


    public function create()
    {

        return view('admin.tickets.create');
    }

    /**
     * Store
     * @param CreateSupportTicketRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSupportTicketRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');
            $request_data['ticket_number'] = $this->generateCode();


            // Store Data
            $ticket = SupportTicket::create($request_data);
            Alert::success(trans('tickets.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('tickets.plural'), $exception->getMessage());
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
        /** @var SupportTicket $Ticket */
        $ticket = SupportTicket::find($id);


        if (empty($ticket)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('tickets.index'));
        }
        return view('admin.tickets.edit', compact('ticket'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSupportTicketRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSupportTicketRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var SupportTicket $Ticket */
            $ticket = SupportTicket::find($id);

            if (empty($ticket)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');

            $ticket->fill($request_data);
            $ticket->save();

            Alert::success(trans('tickets.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('tickets.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete SupportTicket
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $ticket = SupportTicket::find($id);
            // Delete ticket
            $ticket->delete();

            DB::commit();
            Alert::success(trans('tickets.plural'), __('lang.deleted_successfully'));
            return redirect()->route('tickets.index');

        } catch (\Throwable $th) {
            Alert::error(trans('tickets.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }


    public function generateCode()
    {
        $date = \Carbon\Carbon::now()->format('y-m-d');
        $code = $date .'-'. strtoupper(Str::random(5));
        do {

            $code = $date .'-'. strtoupper(Str::random(5));

        } while (SupportTicket::where('ticket_number', $code)->exists());

        return ($code);
    }


}
