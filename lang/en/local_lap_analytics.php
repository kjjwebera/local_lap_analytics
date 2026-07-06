<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname']      = 'Anu AI Analytics';
$string['pluginname_desc'] = 'Reusable analytics and reporting framework for ANU AI platform.';

$string['tab_overview']           = 'Overview';
$string['tab_student_engagement'] = 'Student Engagement';
$string['tab_conversations']      = 'Conversations';
$string['tab_sessions']           = 'Sessions';
$string['tab_modules']            = 'Modules';
$string['tab_topics']             = 'Topics';
$string['tab_performance']        = 'Performance';
$string['tab_exports_logs']       = 'Exports & Logs';

$string['filter_section_title']   = 'Filters';
$string['filter_date_range']      = 'Date Range';
$string['filter_from']            = 'From';
$string['filter_to']              = 'To';
$string['filter_course']          = 'Course';
$string['filter_module']          = 'Module';
$string['filter_topic']           = 'Topic';
$string['filter_student']         = 'Student';
$string['filter_batch']           = 'Batch Code';
$string['filter_centre']          = 'Centre Code';
$string['filter_region']          = 'Region';
$string['filter_apply']           = 'Apply Filters';
$string['filter_reset']           = 'Reset';
$string['filter_today']           = 'Today';
$string['filter_yesterday']       = 'Yesterday';
$string['filter_last7']           = 'Last 7 Days';
$string['filter_last30']          = 'Last 30 Days';
$string['filter_thismonth']       = 'This Month';
$string['filter_lastmonth']       = 'Last Month';
$string['filter_search_placeholder'] = 'Type to search...';
$string['filter_select_placeholder'] = 'Select...';

$string['kpi_total_conversations']  = 'Total Conversations';
$string['kpi_total_sessions']       = 'Total Sessions';
$string['kpi_avg_session_duration'] = 'Avg. Session Duration';
$string['kpi_avg_conv_per_session'] = 'Avg. Conv / Session';
$string['kpi_weekly_conversations'] = 'Weekly Conversations';
$string['kpi_weekly_sessions']      = 'Weekly Sessions';

// Conversation Analysis (live) KPI strings.
$string['kpi_conv_total_sitewide']    = 'Total Conversations (Site-wide)';
$string['kpi_conv_total_module']      = 'Total Module Conversations';
$string['kpi_conv_avg_weekly_site']   = 'Avg Weekly Conversations (Site-wide)';
$string['kpi_conv_avg_weekly_module'] = 'Avg Weekly Conversations (Module-wise)';


$string['export_excel']   = 'Excel';
$string['export_csv']     = 'CSV';
$string['export_pdf']     = 'PDF';
$string['export_title']   = 'Export Report';
$string['export_section'] = 'Download';

$string['state_loading']  = 'Loading data...';
$string['state_empty']    = 'No data available for the selected filters.';
$string['state_error']    = 'An error occurred while loading data. Please try again.';
$string['state_retry']    = 'Retry';

$string['table_search']   = 'Search';
$string['table_search_aria'] = 'Search report table';
$string['table_no_data']  = 'No records found.';
$string['table_detailed_report'] = 'Detailed Report';
$string['dt_show']        = 'Show';
$string['dt_entries']     = 'entries';

$string['settings_datasource']          = 'Data Source';
$string['settings_datasource_desc']     = 'Select Mock for sample data or Live to query the real analytics API.';
$string['settings_datasource_mock']     = 'Mock (Sample Data)';
$string['settings_datasource_live']     = 'Live (Analytics API)';
$string['settings_api_base_url']        = 'Analytics API Base URL';
$string['settings_api_base_url_desc']   = 'Base URL for the external analytics API. Required when Data Source is set to Live.';
$string['settings_items_per_page']      = 'Items Per Page';
$string['settings_items_per_page_desc'] = 'Number of rows displayed per page in report tables. Default: 25.';

$string['lap_analytics:view']   = 'View Anu AI Analytics';
$string['lap_analytics:export'] = 'Export Anu AI Analytics reports';
$string['no_capability']        = 'You do not have permission to view this report.';
