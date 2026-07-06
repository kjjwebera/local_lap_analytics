<?php
namespace local_lap_analytics;

defined('MOODLE_INTERNAL') || die();

class helper {

    private function get_datasource(): string {
        return get_config('local_lap_analytics', 'datasource') ?: 'mock';
    }

    public function get_tab_config(): array {
        $live = ($this->get_datasource() === 'live');

        // In live mode only the Conversations tab has a real provider.
        // All other tabs are mock-only placeholders — hide them in live mode.
        if ($live) {
            return [
                ['key' => 'conversations', 'label' => get_string('tab_conversations', 'local_lap_analytics'), 'active' => true],
            ];
        }

        return [
            ['key' => 'overview',           'label' => get_string('tab_overview',           'local_lap_analytics'), 'active' => true],
            ['key' => 'student_engagement', 'label' => get_string('tab_student_engagement', 'local_lap_analytics'), 'active' => false],
            ['key' => 'conversations',      'label' => get_string('tab_conversations',      'local_lap_analytics'), 'active' => false],
            ['key' => 'sessions',           'label' => get_string('tab_sessions',            'local_lap_analytics'), 'active' => false],
            ['key' => 'modules',            'label' => get_string('tab_modules',             'local_lap_analytics'), 'active' => false],
            ['key' => 'topics',             'label' => get_string('tab_topics',              'local_lap_analytics'), 'active' => false],
            ['key' => 'performance',        'label' => get_string('tab_performance',         'local_lap_analytics'), 'active' => false],
            ['key' => 'exports_logs',       'label' => get_string('tab_exports_logs',        'local_lap_analytics'), 'active' => false],
        ];
    }

    public function get_js_config(): array {
        global $CFG;
        return [
            'sesskey'      => sesskey(),
            'wwwroot'      => $CFG->wwwroot,
            'itemsperpage' => (int)(get_config('local_lap_analytics', 'items_per_page') ?: 25),
            'exporturl'    => (new \moodle_url('/local/lap_analytics/export.php'))->out(false),
            'can_export'   => has_capability('local/lap_analytics:export', \context_system::instance()),
            'datasource'   => $this->get_datasource(),
            'chartjsurl'   => (new \moodle_url('/local/lap_analytics/lib/chartjs/chart.min.js'))->out(false),
            'dtjsurl'      => (new \moodle_url('/local/lap_analytics/lib/dataTables/datatables.min.js'))->out(false),
            'strings'      => [
                'loading'   => get_string('state_loading',  'local_lap_analytics'),
                'empty'     => get_string('state_empty',    'local_lap_analytics'),
                'error'     => get_string('state_error',    'local_lap_analytics'),
                'retry'     => get_string('state_retry',    'local_lap_analytics'),
                'no_data'   => get_string('table_no_data',  'local_lap_analytics'),
            ],
        ];
    }


    public function get_filter_options(string $tab, array $params = []): array {
        return ($this->get_datasource() === 'live')
            ? $this->filter_options_live($tab, $params)
            : $this->filter_options_mock($tab);
    }

    public function get_kpi_data(string $tab, array $filters = []): array {
        return ($this->get_datasource() === 'live')
            ? $this->kpi_data_live($tab, $filters)
            : $this->kpi_data_mock($tab);
    }

    public function get_chart_data(string $tab, string $chart_type, array $filters = []): array {
        return ($this->get_datasource() === 'live')
            ? $this->chart_data_live($tab, $chart_type, $filters)
            : $this->chart_data_mock($tab);
    }

    public function get_report_data(
        string $tab,
        array  $filters   = [],
        int    $page      = 0,
        int    $perpage   = 25,
        string $sort      = '',
        string $direction = 'asc',
        string $search    = ''
    ): array {
        return ($this->get_datasource() === 'live')
            ? $this->report_data_live($tab, $filters, $page, $perpage, $sort, $direction, $search)
            : $this->report_data_mock($tab, $page, $perpage, $search);
    }

    public function get_export_data(string $tab, array $filters = []): array {
        $data = $this->get_report_data($tab, $filters, 0, PHP_INT_MAX);
        return [
            'columns' => $data['columns'],
            'rows'    => array_map('array_values', $data['rows']),
        ];
    }

