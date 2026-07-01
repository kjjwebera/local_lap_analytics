<?php
namespace local_lap_analytics;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/externallib.php');

class external extends \external_api {

    public static function get_filter_options_parameters(): \external_function_parameters {
        return new \external_function_parameters([
            'tab' => new \external_value(PARAM_ALPHANUMEXT, 'Report tab key'),
        ]);
    }

    public static function get_filter_options(string $tab): array {
        $params  = self::validate_parameters(self::get_filter_options_parameters(), ['tab' => $tab]);
        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/lap_analytics:view', $context);

        $helper = new helper();
        return $helper->get_filter_options($params['tab']);
    }

    public static function get_filter_options_returns(): \external_single_structure {
        $opt_list = new \external_multiple_structure(
            new \external_single_structure([
                'value' => new \external_value(PARAM_RAW,  'Option value'),
                'label' => new \external_value(PARAM_TEXT, 'Display label'),
            ])
        );
        return new \external_single_structure([
            'courses'  => $opt_list,
            'modules'  => $opt_list,
            'topics'   => $opt_list,
            'students' => $opt_list,
            'batches'  => $opt_list,
            'centres'  => $opt_list,
            'regions'  => $opt_list,
        ]);
    }

    public static function get_kpi_data_parameters(): \external_function_parameters {
        return new \external_function_parameters([
            'tab'     => new \external_value(PARAM_ALPHANUMEXT, 'Report tab key'),
            'filters' => new \external_value(PARAM_RAW, 'JSON-encoded filter object', VALUE_DEFAULT, '{}'),
        ]);
    }

    public static function get_kpi_data(string $tab, string $filters = '{}'): array {
        $params  = self::validate_parameters(self::get_kpi_data_parameters(), ['tab' => $tab, 'filters' => $filters]);
        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/lap_analytics:view', $context);

        $filter_array = json_decode($params['filters'], true) ?? [];
        $helper = new helper();
        return $helper->get_kpi_data($params['tab'], $filter_array);
    }

    public static function get_kpi_data_returns(): \external_multiple_structure {
        return new \external_multiple_structure(
            new \external_single_structure([
                'id'        => new \external_value(PARAM_ALPHANUMEXT, 'Card ID'),
                'icon'      => new \external_value(PARAM_RAW,         'Icon character or HTML'),
                'title'     => new \external_value(PARAM_TEXT,        'Card title'),
                'value'     => new \external_value(PARAM_TEXT,        'Display value'),
                'change'    => new \external_value(PARAM_TEXT,        'Percentage change string'),
                'trend'     => new \external_value(PARAM_ALPHA,       'up | down | neutral'),
                'raw_value' => new \external_value(PARAM_RAW,         'Raw numeric value'),
            ])
        );
    }

    public static function get_chart_data_parameters(): \external_function_parameters {
        return new \external_function_parameters([
            'tab'        => new \external_value(PARAM_ALPHANUMEXT, 'Report tab key'),
            'chart_type' => new \external_value(PARAM_ALPHANUMEXT, 'Chart type filter', VALUE_DEFAULT, ''),
            'filters'    => new \external_value(PARAM_RAW, 'JSON-encoded filter object', VALUE_DEFAULT, '{}'),
        ]);
    }

    public static function get_chart_data(string $tab, string $chart_type = '', string $filters = '{}'): array {
        $params  = self::validate_parameters(self::get_chart_data_parameters(), [
            'tab' => $tab, 'chart_type' => $chart_type, 'filters' => $filters,
        ]);
        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/lap_analytics:view', $context);

        $filter_array = json_decode($params['filters'], true) ?? [];
        $helper = new helper();
        return $helper->get_chart_data($params['tab'], $params['chart_type'], $filter_array);
    }

    public static function get_chart_data_returns(): \external_multiple_structure {
        return new \external_multiple_structure(
            new \external_single_structure([
                'id'       => new \external_value(PARAM_ALPHANUMEXT, 'Chart widget ID'),
                'type'     => new \external_value(PARAM_ALPHANUMEXT, 'Chart.js type'),
                'title'    => new \external_value(PARAM_TEXT,        'Chart title'),
                'labels'   => new \external_multiple_structure(new \external_value(PARAM_TEXT, 'Axis label')),
                'datasets' => new \external_multiple_structure(
                    new \external_single_structure([
                        'label' => new \external_value(PARAM_TEXT, 'Dataset label'),
                        'data'  => new \external_multiple_structure(new \external_value(PARAM_RAW, 'Data point')),
                        'color' => new \external_value(PARAM_RAW,  'Colour string or JSON array'),
                    ])
                ),
            ])
        );
    }

    public static function get_report_data_parameters(): \external_function_parameters {
        return new \external_function_parameters([
            'tab'       => new \external_value(PARAM_ALPHANUMEXT, 'Report tab key'),
            'filters'   => new \external_value(PARAM_RAW,         'JSON-encoded filter object', VALUE_DEFAULT, '{}'),
            'page'      => new \external_value(PARAM_INT,         'Page number (0-indexed)',    VALUE_DEFAULT, 0),
            'perpage'   => new \external_value(PARAM_INT,         'Records per page',           VALUE_DEFAULT, 25),
            'sort'      => new \external_value(PARAM_ALPHANUMEXT, 'Sort column key',            VALUE_DEFAULT, ''),
            'direction' => new \external_value(PARAM_ALPHA,       'asc | desc',                 VALUE_DEFAULT, 'asc'),
            'search'    => new \external_value(PARAM_TEXT,        'Global search query',        VALUE_DEFAULT, ''),
        ]);
    }

    public static function get_report_data(
        string $tab,
        string $filters   = '{}',
        int    $page      = 0,
        int    $perpage   = 25,
        string $sort      = '',
        string $direction = 'asc',
        string $search    = ''
    ): array {
        $params  = self::validate_parameters(self::get_report_data_parameters(), [
            'tab' => $tab, 'filters' => $filters, 'page' => $page,
            'perpage' => $perpage, 'sort' => $sort, 'direction' => $direction, 'search' => $search,
        ]);
        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/lap_analytics:view', $context);

        $allowed_directions = ['asc', 'desc'];
        if (!in_array($params['direction'], $allowed_directions, true)) {
            $params['direction'] = 'asc';
        }

        $filter_array = json_decode($params['filters'], true) ?? [];
        $helper = new helper();
        $result = $helper->get_report_data(
            $params['tab'],
            $filter_array,
            $params['page'],
            $params['perpage'],
            $params['sort'],
            $params['direction'],
            $params['search']
        );

        $result['rows'] = array_map(function ($row) {
            return array_map('strval', array_values($row));
        }, $result['rows']);

        return $result;
    }

    public static function get_report_data_returns(): \external_single_structure {
        return new \external_single_structure([
            'columns' => new \external_multiple_structure(new \external_value(PARAM_TEXT, 'Column name')),
            'rows'    => new \external_multiple_structure(
                new \external_multiple_structure(new \external_value(PARAM_RAW, 'Cell value'))
            ),
            'total'   => new \external_value(PARAM_INT, 'Total unfiltered record count'),
            'page'    => new \external_value(PARAM_INT, 'Current page number'),
            'perpage' => new \external_value(PARAM_INT, 'Records per page'),
        ]);
    }
}
