<?php
defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/lap_analytics:view' => [
        'riskbitmask'  => RISK_PERSONAL,
        'captype'      => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes'   => [
            'manager'        => CAP_ALLOW,
            'editingteacher' => CAP_PREVENT,
            'teacher'        => CAP_PREVENT,
            'student'        => CAP_PREVENT,
            'guest'          => CAP_PREVENT,
        ],
    ],
    'local/lap_analytics:export' => [
        'riskbitmask'  => RISK_PERSONAL | RISK_DATALOSS,
        'captype'      => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes'   => [
            'manager' => CAP_ALLOW,
        ],
    ],
];
