<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Get all doctors.
     */
    public function getDoctors(Request $request)
    {
        $limit = $request->limit ? $request->limit : 10;
        $doctors = Doctor::with('translations', 'services')->status()->paginate($limit);

        return response()->json([
            'status' => true,
            'message' => 'Doctors fetched successfully',
            'data' => $doctors
        ]);
    }

    /**
     * Get doctor details.
     */
    public function getDoctorDetails($id)
    {
        $doctor = Doctor::with('translations', 'services')->status()->find($id);

        if (!$doctor) {
            return response()->json([
                'status' => false,
                'message' => 'Doctor not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Doctor details fetched successfully',
            'data' => $doctor
        ]);
    }
}
