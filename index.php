<?php
require_once(__DIR__ . '/../../config.php');

require_login();

$context = context_system::instance();
require_capability('local/lap_analytics:view', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/lap_analytics/index.php'));
$PAGE->set_title(get_string('pluginname', 'local_lap_analytics'));
$PAGE->set_heading(get_string('pluginname', 'local_lap_analytics'));
$PAGE->set_pagelayout('admin');

$PAGE->requires->css(new moodle_url('/local/lap_analytics/styles.css'));

$renderer = $PAGE->get_renderer('local_lap_analytics');

echo $OUTPUT->header();
echo $renderer->render_analytics_page();
echo $OUTPUT->footer();