    private function filter_options_mock(string $tab): array {
        return [
            'courses'  => [
                ['value' => '1', 'label' => 'Mathematics 101'],
                ['value' => '2', 'label' => 'Physics Advanced'],
                ['value' => '3', 'label' => 'Chemistry Basics'],
                ['value' => '4', 'label' => 'Biology Intermediate'],
                ['value' => '5', 'label' => 'English Literature'],
            ],
            'modules'  => [
                ['value' => '1', 'label' => 'Chapter 1: Introduction'],
                ['value' => '2', 'label' => 'Chapter 2: Core Concepts'],
                ['value' => '3', 'label' => 'Chapter 3: Advanced Topics'],
            ],
            'topics'   => [
                ['value' => '1', 'label' => 'Algebra'],
                ['value' => '2', 'label' => 'Calculus'],
                ['value' => '3', 'label' => 'Trigonometry'],
                ['value' => '4', 'label' => 'Mechanics'],
            ],
            'students' => [
                ['value' => '101', 'label' => 'Alice Johnson'],
                ['value' => '102', 'label' => 'Bob Smith'],
                ['value' => '103', 'label' => 'Carol Williams'],
                ['value' => '104', 'label' => 'David Brown'],
                ['value' => '105', 'label' => 'Eve Davis'],
            ],
            'batches'  => [
                ['value' => 'B2024A', 'label' => 'Batch 2024-A'],
                ['value' => 'B2024B', 'label' => 'Batch 2024-B'],
                ['value' => 'B2025A', 'label' => 'Batch 2025-A'],
            ],
            'centres'  => [
                ['value' => 'C1', 'label' => 'North Centre'],
                ['value' => 'C2', 'label' => 'South Centre'],
                ['value' => 'C3', 'label' => 'East Centre'],
            ],
            'regions'  => [
                ['value' => 'R1', 'label' => 'North Region'],
                ['value' => 'R2', 'label' => 'South Region'],
                ['value' => 'R3', 'label' => 'East Region'],
                ['value' => 'R4', 'label' => 'West Region'],
            ],
        ];
    }

    private function kpi_data_mock(string $tab): array {
        $base = [
            ['id' => 'total_conversations',  'icon' => '💬', 'title' => get_string('kpi_total_conversations',  'local_lap_analytics'), 'value' => '12,847', 'change' => '+8.3%',  'trend' => 'up',      'raw_value' => '12847'],
            ['id' => 'total_sessions',       'icon' => '👥', 'title' => get_string('kpi_total_sessions',       'local_lap_analytics'), 'value' => '4,231',  'change' => '+12.1%', 'trend' => 'up',      'raw_value' => '4231'],
            ['id' => 'avg_session_duration', 'icon' => '⏱',  'title' => get_string('kpi_avg_session_duration', 'local_lap_analytics'), 'value' => '18m 42s','change' => '-2.4%',  'trend' => 'down',    'raw_value' => '1122'],
            ['id' => 'avg_conv_per_session', 'icon' => '📊', 'title' => get_string('kpi_avg_conv_per_session', 'local_lap_analytics'), 'value' => '3.04',   'change' => '+0.6%',  'trend' => 'up',      'raw_value' => '3.04'],
            ['id' => 'weekly_conversations', 'icon' => '📅', 'title' => get_string('kpi_weekly_conversations', 'local_lap_analytics'), 'value' => '2,318',  'change' => '+5.7%',  'trend' => 'up',      'raw_value' => '2318'],
            ['id' => 'weekly_sessions',      'icon' => '🗓',  'title' => get_string('kpi_weekly_sessions',      'local_lap_analytics'), 'value' => '763',    'change' => '+9.2%',  'trend' => 'up',      'raw_value' => '763'],
        ];
        return $base;
    }

