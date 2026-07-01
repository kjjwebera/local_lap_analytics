define(['local_lap_analytics/utils'], function(Utils) {

    var config    = {};
    var activeTab = 'overview';

    function init(cfg) {
        config = cfg || {};
    }

    function setActiveTab(tabKey) {
        activeTab = tabKey;
    }

    function getExportUrl(type) {
        var filters = Utils.getFilterValues();
        var url     = config.exporturl || '';
        var params  = new URLSearchParams({
            type:    type,
            tab:     activeTab,
            filters: JSON.stringify(filters),
            sesskey: config.sesskey || '',
        });
        return url + '?' + params.toString();
    }

    document.addEventListener('click', function(e) {
        var btn = e.target.closest('[data-export-type]');
        if (!btn) {
            return;
        }
        var type = btn.getAttribute('data-export-type');
        if (!type || !config.exporturl) {
            return;
        }
        if (type === 'pdf') {
            window.open(getExportUrl(type), '_blank');
        } else {
            var link     = document.createElement('a');
            link.href    = getExportUrl(type);
            link.download = '';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    });

    return {
        init:         init,
        setActiveTab: setActiveTab,
    };
});
