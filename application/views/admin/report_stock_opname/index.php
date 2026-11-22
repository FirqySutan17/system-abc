
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<style>
/* =========================================
   STOCK OPNAME - MODERN UI
========================================= */
.stock-opname-page {
    padding-bottom: 30px;
    color: #26364a;
}

.stock-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    margin-bottom: 24px;
}

.stock-page-header h4 {
    font-size: 23px;
    font-weight: 700;
    color: #243b53;
    letter-spacing: -.5px;
    margin-bottom: 5px;
}

.stock-page-header p {
    color: #8291a5;
    font-size: 13px;
    margin: 0;
}

.btn-stock-export {
    background: #16b99a;
    color: #fff;
    border: 0;
    border-radius: 9px;
    padding: 10px 17px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(22,185,154,.16);
    transition: all .2s ease;
}

.btn-stock-export:hover {
    background: #109e83;
    color: #fff;
    transform: translateY(-1px);
}

.stock-filter-card,
.stock-table-card {
    background: #fff;
    border: 1px solid #e9eef5;
    border-radius: 14px;
    padding: 23px;
    box-shadow: 0 4px 18px rgba(36,59,83,.035);
}

.stock-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #344b65;
    margin-bottom: 19px;
    display: flex;
    align-items: center;
    gap: 9px;
}

.stock-section-title i {
    color: #4778d5;
    font-size: 17px;
}

.stock-filter-card label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #63748a;
    margin-bottom: 7px;
}

.stock-filter-card .form-control,
.stock-filter-card .form-select {
    height: 41px;
    border: 1px solid #e1e8f0;
    border-radius: 8px;
    font-size: 12px;
    color: #41546b;
    background-color: #fff;
    box-shadow: none;
    transition: all .2s ease;
}

.stock-filter-card .form-control:focus,
.stock-filter-card .form-select:focus {
    border-color: #7397e8;
    box-shadow: 0 0 0 3px rgba(71,120,213,.09);
}

.stock-filter-card .form-control::placeholder {
    color: #a6b1c0;
}

.btn-stock-reset,
.btn-stock-filter {
    height: 36px;
    border-radius: 8px;
    padding: 0 15px;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.btn-stock-reset {
    background: #f2f5f9;
    color: #63748a;
    border: 1px solid #e8edf3;
}

.btn-stock-reset:hover {
    background: #e8edf3;
    color: #344b65;
}

.btn-stock-filter {
    background: #4778d5;
    color: #fff;
    border: 1px solid #4778d5;
}

.btn-stock-filter:hover {
    background: #3566c3;
    color: #fff;
}

.stock-table-card {
    padding: 22px 23px;
}

.stock-table-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 17px;
    flex-wrap: wrap;
}

.stock-table-toolbar .stock-section-title {
    margin-bottom: 0;
}

.stock-table-toolbar label {
    font-size: 11px;
    color: #8291a5;
    margin: 0;
}

.stock-table-toolbar select {
    width: 75px;
    height: 34px;
    border: 1px solid #e1e8f0;
    border-radius: 7px;
    color: #52657c;
    font-size: 12px;
}

.stock-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    background: #f3f7fd;
    color: #667991;
    border: 1px solid #e6eef9;
    border-radius: 9px;
    padding: 12px 15px;
    font-size: 11px;
    line-height: 1.6;
    margin-bottom: 18px;
}

.stock-note i {
    color: #4778d5;
    font-size: 15px;
    margin-top: 1px;
}

.stock-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e9eef4;
    border-radius: 9px;
}

#stockOpnameTable {
    min-width: 1250px;
    width: 100%;
    margin-bottom: 0;
    border-collapse: separate;
    border-spacing: 0;
}

#stockOpnameTable thead th {
    background: #f3f6fa;
    color: #52657c;
    text-align: center;
    vertical-align: middle;
    font-size: 11px;
    font-weight: 700;
    padding: 13px 10px;
    border: 0;
    border-bottom: 1px solid #e3eaf2;
    white-space: nowrap;
}

#stockOpnameTable thead tr:first-child th {
    background: #edf2f8;
    color: #344b65;
    font-size: 10px;
    letter-spacing: .6px;
}

#stockOpnameTable thead tr:nth-child(2) th {
    background: #f7f9fc;
    font-size: 11px;
    font-weight: 600;
}

#stockOpnameTable tbody td {
    color: #64768d;
    font-size: 11px;
    padding: 13px 11px;
    vertical-align: middle;
    white-space: nowrap;
    border: 0;
    border-bottom: 1px solid #edf1f5;
    background: #fff;
}

