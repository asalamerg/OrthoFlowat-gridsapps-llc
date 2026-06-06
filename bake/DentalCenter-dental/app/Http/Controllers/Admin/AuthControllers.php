<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\adminRequest;
use App\Models\Appointment;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Doctor;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Patient;
use App\Models\Services;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class AuthControllers extends Controller
{
    public function getDashbord()
    {
        try {
            $today      = now()->toDateString();
            $weekAgo    = now()->subDays(7)->toDateString();
            $monthStart = now()->startOfMonth()->toDateString();

            // ── Appointment stats ──────────────────────────────────────
            $todayAppointments = Appointment::whereDate('date', $today)->count();

            $todayByStatus = Appointment::whereDate('date', $today)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $pendingAppointments   = $todayByStatus->get('pending', 0);
            $confirmedAppointments = $todayByStatus->get('confirmed', 0);

            // Today's schedule table
            $upcomingAppointments = Appointment::with(['patient', 'doctor'])
                ->whereDate('date', $today)
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('start_time')
                ->limit(8)
                ->get();

            // ── Patient stats ──────────────────────────────────────────
            $totalPatients   = Patient::count();
            $newPatientsWeek = Patient::where('created_at', '>=', $weekAgo)->count();

            // ── Doctor & service stats ─────────────────────────────────
            $totalDoctors  = Doctor::where('status', true)->count();
            $totalServices = Services::where('status', true)->count();

            // ── Contact / lead stats ───────────────────────────────────
            $newContacts = Contact::where('created_at', '>=', $weekAgo)->count();

            // ── Pending follow-ups ─────────────────────────────────────
            $pendingFollowUps = FollowUp::overdue()->count();

            // ── Monthly completion rate ────────────────────────────────
            $monthlyTotal     = Appointment::whereDate('date', '>=', $monthStart)->count();
            $monthlyCompleted = Appointment::whereDate('date', '>=', $monthStart)
                ->where('status', 'completed')->count();
            $completionRate   = $monthlyTotal > 0
                ? round(($monthlyCompleted / $monthlyTotal) * 100)
                : 0;

            // ── 14-day appointment chart ───────────────────────────────
            $chartData   = [];
            $chartLabels = [];

            for ($i = 13; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $chartLabels[] = $date->format('d M');
                $chartData[]   = Appointment::whereDate('date', $date->toDateString())->count();
            }

            // ── Latest content for bottom tables ──────────────────────
            $blogs    = Blog::orderByDesc('id')->limit(5)->get();
            $services = Services::orderByDesc('id')->limit(5)->get();

            return view('admin.dashbord', compact(
                'todayAppointments',
                'pendingAppointments',
                'confirmedAppointments',
                'upcomingAppointments',
                'totalPatients',
                'newPatientsWeek',
                'totalDoctors',
                'totalServices',
                'newContacts',
                'pendingFollowUps',
                'completionRate',
                'monthlyTotal',
                'monthlyCompleted',
                'chartData',
                'chartLabels',
                'blogs',
                'services',
            ));
        } catch (\Exception $exception) {
            Alert::error('Error', $exception->getMessage());
            return redirect()->back();
        }
    }

    public function getLogin()
    {
        return view('admin.auth.login');
    }

    public function postLogin(adminRequest $request)
    {
        try {
            if (auth('admin')->attempt(
                ['email' => $request->email, 'password' => $request->password],
                true
            )) {
                return redirect()->route('admin.dashbord');
            }

            Alert::error('Login Failed', 'Email or password is incorrect.');
            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error('Error', $exception->getMessage());
            return redirect()->back();
        }
    }

    public function logout()
    {
        try {
            auth('admin')->logout();
            return redirect(route('admin.get.login'));
        } catch (\Exception $exception) {
            Alert::error('Error', $exception->getMessage());
            return redirect()->back();
        }
    }
}