    private function chart_data_mock(string $tab): array {
        return [
            [
                'id'       => 'conversations_trend_' . $tab,
                'type'     => 'line',
                'title'    => 'Conversations Over Time',
                'labels'   => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                'datasets' => [
                    ['label' => 'Conversations', 'data' => ['1200','1400','1100','1600','1800','1500','2100'], 'color' => '#4f46e5'],
                    ['label' => 'Sessions',       'data' => ['380', '420', '360', '510', '590', '480', '680'],  'color' => '#7c3aed'],
                ],
            ],
            [
                'id'       => 'sessions_by_course_' . $tab,
                'type'     => 'bar',
                'title'    => 'Sessions by Course',
                'labels'   => ['Mathematics', 'Physics', 'Chemistry', 'Biology', 'English'],
                'datasets' => [
                    ['label' => 'Sessions', 'data' => ['850','620','480','380','320'], 'color' => '#4f46e5'],
                ],
            ],
            [
                'id'       => 'engagement_breakdown_' . $tab,
                'type'     => 'doughnut',
                'title'    => 'Engagement Breakdown',
                'labels'   => ['High', 'Medium', 'Low', 'Inactive'],
                'datasets' => [
                    ['label' => 'Students', 'data' => ['42','31','18','9'], 'color' => json_encode(['#4f46e5','#7c3aed','#a78bfa','#c4b5fd'])],
                ],
            ],
            [
                'id'       => 'performance_distribution_' . $tab,
                'type'     => 'bar',
                'title'    => 'Performance Distribution',
                'labels'   => ['Excellent', 'Good', 'Average', 'Below Avg'],
                'datasets' => [
                    ['label' => 'Students', 'data' => ['28','35','25','12'], 'color' => json_encode(['#10b981','#4f46e5','#f59e0b','#ef4444'])],
                ],
            ],
        ];
    }

    private function report_data_mock(string $tab, int $page, int $perpage, string $search): array {
        $all_rows = [
            ['Alice Johnson',  'Mathematics 101',     24, 87,  '22m 14s', '2026-06-28', 'High'],
            ['Bob Smith',      'Physics Advanced',    18, 64,  '19m 32s', '2026-06-27', 'Medium'],
            ['Carol Williams', 'Chemistry Basics',    31, 112, '15m 48s', '2026-06-29', 'High'],
            ['David Brown',    'Biology Intermediate',15, 43,  '28m 05s', '2026-06-25', 'Low'],
            ['Eve Davis',      'English Literature',  22, 78,  '17m 19s', '2026-06-30', 'Medium'],
            ['Frank Miller',   'Mathematics 101',     19, 55,  '20m 42s', '2026-06-26', 'Medium'],
            ['Grace Wilson',   'Physics Advanced',    27, 96,  '23m 11s', '2026-06-28', 'High'],
            ['Henry Taylor',   'Chemistry Basics',    11, 38,  '14m 55s', '2026-06-24', 'Low'],
            ['Iris Chen',      'Mathematics 101',     33, 124, '25m 08s', '2026-06-30', 'High'],
            ['James Lee',      'Biology Intermediate',20, 71,  '18m 33s', '2026-06-27', 'Medium'],
            ['Karen White',    'English Literature',  16, 52,  '21m 47s', '2026-06-26', 'Low'],
            ['Liam Harris',    'Physics Advanced',    29, 103, '16m 22s', '2026-06-29', 'High'],
        ];

        if ($search !== '') {
            $q = strtolower($search);
            $all_rows = array_values(array_filter($all_rows, function ($r) use ($q) {
                return str_contains(strtolower((string)$r[0]), $q)
                    || str_contains(strtolower((string)$r[1]), $q);
            }));
        }

        $total  = count($all_rows);
        $offset = $page * $perpage;
        $rows   = array_slice($all_rows, $offset, ($perpage === PHP_INT_MAX ? null : $perpage));

        return [
            'columns' => ['Student', 'Course', 'Sessions', 'Conversations', 'Avg Duration', 'Last Active', 'Engagement'],
            'rows'    => $rows,
            'total'   => $total,
            'page'    => $page,
            'perpage' => $perpage,
        ];
    }

    private function filter_options_live(string $tab, array $params): array {
        // The framework no longer provides live filter options.
        // Live data is served by report_anuai_analytics or other report plugins.
        return $this->filter_options_mock($tab);
    }

    /**
     * filter_options_conversations() and live_profile_field_options() have been
     * moved to report_anuai_analytics\helper. The framework no longer embeds
     * report-specific live data fetching.
     */

    private function kpi_data_live(string $tab, array $filters): array {
        // The framework no longer has embedded live providers.
        // Live data is served by report_anuai_analytics or other report plugins.
        return $this->kpi_data_mock($tab);
    }

    private function chart_data_live(string $tab, string $chart_type, array $filters): array {
        return $this->chart_data_mock($tab);
    }

    private function report_data_live(string $tab, array $filters, int $page, int $perpage, string $sort, string $direction, string $search): array {
        return $this->report_data_mock($tab, $page, $perpage, $search);
    }
}
