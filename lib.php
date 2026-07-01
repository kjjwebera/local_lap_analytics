<?php
defined('MOODLE_INTERNAL') || die();

function local_lap_analytics_extend_navigation(global_navigation $nav) {
    if (has_capability('local/lap_analytics:view', context_system::instance())) {
        $node = $nav->add(
            get_string('pluginname', 'local_lap_analytics'),
            new moodle_url('/local/lap_analytics/index.php'),
            navigation_node::TYPE_CUSTOM,
            null,
            'local_lap_analytics',
            new pix_icon('icon', '', 'local_lap_analytics')
        );
        $node->showinflatnavigation = true;
    }
}
