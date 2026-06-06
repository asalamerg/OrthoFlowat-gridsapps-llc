<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;

/**
 * Public bootstrap payload for the OrthoFlow orthodontic UI (front /DentalCenter).
 */
class OrthoFlowController extends AppBaseController
{
    public function bootstrap()
    {
        $data = [
            'brand' => 'OrthoFlow',
            'palette' => [
                'deepPurple' => '#5B3FFF',
                'lavender' => '#F0EDFF',
                'aquaBlue' => '#00C2FF',
                'darkSlate' => '#1E293B',
                'white' => '#FFFFFF',
            ],
            'treatmentStages' => [
                ['key' => 'consultation', 'order' => 1],
                ['key' => 'scans', 'order' => 2],
                ['key' => 'planning', 'order' => 3],
                ['key' => 'fitting', 'order' => 4],
                ['key' => 'followups', 'order' => 5],
                ['key' => 'result', 'order' => 6],
            ],
            'demo' => [
                'clinicIds' => ['ram', 'nab'],
                'bookingLeadHours' => 24,
            ],
        ];

        return $this->sendResponse($data, 'OrthoFlow bootstrap');
    }
}
