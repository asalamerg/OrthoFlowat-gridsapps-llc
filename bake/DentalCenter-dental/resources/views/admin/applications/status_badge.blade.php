@php
    $status = $application->status;

    $map = [
        'draft'           => ['label' => __('applications.status.draft'),           'class' => 'badge bg-secondary'],
        'precheck'        => ['label' => __('applications.status.precheck'),        'class' => 'badge bg-info'],
        'intake'          => ['label' => __('applications.status.intake'),          'class' => 'badge bg-primary'],
        'review'          => ['label' => __('applications.status.review'),          'class' => 'badge bg-warning text-dark'],
        'inspection'      => ['label' => __('applications.status.inspection'),      'class' => 'badge bg-dark'],
        'payment_pending' => ['label' => __('applications.status.payment_pending'), 'class' => 'badge bg-warning'],
        'approved'        => ['label' => __('applications.status.approved'),        'class' => 'badge bg-success'],
        'licensed'        => ['label' => __('applications.status.licensed'),        'class' => 'badge bg-success'],
        'rejected'        => ['label' => __('applications.status.rejected'),        'class' => 'badge bg-danger'],
    ];

    $badge = $map[$status] ?? ['label' => $status, 'class' => 'badge bg-light'];
@endphp

<span class="{{ $badge['class'] }}">
    {{ $badge['label'] }}
</span>