#stockOpnameTable tbody tr:last-child td {
    border-bottom: 0;
}

#stockOpnameTable tbody tr:hover td {
    background: #f7faff;
}

#stockOpnameTable .number-cell {
    text-align: right;
    font-variant-numeric: tabular-nums;
}

#stockOpnameTable .end-cell {
    color: #315f9f;
    background: #f1f6fd;
    font-weight: 700;
}

#stockOpnameTable tbody tr:hover .end-cell {
    background: #eaf2fd;
}

.stock-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 19px;
}

.stock-pagination-info {
    color: #8998aa;
    font-size: 11px;
}

.stock-pagination .btn {
    min-width: 76px;
    height: 34px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
}

.stock-pagination .btn:disabled {
    opacity: .45;
}

#stockOpnamePageInfo {
    color: #74849a;
    font-size: 11px;
}

.stock-loading {
    opacity: .55;
    pointer-events: none;
}

.stock-table-wrapper::-webkit-scrollbar {
    height: 8px;
}

.stock-table-wrapper::-webkit-scrollbar-track {
    background: #f1f4f8;
    border-radius: 10px;
}

.stock-table-wrapper::-webkit-scrollbar-thumb {
    background: #c4cfdd;
    border-radius: 10px;
}

.stock-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #9eacbd;
}

@media (max-width: 991px) {
    .stock-filter-card,
    .stock-table-card {
        padding: 18px;
    }
}

@media (max-width: 767px) {
    .stock-page-header {
        align-items: flex-start;
    }

    .stock-page-header h4 {
        font-size: 19px;
    }

    .stock-filter-card,
    .stock-table-card {
        padding: 15px;
        border-radius: 11px;
    }

    .stock-pagination {
        align-items: flex-start;
    }
}
</style>

