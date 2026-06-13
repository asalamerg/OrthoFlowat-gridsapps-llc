<?php

namespace App\DataTables\Admin;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Button;

class AppointmentDataTable extends DataTable
{
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        $dataTable->editColumn('consultant_id', function (Appointment $appointment) {
            return $appointment->consultant ? $appointment->consultant->name : '-----';
        });

        $dataTable->editColumn('patient_id', function (Appointment $appointment) {
            return $appointment->patient ? $appointment->patient->name : ($appointment->client_name ?: '-----');
        });

        $dataTable->editColumn('doctor_id', function (Appointment $appointment) {
            return $appointment->doctor ? $appointment->doctor->name : '-----';
        });

        $dataTable->editColumn('meeting_link', function (Appointment $appointment) {
            $meeting_link = $appointment->meeting_link;
            return $meeting_link ? '<a href="' . $meeting_link . '" target="_blank">' . __('Open Link') . '</a>' : '----';
        });

        $dataTable->editColumn('status', function (Appointment $appointment) {
            $status = $appointment->status;
            $color = match ($status) {
                'pending'     => 'warning',
                'confirmed'   => 'info',
                'completed'   => 'success',
                'cancelled'   => 'danger',
                'no_show'     => 'secondary',
                'rescheduled' => 'primary',
                default       => 'secondary',
            };
            $label = __('appointments.status.' . $status) ?? ucfirst(str_replace('_', ' ', $status));
            return '<span class="badge bg-' . $color . '">' . $label . '</span>';
        });

        return $dataTable->addColumn('action', function (Appointment $appointment) {
            return view('admin.appointments.datatables_actions', compact('appointment'));
        })
            ->rawColumns(['action', 'meeting_link', 'status']);
    }

    public function query(Appointment $model)
    {
        return $model->newQuery()->with(['patient', 'doctor', 'consultant']);
    }

    public function html()
    {
        $default_lang = app()->getLocale();
        $lang_json = $default_lang == 'ar' ? 'Arabic.json' : 'English.json';

        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => 'auto', 'printable' => true, 'searchable' => true, 'exporting' => true, 'title' => __('lang.action')])
            ->parameters([
                'stateSave' => false,
                'responsive' => true,
                'autoWidth' => true,
                'orderable' => true,
                'dom' => '<"d-flex justify-content-between align-items-center header-actions mx-2 row mt-75"<"col-sm-12 col-lg-4 d-flex justify-content-center justify-content-lg-start" l><"col-sm-12 col-lg-8 ps-xl-75 ps-0"<"dt-action-buttons d-flex align-items-center justify-content-center justify-content-lg-end flex-lg-nowrap flex-wrap"<"me-1"f>B>>>t<"d-flex justify-content-between mx-2 row mb-1"<"col-sm-12 col-lg-6"i><"col-sm-12 col-lg-6"p>>',
                'pagingType' => 'simple_numbers',
                'order' => [[0, 'desc']],
                'buttons' => [
                    ['extend' => 'print', 'className' => 'btn btn-primary', 'text' => "<i class='fa fa-print'></i> " . trans('lang.print')],
                    ['extend' => 'csv', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT CSV')],
                    ['extend' => 'excel', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-download'></i> " . trans('EXPORT Excel')],
                    ['extend' => 'reload', 'className' => 'btn btn-info', 'text' => "<i class='fa fa-refresh' aria-hidden='true'></i> " . trans('Reload')],
                ],
                'drawCallback' => 'function() { lazyLoadInstance.update(); }',
                'language' => [
                    'url' => url("//cdn.datatables.net/plug-ins/1.10.12/i18n/{$lang_json}"),
                ],
            ]);
    }

    protected function getColumns()
    {
        return [
            'id' => new Column(['title' => '#', 'data' => 'id', 'visible' => true, 'printable' => false, 'searchable' => false, 'exporting' => false]),
            'patient_id' => new Column(['title' => __('words.patients') ?? 'Patient', 'data' => 'patient_id']),
            'doctor_id' => new Column(['title' => __('words.doctors') ?? 'Doctor', 'data' => 'doctor_id']),
            'date' => new Column(['title' => __('Date'), 'data' => 'date']),
            'start_time' => new Column(['title' => __('Start Time'), 'data' => 'start_time']),
            'consultant_id' => new Column(['title' => __('appointments.fields.consultant_id'), 'data' => 'consultant_id']),
            'meeting_link' => new Column(['title' => __('appointments.fields.meeting_link'), 'data' => 'meeting_link']),
            'status' => new Column(['title' => __('appointments.fields.status'), 'data' => 'status']),
        ];
    }

    protected function filename()
    {
        return 'appointments_datatable_' . time();
    }
}
