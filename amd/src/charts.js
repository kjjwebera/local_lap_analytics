define([], function() {

    var PALETTE = [
        '#4f46e5', '#7c3aed', '#2563eb', '#0891b2',
        '#059669', '#65a30d', '#ca8a04', '#dc2626',
        '#db2777', '#9333ea'
    ];

    function render(chartDef) {
        var canvas  = document.getElementById('lap-chart-' + chartDef.id);
        var Chart   = window.Chart;
        if (!canvas || !Chart) {
            return null;
        }

        var datasets = chartDef.datasets.map(function(ds, idx) {
            var color = ds.color;

            // color may arrive as a JSON-encoded string when the external API
            // serialises a PHP array via json_encode() — decode it back.
            if (typeof color === 'string' && color.charAt(0) === '[') {
                try { color = JSON.parse(color); } catch (e) { /* keep as string */ }
            }

            if (Array.isArray(color)) {
                return buildDataset(chartDef.type, ds, color);
            }

            var single = color || PALETTE[idx % PALETTE.length];
            return buildDataset(chartDef.type, ds, single);
        });


        var config = {
            type: chartDef.type,
            data: {
                labels:   chartDef.labels,
                datasets: datasets,
            },
            options: buildOptions(chartDef.type, chartDef.title),
        };

        return new Chart(canvas, config);
    }

    function buildDataset(type, ds, color) {
        var base = {
            label: ds.label,
            data:  ds.data.map(Number),
        };

        if (type === 'line' || type === 'area') {
            base.borderColor     = color;
            base.backgroundColor = hexToRgba(color, type === 'area' ? 0.25 : 0.1);
            base.borderWidth     = 2.5;
            base.pointRadius     = 4;
            base.pointHoverRadius = 6;
            base.tension         = 0.4;
            base.fill            = type === 'area';
        } else if (type === 'bar') {
            if (Array.isArray(color)) {
                base.backgroundColor = color;
                base.borderColor     = color;
            } else {
                base.backgroundColor = hexToRgba(color, 0.8);
                base.borderColor     = color;
            }
            base.borderWidth = 0;
            base.borderRadius = 4;
        } else if (type === 'pie' || type === 'doughnut') {
            base.backgroundColor = Array.isArray(color) ? color : PALETTE;
            base.borderWidth     = 2;
            base.borderColor     = '#fff';
        }

        return base;
    }

    function buildOptions(type, title) {
        var opts = {
            responsive:          true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: (type === 'pie' || type === 'doughnut') ? 'right' : 'top',
                    labels: {
                        padding:  16,
                        font:     {size: 12},
                        usePointStyle: true,
                    },
                },
                title: {
                    display: !!title,
                    text:    title,
                    padding: {bottom: 12},
                    font:    {size: 14, weight: '600'},
                    color:   '#1e293b',
                },
                tooltip: {
                    backgroundColor: 'rgba(15,23,42,0.85)',
                    padding:         10,
                    cornerRadius:    6,
                    titleFont:       {size: 12},
                    bodyFont:        {size: 12},
                },
            },
        };

        if (type === 'bar' || type === 'line' || type === 'area') {
            opts.scales = {
                x: {
                    grid:  {display: false},
                    ticks: {font: {size: 11}, color: '#64748b'},
                },
                y: {
                    grid:  {color: 'rgba(226,232,240,0.6)'},
                    ticks: {font: {size: 11}, color: '#64748b'},
                    beginAtZero: true,
                },
            };
        }

        return opts;
    }

    function hexToRgba(hex, alpha) {
        var result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        if (!result) {
            return hex;
        }
        return 'rgba(' + parseInt(result[1], 16) + ','
            + parseInt(result[2], 16) + ','
            + parseInt(result[3], 16) + ',' + alpha + ')';
    }

    return {
        render: render,
    };
});
