define(['core/ajax', 'core/notification'], function (Ajax, Notification) {

    // LapConfig is populated by analytics.js init() and stores the wsprefix
    // that routes callAjax() to the correct plugin's WS functions.
    window.LapConfig = window.LapConfig || {};

    var STATES = { LOADING: 'loading', SUCCESS: 'success', EMPTY: 'empty', ERROR: 'error', IDLE: 'idle' };

    function setState(container, state, content) {
        if (!container) {
            return;
        }
        container.setAttribute('data-state', state);
        container.innerHTML = '';

        if (state === STATES.LOADING) {
            var wrapper = document.createElement('div');
            wrapper.className = 'lap-state-loading';
            wrapper.innerHTML = '<div class="lap-spinner" aria-label="Loading" role="status"></div>'
                + '<span class="lap-state-text">' + (window.LapStrings ? window.LapStrings.loading : 'Loading...') + '</span>';
            container.appendChild(wrapper);
            return;
        }

        if (state === STATES.EMPTY) {
            var emptyDiv = document.createElement('div');
            emptyDiv.className = 'lap-state-empty';
            emptyDiv.innerHTML = '<span class="lap-state-icon" aria-hidden="true">📭</span>'
                + '<span class="lap-state-text">' + (window.LapStrings ? window.LapStrings.empty : 'No data available.') + '</span>';
            container.appendChild(emptyDiv);
            return;
        }

        if (state === STATES.ERROR) {
            var errorDiv = document.createElement('div');
            errorDiv.className = 'lap-state-error';
            errorDiv.innerHTML = '<span class="lap-state-icon" aria-hidden="true">⚠️</span>'
                + '<span class="lap-state-text">' + (window.LapStrings ? window.LapStrings.error : 'An error occurred.') + '</span>'
                + '<button class="lap-btn lap-btn--secondary lap-retry-btn" type="button">'
                + (window.LapStrings ? window.LapStrings.retry : 'Retry') + '</button>';
            if (content && typeof content === 'function') {
                errorDiv.querySelector('.lap-retry-btn').addEventListener('click', content);
            }
            container.appendChild(errorDiv);
            return;
        }

        if (state === STATES.SUCCESS && content) {
            if (typeof content === 'string') {
                container.innerHTML = content;
            } else if (content instanceof HTMLElement) {
                container.appendChild(content);
            }
        }
    }

    function callAjax(methodsuffix, args) {
        // Use wsprefix if set by the hosting plugin (e.g. 'report_anuai_analytics'),
        // otherwise fall back to the framework prefix 'local_lap_analytics'.
        var prefix = (window.LapConfig && window.LapConfig.wsprefix)
            ? window.LapConfig.wsprefix
            : 'local_lap_analytics';
        var methodname = prefix + '_' + methodsuffix;
        return Ajax.call([{ methodname: methodname, args: args }])[0];
    }

    function debounce(fn, delay) {
        var timer = null;
        return function () {
            var ctx = this;
            var args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () {
                fn.apply(ctx, args);
            }, delay);
        };
    }

    function getFilterValues() {
        var values = {};
        var dateFrom = document.getElementById('lap-filter-from');
        var dateTo = document.getElementById('lap-filter-to');
        if (dateFrom) {
            values.date_from = dateFrom.value;
        }
        if (dateTo) {
            values.date_to = dateTo.value;
        }

        document.querySelectorAll('.lap-autocomplete-input').forEach(function (el) {
            var filterKey = el.getAttribute('data-filter');
            var hiddenVal = el.getAttribute('data-selected-value');
            if (filterKey && hiddenVal && el.value.trim() !== '') {
                values[filterKey] = hiddenVal;
            } else if (hiddenVal && el.value.trim() === '') {
                el.removeAttribute('data-selected-value');
            }
        });

        document.querySelectorAll('.lap-multiselect').forEach(function (ms) {
            var filterKey = ms.getAttribute('data-filter');
            if (!filterKey) {
                return;
            }
            var selected = [];
            ms.querySelectorAll('.lap-ms-option.is-selected').forEach(function (opt) {
                selected.push(opt.getAttribute('data-value'));
            });
            if (selected.length > 0) {
                values[filterKey] = selected;
            }
        });

        return values;
    }

    function resetFilters() {
        var dateFrom = document.getElementById('lap-filter-from');
        var dateTo = document.getElementById('lap-filter-to');
        if (dateFrom) {
            dateFrom.value = '';
        }
        if (dateTo) {
            dateTo.value = '';
        }

        document.querySelectorAll('.lap-autocomplete-input').forEach(function (el) {
            el.value = '';
            el.removeAttribute('data-selected-value');
        });

        document.querySelectorAll('.lap-ms-option.is-selected').forEach(function (opt) {
            opt.classList.remove('is-selected');
            opt.setAttribute('aria-selected', 'false');
        });

        document.querySelectorAll('.lap-multiselect__placeholder').forEach(function (ph) {
            var ms = ph.closest('.lap-multiselect');
            if (ms) {
                ph.textContent = ms.getAttribute('data-placeholder') || 'Select...';
            }
        });
    }

    return {
        STATES: STATES,
        setState: setState,
        callAjax: callAjax,
        debounce: debounce,
        getFilterValues: getFilterValues,
        resetFilters: resetFilters,
    };
});
