<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
require_capability('local/lap_analytics:export', $context);
require_sesskey();

$type    = required_param('type', PARAM_ALPHA);
$tab     = required_param('tab', PARAM_ALPHANUMEXT);
$filters = optional_param('filters', '{}', PARAM_RAW);

$allowed_types = ['csv', 'excel', 'pdf'];
if (!in_array($type, $allowed_types, true)) {
    throw new moodle_exception('invalidparameter', 'error');
}

$filter_array = json_decode($filters, true);
if (!is_array($filter_array)) {
    $filter_array = [];
}

$helper = new \local_lap_analytics\helper();
$data   = $helper->get_export_data($tab, $filter_array);

$filename_base = clean_filename('lap_analytics_' . $tab . '_' . date('Ymd_His'));

if ($type === 'csv' || $type === 'excel') {
    $content_type = ($type === 'excel')
        ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        : 'text/csv';
    $extension = ($type === 'excel') ? 'xlsx' : 'csv';

    header('Content-Type: ' . $content_type);
    header('Content-Disposition: attachment; filename="' . $filename_base . '.' . $extension . '"');
    header('Cache-Control: no-cache, no-store, must-revalidate');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    if (!empty($data['columns'])) {
        fputcsv($output, $data['columns']);
    }
    foreach ($data['rows'] as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}

if ($type === 'pdf') {
    header('Content-Type: text/html; charset=utf-8');
    $rows_html = '';
    foreach ($data['rows'] as $row) {
        $cells = implode('', array_map(fn($c) => '<td>' . htmlspecialchars((string)$c) . '</td>', $row));
        $rows_html .= '<tr>' . $cells . '</tr>';
    }
    $header_cells = implode('', array_map(fn($c) => '<th>' . htmlspecialchars($c) . '</th>', $data['columns']));
    echo '<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Anu AI Analytics Export</title>
        <style>
            body{font-family:Arial,sans-serif;margin:20px}
            table{border-collapse:collapse;width:100%}
            th,td{border:1px solid #ddd;padding:8px;text-align:left}
            th{background:#4f46e5;color:#fff}
            tr:nth-child(even){background:#f8fafc}
            @media print{body{margin:0}}
        </style>
    </head><body>
        <h2>Anu AI Analytics — ' . ucfirst($tab) . '</h2>
        <p>Generated: ' . date('Y-m-d H:i:s') . '</p>
        <table><thead><tr>' . $header_cells . '</tr></thead>
        <tbody>' . $rows_html . '</tbody></table>
        <script>window.print();</script>
    </body></html>';
    exit;
}
