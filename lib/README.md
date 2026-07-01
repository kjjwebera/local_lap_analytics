# Vendor Libraries

Place the following files in this directory before using the plugin.

## Required Files

### Chart.js 4.x

Download from:
https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js

Save as:
local/lap_analytics/lib/chartjs/chart.min.js

### DataTables 1.13.x

JavaScript — download from:
https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js

Save as:
local/lap_analytics/lib/dataTables/datatables.min.js

CSS — download from:
https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css

Save as:
local/lap_analytics/lib/dataTables/datatables.min.css

## Notes

- DataTables requires jQuery which is already bundled in Moodle core.
- Chart.js 4.x is self-contained and requires no additional dependencies.
- Do not commit vendor files to version control. Add lib/ to .gitignore.

See DEVELOPER.md for full setup instructions.
