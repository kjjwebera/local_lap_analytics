define(['local_lap_analytics/utils', 'core/templates', 'core/notification'], function(Utils, Templates, Notification) {

    var tableInstances = {};
    var currentFilters = {};

    function load(tabKey, filtersJson, config) {
        currentFilters[tabKey] = filtersJson;

        var perpage = (config && config.itemsperpage) ? config.itemsperpage : 25;
        var wrapper = document.getElementById('lap-dt-wrapper-' + tabKey);

        if (!wrapper) {
            return;
        }

        Utils.setState(wrapper, Utils.STATES.LOADING);

        Utils.callAjax('local_lap_analytics_get_report_data', {
            tab:     tabKey,
            filters: filtersJson,
            page:    0,
            perpage: 1,
            search:  '',
        }).then(function(result) {
            if (!result || !result.columns || result.columns.length === 0) {
                Utils.setState(wrapper, Utils.STATES.EMPTY);
                return;
            }

            var ctx = {
                tab:     tabKey,
                columns: result.columns,
                can_export: !!(config && config.can_export),
            };

            Templates.renderForPromise('local_lap_analytics/datatable', ctx)
                .then(function(rendered) {
                    Utils.setState(wrapper, Utils.STATES.SUCCESS, rendered.html);
                    initDataTable(tabKey, filtersJson, perpage, result.columns);
                })
                .catch(function(err) {
                    Utils.setState(wrapper, Utils.STATES.ERROR, function() {
                        load(tabKey, filtersJson, config);
                    });
                    Notification.exception(err);
                });
        }).catch(function(err) {
            Utils.setState(wrapper, Utils.STATES.ERROR, function() {
                load(tabKey, filtersJson, config);
            });
            Notification.exception(err);
        });
    }

    function initDataTable(tabKey, filtersJson, perpage, columns) {
        if (typeof window.$ === 'undefined' || typeof window.$.fn.DataTable === 'undefined') {
            return;
        }

        var tableId = '#lap-dt-' + tabKey;

        if (tableInstances[tabKey]) {
            tableInstances[tabKey].destroy();
            delete tableInstances[tabKey];
        }

        var colDefs = columns.map(function(colName, idx) {
            return {
                title:          colName,
                data:           idx,
                defaultContent: '',
            };
        });

        var dt = window.$(tableId).DataTable({
            serverSide:   true,
            searching:    false,   // handled by our own search input
            lengthChange: false,   // handled by our own select
            pageLength:   perpage,
            processing:   true,
            order:        [[0, 'asc']],
            columns:      colDefs,
            language: {
                emptyTable:     window.LapStrings ? window.LapStrings.no_data  : 'No records found.',
                zeroRecords:    window.LapStrings ? window.LapStrings.no_data  : 'No records found.',
                loadingRecords: window.LapStrings ? window.LapStrings.loading  : 'Loading...',
                processing:     'Processing...',
                info:           'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty:      'Showing 0 to 0 of 0 entries',
                paginate: { first: 'First', last: 'Last', next: 'Next', previous: 'Previous' },
            },
            ajax: function(dtData, callback) {
                var page    = dtData.start / dtData.length;
                var sortCol = dtData.order && dtData.order.length > 0 ? dtData.order[0].column : 0;
                var sortDir = dtData.order && dtData.order.length > 0 ? dtData.order[0].dir    : 'asc';
                var colKey  = (columns && columns[sortCol]) ? columns[sortCol].toLowerCase().replace(/\s+/g, '_') : '';

                Utils.callAjax('local_lap_analytics_get_report_data', {
                    tab:       tabKey,
                    filters:   currentFilters[tabKey] || '{}',
                    page:      page,
                    perpage:   dtData.length,
                    sort:      colKey,
                    direction: sortDir,
                    search:    '',
                }).then(function(resp) {
                    callback({
                        draw:            dtData.draw,
                        recordsTotal:    resp.total,
                        recordsFiltered: resp.total,
                        data:            resp.rows,
                    });
                }).catch(function(err) {
                    Notification.exception(err);
                    callback({draw: dtData.draw, recordsTotal: 0, recordsFiltered: 0, data: []});
                });
            },
            // Hide built-in length; show info and pagination only
            dom: 'rtip',
        });

        tableInstances[tabKey] = dt;

        // Wire up our custom search input
        var searchInput = document.getElementById('lap-dt-search-' + tabKey);
        if (searchInput) {
            searchInput.addEventListener('input', Utils.debounce(function() {
                dt.search(searchInput.value).draw();
            }, 400));
        }

        // Wire up our custom length select
        var lenSelect = document.getElementById('lap-dt-length-' + tabKey);
        if (lenSelect) {
            // Set initial value to match config
            lenSelect.value = String(perpage);
            lenSelect.addEventListener('change', function() {
                dt.page.len(parseInt(lenSelect.value, 10)).draw();
            });
        }
    }

    function reload(tabKey) {
        if (tableInstances[tabKey]) {
            tableInstances[tabKey].draw();
        }
    }

    return {
        load:   load,
        reload: reload,
    };
});
