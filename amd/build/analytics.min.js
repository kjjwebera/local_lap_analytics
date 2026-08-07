define([
    'local_lap_analytics/utils',
    'local_lap_analytics/filters',
    'local_lap_analytics/charts',
    'local_lap_analytics/datatable',
    'local_lap_analytics/export',
    'core/templates',
    'core/notification'
], function(Utils, Filters, Charts, DataTable, Export, Templates, Notification) {

    var config          = {};
    var activeTab       = 'overview';
    var chartInstances  = {};
    var hasAppliedFilters = false; // guards against tab-switch auto-load before user applies filters

    // ---------------------------------------------------------------------------
    // Dynamic library loader — loads Chart.js and DataTables via a <script> tag
    // but temporarily sets window.define = undefined first so their UMD wrapper
    // doesn't call define() and cause a RequireJS "Mismatched anonymous define"
    // error. After both scripts are loaded, define is restored.
    // ---------------------------------------------------------------------------
    function loadLibraries(chartjsUrl, dtjsUrl) {
        return new Promise(function(resolve, reject) {
            var deps = [];
            // Remove the ?... query string if present, as requirejs appends .js
            var chartMod = chartjsUrl ? chartjsUrl.split('?')[0] : null;
            var dtMod    = dtjsUrl ? dtjsUrl.split('?')[0] : null;

            if (chartMod) { deps.push(chartMod); }
            if (dtMod)    { deps.push(dtMod); }

            if (deps.length === 0) {
                resolve();
                return;
            }

            // Also require Moodle's jquery so we can expose it for DataTables
            deps.push('jquery');

            require(deps, function() {
                var args = Array.prototype.slice.call(arguments);
                var $ = args[deps.length - 1]; // jquery is always last

                // The Chart.js module export is whatever was returned for chartMod
                if (chartMod) {
                    var chartExport = args[deps.indexOf(chartMod)];
                    if (chartExport) {
                        window.Chart = chartExport;
                    }
                }

                if ($) {
                    window.$ = window.jQuery = $;
                }

                resolve();
            }, function(err) {
                reject(err);
            });
        });
    }

    // ---------------------------------------------------------------------------
    // Public entry point called by Moodle js_call_amd
    // ---------------------------------------------------------------------------
    function init(cfg) {
        config = cfg || {};

        if (config.strings) {
            window.LapStrings = config.strings;
        }

        // Store wsprefix in window.LapConfig so utils.js callAjax() routes
        // to the correct plugin's WS functions (e.g. report_anuai_analytics_*).
        window.LapConfig = window.LapConfig || {};
        window.LapConfig.wsprefix = config.wsprefix || 'local_lap_analytics';

        loadLibraries(config.chartjsurl, config.dtjsurl).then(function() {
            _bootstrap();
        });
    }

    function _bootstrap() {
        Filters.init(config, function() {
            // Reveal the report body the first time the user applies filters.
            hasAppliedFilters = true;
            var tabBar = document.querySelector('.lap-tab-bar-wrap');
            var panels = document.querySelector('.lap-panels');
            if (tabBar) { tabBar.style.display = ''; }
            if (panels) { panels.style.display  = ''; }

            document.querySelectorAll('.lap-panel').forEach(function(p) {
                p.setAttribute('data-loaded', 'false');
            });

            loadTabData(activeTab, true);
        });

        Export.init(config);

        document.querySelectorAll('.lap-tab-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                switchTab(btn.getAttribute('data-tab'));
            });

            btn.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    btn.click();
                }
            });
        });

        var firstTab = document.querySelector('.lap-tab-btn.is-active');
        if (firstTab) {
            activeTab = firstTab.getAttribute('data-tab');
        }

        Export.setActiveTab(activeTab);
        // Data loads only when the user clicks "Apply Filters" — no auto-load on page open.
        // Hide the tab bar and panel content until filters are applied.
        var tabBar = document.querySelector('.lap-tab-bar-wrap');
        var panels = document.querySelector('.lap-panels');
        if (tabBar) { tabBar.style.display = 'none'; }
        if (panels) { panels.style.display  = 'none'; }

        // Bug fix: prevent future end dates — the browser date-picker cannot go beyond today.
        var today = new Date().toISOString().split('T')[0];
        var endDateInput = document.getElementById('lap-filter-to');
        if (endDateInput) {
            endDateInput.setAttribute('max', today);
        }
    }

    // ---------------------------------------------------------------------------
    // Tab management
    // ---------------------------------------------------------------------------
    function switchTab(tabKey) {
        if (tabKey === activeTab) {
            return;
        }

        document.querySelectorAll('.lap-tab-btn').forEach(function(btn) {
            var isActive = btn.getAttribute('data-tab') === tabKey;
            btn.classList.toggle('is-active', isActive);
            btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
        });

        document.querySelectorAll('.lap-panel').forEach(function(panel) {
            var isActive = panel.getAttribute('data-tab') === tabKey;
            panel.classList.toggle('lap-panel--hidden', !isActive);
        });

        activeTab = tabKey;

        var panel = document.querySelector('.lap-panel[data-tab="' + tabKey + '"]');
        // Only auto-load on tab switch if the user has already applied filters at least once.
        if (hasAppliedFilters && panel && panel.getAttribute('data-loaded') === 'false') {
            loadTabData(tabKey, false);
        }

        Export.setActiveTab(tabKey);
    }

    // ---------------------------------------------------------------------------
    // Data loading
    // ---------------------------------------------------------------------------
    function loadTabData(tabKey, forceReload) {
        var panel = document.querySelector('.lap-panel[data-tab="' + tabKey + '"]');
        if (!panel) {
            return;
        }

        if (!forceReload && panel.getAttribute('data-loaded') === 'true') {
            return;
        }

        var filters     = Utils.getFilterValues();
        var filtersJson = JSON.stringify(filters);

        loadKpi(tabKey, filtersJson);
        loadCharts(tabKey, filtersJson);
        DataTable.load(tabKey, filtersJson, config);

        panel.setAttribute('data-loaded', 'true');
    }

    function loadKpi(tabKey, filtersJson) {
        var container = document.getElementById('lap-kpi-' + tabKey);
        if (!container) {
            return;
        }
        Utils.setState(container, Utils.STATES.LOADING);

        Utils.callAjax('get_kpi_data', {
            tab:     tabKey,
            filters: filtersJson
        }).then(function(cards) {
            if (!cards || cards.length === 0) {
                Utils.setState(container, Utils.STATES.EMPTY);
                return;
            }

            var enriched = cards.map(function(c) {
                c.is_up      = (c.trend === 'up');
                c.is_down    = (c.trend === 'down');
                // Icon selector booleans — matched by card id
                // Existing mock tab cards:
                c.isconv     = (c.id === 'total_conversations');
                c.issess     = (c.id === 'total_sessions');
                c.isdur      = (c.id === 'avg_session_duration');
                c.isconv_per = (c.id === 'avg_conv_per_session');
                c.iswconv    = (c.id === 'weekly_conversations');
                c.iswsess    = (c.id === 'weekly_sessions');
                // Conversation Analysis (live) tab cards:
                if (c.id === 'total_module_conversations') { c.isconv = true; }
                if (c.id === 'avg_weekly_sitewide')        { c.iswconv = true; }
                if (c.id === 'avg_weekly_module')          { c.iswsess = true; }
                return c;
            });

            Templates.renderForPromise('local_lap_analytics/cards', {cards: enriched})
                .then(function(result) {
                    Utils.setState(container, Utils.STATES.SUCCESS, result.html);
                })
                .catch(function(err) {
                    Utils.setState(container, Utils.STATES.ERROR, function() {
                        loadKpi(tabKey, filtersJson);
                    });
                    Notification.exception(err);
                });

        }).catch(function(err) {
            Utils.setState(container, Utils.STATES.ERROR, function() {
                loadKpi(tabKey, filtersJson);
            });
            Notification.exception(err);
        });
    }

    function loadCharts(tabKey, filtersJson) {
        var container = document.getElementById('lap-charts-' + tabKey);
        if (!container) {
            return;
        }
        Utils.setState(container, Utils.STATES.LOADING);

        Utils.callAjax('get_chart_data', {
            tab:     tabKey,
            filters: filtersJson
        }).then(function(chartDataList) {
            if (!chartDataList || chartDataList.length === 0) {
                Utils.setState(container, Utils.STATES.EMPTY);
                return;
            }

            Templates.renderForPromise('local_lap_analytics/charts', {charts: chartDataList})
                .then(function(result) {
                    Utils.setState(container, Utils.STATES.SUCCESS, result.html);

                    if (chartInstances[tabKey]) {
                        chartInstances[tabKey].forEach(function(c) { c.destroy(); });
                    }
                    chartInstances[tabKey] = [];

                    chartDataList.forEach(function(chartDef) {
                        var instance = Charts.render(chartDef);
                        if (instance) {
                            chartInstances[tabKey].push(instance);
                        }
                    });
                })
                .catch(function(err) {
                    Utils.setState(container, Utils.STATES.ERROR, function() {
                        loadCharts(tabKey, filtersJson);
                    });
                    Notification.exception(err);
                });

        }).catch(function(err) {
            Utils.setState(container, Utils.STATES.ERROR, function() {
                loadCharts(tabKey, filtersJson);
            });
            Notification.exception(err);
        });
    }

    return {
        init: init
    };
});
