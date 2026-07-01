<?php
defined('MOODLE_INTERNAL') || die();

class local_lap_analytics_renderer extends plugin_renderer_base {

    public function render_analytics_page(): string {
        global $CFG, $PAGE;

        $helper = new \local_lap_analytics\helper();
        $tabs   = $helper->get_tab_config();
        $config = $helper->get_js_config();

        // Library URLs are passed to analytics.js which loads them
        // dynamically with AMD temporarily disabled — no RequireJS conflict.
        $PAGE->requires->js_call_amd('local_lap_analytics/analytics', 'init', [$config]);

        $context = [
            'tabs'       => array_values($tabs),
            'can_export' => has_capability('local/lap_analytics:export', context_system::instance()),
        ];

        return $this->render_from_template('local_lap_analytics/analytics', $context);
    }
}