<div class="container-fluid stock-opname-page">

    <div class="stock-page-header">
        <div>
            <h4>Report Stock Opname</h4>
            <p>Monitor stock movement and balance by period</p>
        </div>

        <button
            type="button"
            class="btn btn-stock-export"
            id="btnExportStockOpname"
        >
            <i class="ti ti-file-excel me-1"></i>
            Export Excel
        </button>
    </div>

    <!-- FILTER -->
    <div class="stock-filter-card mb-4">
        <div class="stock-section-title">
            <i class="ti ti-filter me-1"></i>
            Filter Report
        </div>

        <div class="row g-3">

            <div class="col-lg-2 col-md-4">
                <label for="stockOpnameDateFrom">Date From</label>
                <input
                    type="date"
                    class="form-control"
                    id="stockOpnameDateFrom"
                    value="<?= date('Y-m-01'); ?>"
                >
            </div>

            <div class="col-lg-2 col-md-4">
                <label for="stockOpnameDateTo">Date To</label>
                <input
                    type="date"
                    class="form-control"
                    id="stockOpnameDateTo"
                    value="<?= date('Y-m-d'); ?>"
                >
            </div>

            <div class="col-lg-2 col-md-4">
                <label for="stockOpnamePlant">Plant</label>
                <select
                    class="form-select"
                    id="stockOpnamePlant"
                >
                    <option value="">All Plant</option>

                    <?php foreach ($plant_list as $plant): ?>
                        <option value="<?= html_escape($plant['plant']); ?>">
                            <?= html_escape($plant['plant']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label for="stockOpnameMaterial">Material</label>
                <select
                    class="form-select"
                    id="stockOpnameMaterial"
                >
                    <option value="">All Material</option>

                    <?php foreach ($material_list as $material): ?>
                        <option value="<?= html_escape($material['material']); ?>">
                            <?= html_escape($material['material']); ?>
                            -
                            <?= html_escape($material['material_name'] ?? ''); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-3 col-md-6">
                <label for="stockOpnameSearch">Search</label>
                <input
                    type="text"
                    class="form-control"
                    id="stockOpnameSearch"
                    placeholder="Search plant or material..."
                >
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <button
                type="button"
                class="btn btn-stock-reset"
                id="btnResetStockOpname"
            >
                <i class="ti ti-refresh me-1"></i>
                Reset
            </button>

            <button
                type="button"
                class="btn btn-stock-filter"
                id="btnFilterStockOpname"
            >
                <i class="ti ti-adjustments-horizontal me-1"></i>
                Apply Filter
            </button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="stock-table-card">

        <div class="stock-table-toolbar">
            <div class="stock-section-title">
                <i class="ti ti-table me-1"></i>
                Stock Movement Details
            </div>

            <div class="d-flex align-items-center gap-2">
                <label for="stockOpnameLimit">Show entries</label>

                <select
                    class="form-select form-select-sm"
                    id="stockOpnameLimit"
                >
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="200">200</option>
                </select>
            </div>
        </div>

        <div class="stock-note">
            <i class="ti ti-info-circle me-1"></i>
            Begin is the last stock balance before Date From.
            In and Out are accumulated movements during the selected period.
            End is calculated as Begin + In - Out.
        </div>

        <div class="stock-table-wrapper">
            <table
                class="table table-bordered table-hover"
                id="stockOpnameTable"
            >
                <thead>
                    <tr>
                        <th rowspan="2">No.</th>
                        <th rowspan="2">Plant</th>
                        <th rowspan="2">Material Code</th>
                        <th rowspan="2">Material Name</th>

                        <th colspan="4">QUANTITY</th>
                        <th colspan="4">BW</th>
                    </tr>

                    <tr>
                        <th>Begin</th>
                        <th>In</th>
                        <th>Out</th>
                        <th>End</th>

                        <th>Begin</th>
                        <th>In</th>
                        <th>Out</th>
                        <th>End</th>
                    </tr>
                </thead>

                <tbody id="stockOpnameTableBody">
                    <tr>
                        <td colspan="12" class="text-center py-4">
                            Loading data...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="stock-pagination">

            <div
                class="stock-pagination-info"
                id="stockOpnamePaginationInfo"
            >
                Showing 0 data
            </div>

            <div class="d-flex gap-2">
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    id="stockOpnamePrev"
                    disabled
                >
                    Previous
                </button>

                <span
                    class="small d-flex align-items-center px-2"
                    id="stockOpnamePageInfo"
                >
                    Page 1 of 1
                </span>

                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    id="stockOpnameNext"
                    disabled
                >
                    Next
                </button>
            </div>

        </div>

    </div>

</div>

<script>
$(document).ready(function() {

    let currentPage = 1;
    let totalPages = 1;
    let searchTimer = null;

    const loadUrl =
        "<?= base_url('ReportStockOpname/load_data'); ?>";

    const exportUrl =
        "<?= base_url('ReportStockOpname/export_excel'); ?>";

    function formatNumber(value) {
        return Number(value || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function renderSummary(summary) {

        $('#summaryMaterials').text(
            Number(summary.total_materials || 0).toLocaleString('id-ID')
        );

        $('#summaryBeginQty').text(formatNumber(summary.begin_qty));
        $('#summaryInQty').text(formatNumber(summary.in_qty));
        $('#summaryOutQty').text(formatNumber(summary.out_qty));
        $('#summaryEndQty').text(formatNumber(summary.end_qty));

        $('#summaryBeginBw').text(formatNumber(summary.begin_bw));
        $('#summaryInBw').text(formatNumber(summary.in_bw));
        $('#summaryOutBw').text(formatNumber(summary.out_bw));
        $('#summaryEndBw').text(formatNumber(summary.end_bw));
    }

    function renderTable(rows, page, limit) {

        let html = '';

        if (!rows || rows.length === 0) {
            html = `
                <tr>
                    <td colspan="12" class="text-center py-4 text-muted">
                        No data available
                    </td>
                </tr>
            `;

            $('#stockOpnameTableBody').html(html);
            return;
        }

        const startNumber = ((page - 1) * limit) + 1;

        rows.forEach(function(row, index) {

            html += `
                <tr>
                    <td class="text-center">${startNumber + index}</td>

                    <td>${escapeHtml(row.plant)}</td>
                    <td>${escapeHtml(row.material)}</td>
                    <td>${escapeHtml(row.material_name || '')}</td>

                    <td class="number-cell">
                        ${formatNumber(row.begin_qty)}
                    </td>

                    <td class="number-cell">
                        ${formatNumber(row.in_qty)}
                    </td>

                    <td class="number-cell">
                        ${formatNumber(row.out_qty)}
                    </td>

                    <td class="number-cell end-cell">
                        ${formatNumber(row.end_qty)}
                    </td>

                    <td class="number-cell">
                        ${formatNumber(row.begin_bw)}
                    </td>

                    <td class="number-cell">
                        ${formatNumber(row.in_bw)}
                    </td>

                    <td class="number-cell">
                        ${formatNumber(row.out_bw)}
                    </td>

                    <td class="number-cell end-cell">
                        ${formatNumber(row.end_bw)}
                    </td>
                </tr>
            `;
        });

        $('#stockOpnameTableBody').html(html);
    }

    function renderPagination(response) {

        currentPage = Number(response.page || 1);
        totalPages = Number(response.pages || 1);

        const total = Number(response.total || 0);
        const limit = Number(response.limit || 20);

        const start = total === 0
            ? 0
            : ((currentPage - 1) * limit) + 1;

        const end = Math.min(currentPage * limit, total);

        $('#stockOpnamePaginationInfo').text(
            `Showing ${start} to ${end} of ${total} entries`
        );

        $('#stockOpnamePageInfo').text(
            `Page ${currentPage} of ${totalPages}`
        );

        $('#stockOpnamePrev').prop(
            'disabled',
            currentPage <= 1
        );

        $('#stockOpnameNext').prop(
            'disabled',
            currentPage >= totalPages
        );
    }

    function loadStockOpname(page = 1) {

        const dateFrom = $('#stockOpnameDateFrom').val();
        const dateTo = $('#stockOpnameDateTo').val();

        if (!dateFrom || !dateTo) {
            alert('Please select Date From and Date To.');
            return;
        }

        if (dateFrom > dateTo) {
            alert('Date From cannot be greater than Date To.');
            return;
        }

        const limit = Number($('#stockOpnameLimit').val()) || 20;

        $('#stockOpnameTable').addClass('stock-loading');

        $.ajax({
            url: loadUrl,
            type: 'GET',
            dataType: 'JSON',

            data: {
                date_from: dateFrom,
                date_to: dateTo,
                plant: $('#stockOpnamePlant').val(),
                material: $('#stockOpnameMaterial').val(),
                search: $('#stockOpnameSearch').val(),
                page: page,
                limit: limit
            },

            success: function(response) {

                if (!response.status) {
                    alert(response.message || 'Failed to load report.');
                    return;
                }

                renderTable(
                    response.rows,
                    response.page,
                    response.limit
                );

                renderSummary(response.summary);
                renderPagination(response);
            },

            error: function(xhr) {
                console.error(xhr.responseText);

                $('#stockOpnameTableBody').html(`
                    <tr>
                        <td colspan="12" class="text-center text-danger py-4">
                            Failed to load report data.
                        </td>
                    </tr>
                `);
            },

            complete: function() {
                $('#stockOpnameTable').removeClass('stock-loading');
            }
        });
    }

    // Apply filter.
    $('#btnFilterStockOpname').on('click', function() {
        loadStockOpname(1);
    });

    // Date, Plant, Material change.
    $(
        '#stockOpnameDateFrom, ' +
        '#stockOpnameDateTo, ' +
        '#stockOpnamePlant, ' +
        '#stockOpnameMaterial'
    ).on('change', function() {
        loadStockOpname(1);
    });

    // Search with debounce.
    $('#stockOpnameSearch').on('keyup', function() {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function() {
            loadStockOpname(1);
        }, 400);
    });

    // Reset filter.
    $('#btnResetStockOpname').on('click', function() {

        $('#stockOpnameDateFrom').val('<?= date('Y-m-01'); ?>');
        $('#stockOpnameDateTo').val('<?= date('Y-m-d'); ?>');

        $('#stockOpnamePlant').val('');
        $('#stockOpnameMaterial').val('');
        $('#stockOpnameSearch').val('');

        $('#stockOpnameLimit').val('20');

        loadStockOpname(1);
    });

    // Limit change.
    $('#stockOpnameLimit').on('change', function() {
        loadStockOpname(1);
    });

    // Previous page.
    $('#stockOpnamePrev').on('click', function() {

        if (currentPage > 1) {
            loadStockOpname(currentPage - 1);
        }
    });

    // Next page.
    $('#stockOpnameNext').on('click', function() {

        if (currentPage < totalPages) {
            loadStockOpname(currentPage + 1);
        }
    });

    // Export Excel.
    $('#btnExportStockOpname').on('click', function() {

        const dateFrom = $('#stockOpnameDateFrom').val();
        const dateTo = $('#stockOpnameDateTo').val();

        if (!dateFrom || !dateTo) {
            alert('Please select Date From and Date To.');
            return;
        }

        if (dateFrom > dateTo) {
            alert('Date From cannot be greater than Date To.');
            return;
        }

        const params = $.param({
            date_from: dateFrom,
            date_to: dateTo,
            plant: $('#stockOpnamePlant').val(),
            material: $('#stockOpnameMaterial').val(),
            search: $('#stockOpnameSearch').val()
        });

        window.location.href = exportUrl + '?' + params;
    });

    // Initial load.
    loadStockOpname(1);

});
</script>
