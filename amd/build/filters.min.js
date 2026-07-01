define(['local_lap_analytics/utils', 'core/notification'], function(Utils, Notification) {

    var config      = {};
    var onApply     = null;
    var filterCache = {};

    function init(cfg, applyCallback) {
        config  = cfg || {};
        onApply = applyCallback;

        document.querySelectorAll('.lap-quick-date').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.lap-quick-date').forEach(function(b) {
                    b.classList.remove('is-active');
                });
                btn.classList.add('is-active');
                Utils.setQuickDate(btn.getAttribute('data-preset'));
            });
        });

        document.querySelectorAll('.lap-autocomplete-input').forEach(function(input) {
            var filterKey = input.getAttribute('data-filter');
            var dropdown  = input.closest('.lap-autocomplete-wrapper')
                             ? input.closest('.lap-autocomplete-wrapper').querySelector('.lap-autocomplete-dropdown')
                             : null;

            if (!dropdown) {
                return;
            }

            input.addEventListener('input', Utils.debounce(function() {
                fetchAndShowAutocomplete(filterKey, input.value, input, dropdown);
            }, 300));

            input.addEventListener('focus', function() {
                if (input.value.length === 0) {
                    fetchAndShowAutocomplete(filterKey, '', input, dropdown);
                }
            });

            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('is-open');
                }
            });
        });

        document.querySelectorAll('.lap-multiselect').forEach(function(ms) {
            var trigger  = ms.querySelector('.lap-multiselect__trigger');
            var panel    = ms.querySelector('.lap-multiselect__panel');
            var filterKey = ms.getAttribute('data-filter');

            if (!trigger || !panel) {
                return;
            }

            ms.setAttribute('data-placeholder', trigger.querySelector('.lap-multiselect__placeholder').textContent);

            trigger.addEventListener('click', function() {
                var isOpen = ms.classList.toggle('is-open');
                if (isOpen && panel.children.length === 0) {
                    populateMultiselect(filterKey, ms, panel);
                }
            });

            trigger.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    trigger.click();
                }
            });

            document.addEventListener('click', function(e) {
                if (!ms.contains(e.target)) {
                    ms.classList.remove('is-open');
                }
            });
        });

        var applyBtn = document.getElementById('lap-filter-apply');
        var resetBtn = document.getElementById('lap-filter-reset');

        if (applyBtn) {
            applyBtn.addEventListener('click', function() {
                if (typeof onApply === 'function') {
                    onApply();
                }
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                Utils.resetFilters();
                document.querySelectorAll('.lap-quick-date').forEach(function(b) {
                    b.classList.remove('is-active');
                });
                if (typeof onApply === 'function') {
                    onApply();
                }
            });
        }
    }

    function fetchAndShowAutocomplete(filterKey, query, input, dropdown) {
        var cacheKey = filterKey + ':' + query;
        if (filterCache[cacheKey]) {
            renderAutocompleteDropdown(filterCache[cacheKey][filterKey] || [], input, dropdown);
            return;
        }

        Utils.callAjax('local_lap_analytics_get_filter_options', {tab: 'overview'})
            .then(function(options) {
                filterCache[cacheKey] = options;
                var list = options[filterKey] || [];
                if (query) {
                    var q = query.toLowerCase();
                    list = list.filter(function(o) {
                        return o.label.toLowerCase().indexOf(q) !== -1;
                    });
                }
                renderAutocompleteDropdown(list, input, dropdown);
            })
            .catch(function(err) {
                Notification.exception(err);
            });
    }

    function renderAutocompleteDropdown(items, input, dropdown) {
        dropdown.innerHTML = '';
        if (items.length === 0) {
            dropdown.classList.remove('is-open');
            return;
        }
        items.forEach(function(item) {
            var opt = document.createElement('div');
            opt.className = 'lap-ac-option';
            opt.setAttribute('role', 'option');
            opt.setAttribute('data-value', item.value);
            opt.textContent = item.label;
            opt.addEventListener('mousedown', function(e) {
                e.preventDefault();
                input.value = item.label;
                input.setAttribute('data-selected-value', item.value);
                dropdown.classList.remove('is-open');
            });
            dropdown.appendChild(opt);
        });
        dropdown.classList.add('is-open');
    }

    function populateMultiselect(filterKey, ms, panel) {
        Utils.callAjax('local_lap_analytics_get_filter_options', {tab: 'overview'})
            .then(function(options) {
                var items = options[filterKey] || [];
                panel.innerHTML = '';
                items.forEach(function(item) {
                    var opt = document.createElement('div');
                    opt.className = 'lap-ms-option';
                    opt.setAttribute('role', 'option');
                    opt.setAttribute('aria-selected', 'false');
                    opt.setAttribute('data-value', item.value);
                    opt.textContent = item.label;
                    opt.addEventListener('click', function() {
                        opt.classList.toggle('is-selected');
                        opt.setAttribute('aria-selected', opt.classList.contains('is-selected') ? 'true' : 'false');
                        updateMultiselectLabel(ms);
                    });
                    panel.appendChild(opt);
                });
            })
            .catch(function(err) {
                Notification.exception(err);
            });
    }

    function updateMultiselectLabel(ms) {
        var selected   = ms.querySelectorAll('.lap-ms-option.is-selected');
        var placeholder = ms.querySelector('.lap-multiselect__placeholder');
        if (!placeholder) {
            return;
        }
        if (selected.length === 0) {
            placeholder.textContent = ms.getAttribute('data-placeholder') || 'Select...';
        } else if (selected.length === 1) {
            placeholder.textContent = selected[0].textContent;
        } else {
            placeholder.textContent = selected.length + ' selected';
        }
    }

    return {
        init: init
    };
});
