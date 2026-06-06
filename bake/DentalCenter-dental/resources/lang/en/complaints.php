<?php

return [
    'singular' => 'Complaint',
    'plural' => 'Complaints',
    'complaint_list' => 'Complaint List',
    'add_complaint' => 'Add Complaint',
    'no_complaints' => 'No complaints found',
    'print' => 'Print',

    'fields' => [
        'id' => 'Complaint ID',
        'name' => 'Name',
        'email' => 'Email',
        'phone' => 'Phone',
        'type' => 'Type',
        'subject' => 'Subject',
        'message' => 'Message',
        'status' => 'Status',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
        'action' => 'Actions',
    ],

    'types' => [
        'beneficiary' => 'Beneficiary',
        'donor' => 'Donor',
        'visitor' => 'Visitor',
    ],

    'statuses' => [
        'open' => 'Open',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
    ],
];
