<?php
defined('MOODLE_INTERNAL') || die();

// local_lap_analytics is a shared UI framework plugin (templates, JS, CSS).
// It has no standalone user-facing page — the navigation hook is intentionally empty
// so it does NOT appear in the sidebar, but the function must exist for Moodle core.
function local_lap_analytics_extend_navigation(global_navigation $nav) {
    // Deliberately empty — suppresses sidebar entry.
}
