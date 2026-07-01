<?php
defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_lap_analytics_get_filter_options' => [
        'classname'     => 'local_lap_analytics\external',
        'methodname'    => 'get_filter_options',
        'description'   => 'Get filter dropdown options for a reporting tab.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
    'local_lap_analytics_get_kpi_data' => [
        'classname'     => 'local_lap_analytics\external',
        'methodname'    => 'get_kpi_data',
        'description'   => 'Get KPI card data for a reporting tab.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
    'local_lap_analytics_get_chart_data' => [
        'classname'     => 'local_lap_analytics\external',
        'methodname'    => 'get_chart_data',
        'description'   => 'Get chart datasets for a reporting tab.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
    'local_lap_analytics_get_report_data' => [
        'classname'     => 'local_lap_analytics\external',
        'methodname'    => 'get_report_data',
        'description'   => 'Get paginated report table data for a reporting tab.',
        'type'          => 'read',
        'ajax'          => true,
        'loginrequired' => true,
    ],
];
