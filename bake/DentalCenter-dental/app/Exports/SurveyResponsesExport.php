<?php

namespace App\Exports;

use App\Models\Survey;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SurveyResponsesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Survey $survey;

    public function __construct(Survey $survey)
    {
        $this->survey = $survey->load(['questions', 'responses.answers', 'responses.user']);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->survey->responses()->where('is_complete', true)->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $headings = [
            '#',
            __('surveys.respondent'),
            __('surveys.submitted_at'),
            __('surveys.duration'),
        ];

        foreach ($this->survey->questions as $question) {
            $headings[] = $question->label;
        }

        return $headings;
    }

    /**
     * @param mixed $response
     * @return array
     */
    public function map($response): array
    {
        $row = [
            $response->id,
            $response->respondent_name,
            $response->completed_at?->format('Y-m-d H:i:s'),
            $response->formatted_duration,
        ];

        foreach ($this->survey->questions as $question) {
            $answer = $response->answers->where('question_id', $question->id)->first();
            $row[] = $answer ? $answer->display_value : '-';
        }

        return $row;
    }
}
