<?php
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_lap_analytics',
        get_string('pluginname', 'local_lap_analytics')
    );

    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_configselect(
        'local_lap_analytics/datasource',
        get_string('settings_datasource', 'local_lap_analytics'),
        get_string('settings_datasource_desc', 'local_lap_analytics'),
        'mock',
        [
            'mock' => get_string('settings_datasource_mock', 'local_lap_analytics'),
            'live' => get_string('settings_datasource_live', 'local_lap_analytics'),
        ]
    ));

    $settings->add(new admin_setting_configtext(
        'local_lap_analytics/api_base_url',
        get_string('settings_api_base_url', 'local_lap_analytics'),
        get_string('settings_api_base_url_desc', 'local_lap_analytics'),
        '',
        PARAM_URL
    ));

    $settings->add(new admin_setting_configtext(
        'local_lap_analytics/items_per_page',
        get_string('settings_items_per_page', 'local_lap_analytics'),
        get_string('settings_items_per_page_desc', 'local_lap_analytics'),
        '25',
        PARAM_INT
    ));
}
