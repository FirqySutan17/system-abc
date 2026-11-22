
<div class="container-fluid closing-report-page">

    <div class="closing-report-card">

        <!-- =====================================================
             PAGE HEADER
        ====================================================== -->
        <div class="closing-report-header">

            <div class="closing-report-title-wrapper">

                <div class="closing-report-eyebrow">
                    INVENTORY MANAGEMENT
                    <span>/</span>
                    CLOSING
                </div>

                <h4>Inventory Price Closing</h4>

                <p>
                    Review monthly inventory valuation and stock movements.
                </p>

            </div>

            <button
                type="button"
                class="btn btn-success btn-export-modern"
                id="btnExportInventoryExcel">

                <i class="ti ti-file-spreadsheet me-2"></i>
                Export Excel

            </button>

        </div>


        <!-- =====================================================
             FILTER PANEL
        ====================================================== -->
        <div class="closing-filter-panel">

            <div class="closing-filter-heading">

                <div class="closing-filter-title">
                    <span class="closing-filter-icon">
                        <i class="ti ti-adjustments-horizontal"></i>
                    </span>

                    <div>
                        <h6>Report Filters</h6>

                        <small>
                            Filter your inventory closing data
                        </small>
                    </div>
                </div>

                <span class="filter-required-label">
                    Optional filters
                </span>

            </div>


            <div class="row g-3 align-items-end">

                <!-- PERIOD FROM -->
                <div class="col-xl-2 col-md-3 col-sm-6">

                    <label class="form-label">
                        Period From
                    </label>

                    <input
                        type="month"
                        id="inventoryPeriodFrom"
                        class="form-control"
                        value="2026-10">

                </div>


                <!-- PERIOD TO -->
                <div class="col-xl-2 col-md-3 col-sm-6">

                    <label class="form-label">
                        Period To
                    </label>

                    <input
                        type="month"
                        id="inventoryPeriodTo"
                        class="form-control"
                        value="<?= date('Y-m'); ?>">

                </div>


                <!-- MATERIAL -->
                <div class="col-xl-3 col-md-6">

                    <label class="form-label">
                        Material
                    </label>

                    <select
                        id="inventoryMaterial"
                        class="form-select">

                        <option value="">
                            All Materials
                        </option>

                        <?php foreach ($materials as $material): ?>

                            <option
                                value="<?= html_escape($material->MATERIAL); ?>">

                                <?= html_escape($material->MATERIAL); ?>
                                -
                                <?= html_escape($material->MATERIAL_NAME); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- SEARCH -->
                <div class="col-xl-3 col-md-6">

                    <label class="form-label">
                        Search
                    </label>

                    <div class="closing-search-wrapper">

                        <i class="ti ti-search"></i>

                        <input
                            type="text"
                            id="inventorySearch"
                            class="form-control"
                            placeholder="Search period or material...">

                    </div>

                </div>


                <!-- RESET -->
                <div class="col-xl-2 col-md-6">

                    <button
                        type="button"
                        class="btn btn-light w-100 closing-reset-button"
                        id="btnResetInventoryFilter">

                        <i class="ti ti-refresh me-1"></i>
                        Reset Filter

                    </button>

                </div>

            </div>

        </div>


        <!-- =====================================================
             TABLE SECTION HEADER
        ====================================================== -->
        <div class="closing-table-heading">

            <div>

                <div class="closing-table-title">
                    <i class="ti ti-report-analytics"></i>

                    <h6>Closing Details</h6>
                </div>

                <p>
                    Inventory movement and valuation by material.
                </p>

            </div>


            <div
                id="inventoryPriceReportInfo"
                class="closing-record-count">

                <i class="ti ti-database me-1"></i>
                Loading...

            </div>

        </div>


        <!-- =====================================================
             REPORT TABLE
        ====================================================== -->
        <div id="inventoryPriceResult">

            <div class="closing-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading inventory closing data...
                </span>

            </div>

        </div>


        <!-- =====================================================
             PAGINATION
        ====================================================== -->
        <div class="closing-pagination">

            <div class="closing-pagination-info">
                Inventory closing records
            </div>

            <div id="inventoryPriceReportPagination"></div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   MAIN CONTAINER
========================================================= */

.closing-report-page {
    padding: 8px 4px 24px;
}

.closing-report-card {
    width: 100%;
    background: #ffffff;
    border: 1px solid #e8edf4;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 5px 24px rgba(15, 23, 42, 0.035);
}


/* =========================================================
   PAGE HEADER
========================================================= */

.closing-report-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.closing-report-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.1px;
    color: #64748b;
    margin-bottom: 8px;
}

.closing-report-eyebrow span {
    color: #cbd5e1;
}

.closing-report-header h4 {
    font-size: 23px;
    font-weight: 700;
    color: #172b4d;
    margin: 0;
    letter-spacing: -0.4px;
}

.closing-report-header p {
    color: #8793a5;
    font-size: 12px;
    margin: 7px 0 0;
}


/* =========================================================
   EXPORT BUTTON
========================================================= */

.btn-export-modern {
    height: 42px;
    padding: 0 19px;
    border-radius: 9px;
    background: #059669;
    border: none;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    box-shadow: 0 3px 8px rgba(5, 150, 105, .16);
    transition: all .2s ease;
}

.btn-export-modern:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(5, 150, 105, .2);
}


/* =========================================================
   FILTER PANEL
========================================================= */

.closing-filter-panel {
    background: #f8fafc;
    border: 1px solid #edf1f6;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 29px;
}

.closing-filter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 19px;
}

.closing-filter-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.closing-filter-icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eaf1ff;
    color: #2563eb;
    border-radius: 9px;
    font-size: 17px;
}

.closing-filter-title h6 {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    margin: 0;
}

.closing-filter-title small {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 3px;
}

.filter-required-label {
    font-size: 10px;
    color: #94a3b8;
}


/* =========================================================
   FILTER INPUTS
========================================================= */

.closing-filter-panel .form-label {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 7px;
}

.closing-filter-panel .form-control,
.closing-filter-panel .form-select {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background-color: #ffffff;
    color: #334155;
    font-size: 12px;
    box-shadow: none;
}

.closing-filter-panel .form-control::placeholder {
    color: #a0aabc;
}

.closing-filter-panel .form-control:focus,
.closing-filter-panel .form-select:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .09);
}


/* =========================================================
   SEARCH
========================================================= */

.closing-search-wrapper {
    position: relative;
}

.closing-search-wrapper > i {
    position: absolute;
    left: 12px;
    top: 12px;
    color: #94a3b8;
    font-size: 16px;
    z-index: 2;
}

.closing-search-wrapper input {
    padding-left: 36px;
}


/* =========================================================
   RESET BUTTON
========================================================= */

.closing-reset-button {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    background: #ffffff;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.closing-reset-button:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
}


/* =========================================================
   TABLE SECTION HEADER
========================================================= */

.closing-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.closing-table-title {
    display: flex;
    align-items: center;
    gap: 9px;
}

.closing-table-title > i {
    font-size: 17px;
    color: #2563eb;
}

.closing-table-heading h6 {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
    margin: 0;
}

.closing-table-heading p {
    color: #94a3b8;
    font-size: 11px;
    margin: 5px 0 0 26px;
}


/* =========================================================
   RECORD COUNT
========================================================= */

.closing-record-count {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 600;
    color: #64748b;
    background: #f1f5f9;
    padding: 8px 12px;
    border-radius: 20px;
    white-space: nowrap;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.inventory-report-wrapper {
    width: 100%;
    overflow: auto;
    border: 1px solid #e8edf4;
    border-radius: 10px;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f8fafc;
}

.inventory-report-wrapper::-webkit-scrollbar {
    height: 8px;
}

.inventory-report-wrapper::-webkit-scrollbar-track {
    background: #f8fafc;
}

.inventory-report-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.inventory-report-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}


/* =========================================================
   TABLE
========================================================= */

.inventory-report-table {
    width: 100%;
    min-width: 1550px;
    border-collapse: separate !important;
    border-spacing: 0;
    font-size: 11px;
    margin: 0;
}


/* =========================================================
   TABLE HEADER
========================================================= */

.inventory-report-table thead th {
    position: sticky;
    z-index: 5;
    padding: 12px 11px;
    white-space: nowrap;
    text-align: center;
    font-size: 10px;
    font-weight: 700;
    border-right: 1px solid #e5eaf1 !important;
    border-bottom: 1px solid #e5eaf1 !important;
    background: #f8fafc;
    color: #475569;
}

.inventory-report-table thead tr:first-child th {
    top: 0;
    height: 40px;
}

.inventory-report-table thead tr:nth-child(2) th {
    top: 40px;
    height: 37px;
}


/* BEGINNING */

.inventory-report-table thead th.group-beginning {
    background: #eef2ff;
    color: #4338ca;
}


/* INCOMING */

.inventory-report-table thead th.group-incoming {
    background: #ecfdf5;
    color: #047857;
}


/* OUTGOING */

.inventory-report-table thead th.group-outgoing {
    background: #fff7ed;
    color: #c2410c;
}


/* ENDING */

.inventory-report-table thead th.group-ending {
    background: #eff6ff;
    color: #1d4ed8;
}


/* =========================================================
   TABLE BODY
========================================================= */

.inventory-report-table tbody td {
    height: 58px;
    padding: 10px 12px;
    color: #475569;
    background: #ffffff;
    border-bottom: 1px solid #edf1f5 !important;
    white-space: nowrap;
    vertical-align: middle;
    font-variant-numeric: tabular-nums;
}

.inventory-report-table tbody tr:last-child td {
    border-bottom: none !important;
}

.inventory-report-table tbody tr:hover td {
    background: #f8fbff;
}


/* =========================================================
   PERIOD
========================================================= */

.inventory-report-table .period-cell {
    font-weight: 700;
    color: #334155;
    font-size: 11px;
}


/* =========================================================
   MATERIAL
========================================================= */

.inventory-report-table .material-cell {
    color: #2563eb;
    font-weight: 700;
    font-size: 11px;
}

.inventory-report-table .material-name {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 400;
    margin-top: 4px;
}


/* =========================================================
   AMOUNT
========================================================= */

.inventory-report-table .amount-cell {
    font-weight: 600;
    color: #334155;
}


/* =========================================================
   ENDING HIGHLIGHT
========================================================= */

.inventory-report-table .ending-cell {
    background: #f0f7ff;
    color: #1e40af;
    font-weight: 700;
}

.inventory-report-table tbody tr:hover .ending-cell {
    background: #e7f1ff;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.inventory-report-table .empty-cell {
    padding: 55px 15px;
    text-align: center;
    color: #94a3b8;
}


/* =========================================================
   LOADING
========================================================= */

.closing-loading {
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;
    color: #94a3b8;
    font-size: 12px;
    background: #fafcff;
    border: 1px solid #edf1f6;
    border-radius: 10px;
}

.closing-loading .spinner-border {
    color: #2563eb;
}


/* =========================================================
   ERROR
========================================================= */

.closing-report-error {
    padding: 18px;
    border: 1px solid #fecaca;
    background: #fff7f7;
    color: #b91c1c;
    border-radius: 9px;
    font-size: 12px;
}


/* =========================================================
   PAGINATION
========================================================= */

.closing-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 19px;
}

.closing-pagination-info {
    font-size: 11px;
    color: #94a3b8;
}

.closing-pagination .pagination {
    gap: 4px;
}

.closing-pagination .page-link {
    border: 1px solid #e2e8f0;
    border-radius: 6px !important;
    color: #475569;
    background: #ffffff;
    font-size: 11px;
    min-width: 31px;
    text-align: center;
    padding: 6px 10px;
}

.closing-pagination .page-link:hover {
    background: #f1f5f9;
    color: #2563eb;
}

.closing-pagination .page-item.active .page-link {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.closing-pagination .page-item.disabled .page-link {
    background: #f8fafc;
    color: #cbd5e1;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .closing-report-card {
        padding: 22px;
    }

}

@media (max-width: 992px) {

    .closing-report-header {
        align-items: flex-start;
    }

    .closing-report-header h4 {
        font-size: 21px;
    }

}

@media (max-width: 768px) {

    .closing-report-page {
        padding: 5px 0 20px;
    }

    .closing-report-card {
        padding: 16px;
        border-radius: 12px;
    }

    .closing-report-header {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
    }

    .closing-report-header h4 {
        font-size: 19px;
    }

    .btn-export-modern {
        width: 100%;
    }

    .closing-filter-panel {
        padding: 15px;
    }

    .closing-filter-heading span {
        display: none;
    }

    .closing-table-heading {
        align-items: flex-start;
    }

    .closing-pagination {
        flex-direction: column;
        align-items: flex-start;
    }

}

</style>


<script>

window.ReportClosingInventoryPrice = (function () {

    let state = {
        page: 1,
        limit: 20
    };

    let initialized = false;
    let searchTimer = null;

    const BASE_URL = '<?= base_url(); ?>';


    /* =====================================================
       HELPER
    ====================================================== */

    function escapeHtml(value)
    {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });
    }


    function numberValue(value)
    {
        const number = Number(value);

        return Number.isFinite(number) ? number : 0;
    }


    function formatNumber(value, decimals = 2)
    {
        return numberValue(value).toLocaleString(
            'id-ID',
            {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            }
        );
    }


    function formatPeriod(value)
    {
        const period = String(value ?? '');

        if (/^\d{6}$/.test(period)) {

            return period.substring(4, 6) + '/' +
                   period.substring(0, 4);

        }

        return escapeHtml(period);
    }


    function getLocalMonth()
    {
        const date = new Date();

        return date.getFullYear() + '-' +
            String(date.getMonth() + 1).padStart(2, '0');
    }


    /* =====================================================
       FILTER
    ====================================================== */

    function getFilters()
    {
        return {

            period_from:
                $('#inventoryPeriodFrom').val(),

            period_to:
                $('#inventoryPeriodTo').val(),

            material:
                $('#inventoryMaterial').val(),

            search:
                $('#inventorySearch').val()

        };
    }


    /* =====================================================
       INITIALIZATION
    ====================================================== */

    function init()
    {
        if (initialized) {
            return;
        }

        initialized = true;

        bindEvents();

        loadData(1);
    }


    /* =====================================================
       LOAD DATA
    ====================================================== */

    function loadData(page = 1)
    {
        state.page = page;

        $('#inventoryPriceResult').html(`

            <div class="closing-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading inventory closing data...
                </span>

            </div>

        `);


        $.ajax({

            url:
                BASE_URL +
                'report-closing-inventory-price/load_data',

            type: 'GET',

            dataType: 'json',

            data: {

                ...getFilters(),

                page: state.page,

                limit: state.limit

            },


            success: function (res) {

                if (!res || !res.status) {

                    showError(
                        'Unable to load report data.'
                    );

                    return;
                }


                renderTable(
                    res.rows || []
                );


                $('#inventoryPriceReportPagination')
                    .html(
                        res.pagination || ''
                    );


                const total = Number(
                    res.total || 0
                );


                $('#inventoryPriceReportInfo').html(`

                    <i class="ti ti-database me-1"></i>

                    ${total.toLocaleString('id-ID')} records

                `);

            },


            error: function (xhr) {

                console.error(
                    'Inventory Price Report Error:',
                    xhr.responseText
                );

                showError(
                    'Terjadi kesalahan saat mengambil data report.'
                );

            }

        });
    }


    /* =====================================================
       ERROR
    ====================================================== */

    function showError(message)
    {
        $('#inventoryPriceResult').html(`

            <div class="closing-report-error">

                <i class="ti ti-alert-circle me-2"></i>

                ${escapeHtml(message)}

            </div>

        `);


        $('#inventoryPriceReportPagination').empty();

        $('#inventoryPriceReportInfo').empty();
    }


    /* =====================================================
       RENDER TABLE
    ====================================================== */

    function renderTable(rows)
    {
        const thead = `

            <thead>

                <tr>

                    <th rowspan="2" style="width:100px;">
                        Period
                    </th>

                    <th rowspan="2" style="min-width:160px;">
                        Material
                    </th>

                    <th colspan="3" class="group-beginning">
                        Beginning
                    </th>

                    <th colspan="3" class="group-incoming">
                        Incoming
                    </th>

                    <th colspan="3" class="group-outgoing">
                        Outgoing
                    </th>

                    <th colspan="3" class="group-ending">
                        Ending
                    </th>

                    <th rowspan="2">
                        Average BW
                    </th>

                    <th rowspan="2">
                        Average Cost
                    </th>

                </tr>


                <tr>

                    <!-- BEGINNING -->

                    <th class="group-beginning">
                        Qty
                    </th>

                    <th class="group-beginning">
                        BW
                    </th>

                    <th class="group-beginning">
                        Amount
                    </th>


                    <!-- INCOMING -->

                    <th class="group-incoming">
                        Qty
                    </th>

                    <th class="group-incoming">
                        BW
                    </th>

                    <th class="group-incoming">
                        Amount
                    </th>


                    <!-- OUTGOING -->

                    <th class="group-outgoing">
                        Qty
                    </th>

                    <th class="group-outgoing">
                        BW
                    </th>

                    <th class="group-outgoing">
                        Amount
                    </th>


                    <!-- ENDING -->

                    <th class="group-ending">
                        Qty
                    </th>

                    <th class="group-ending">
                        BW
                    </th>

                    <th class="group-ending">
                        Amount
                    </th>

                </tr>

            </thead>

        `;


        /* =================================================
           EMPTY STATE
        ================================================== */

        if (!rows || rows.length === 0) {

            $('#inventoryPriceResult').html(`

                <div class="inventory-report-wrapper">

                    <table class="table inventory-report-table">

                        ${thead}

                        <tbody>

                            <tr>

                                <td
                                    colspan="16"
                                    class="empty-cell"
                                >

                                    <i class="ti ti-database-off fs-3 d-block mb-2"></i>

                                    No inventory closing data found

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            `);

            return;
        }


        /* =================================================
           TABLE BODY
        ================================================== */

        const body = rows.map(function (row) {

            return `

                <tr>

                    <!-- PERIOD -->

                    <td class="period-cell">

                        ${formatPeriod(row.YMD)}

                    </td>


                    <!-- MATERIAL -->

                    <td class="material-cell">

                        ${escapeHtml(row.MATERIAL || '-')}

                        <span class="material-name">

                            ${escapeHtml(
                                row.MATERIAL_NAME || ''
                            )}

                        </span>

                    </td>


                    <!-- BEGINNING -->

                    <td class="text-end">

                        ${formatNumber(row.BG_QTY)}

                    </td>

                    <td class="text-end">

                        ${formatNumber(row.BG_BW)}

                    </td>

                    <td class="text-end amount-cell">

                        ${formatNumber(row.BG_AMOUNT)}

                    </td>


                    <!-- INCOMING -->

                    <td class="text-end">

                        ${formatNumber(row.IN_QTY)}

                    </td>

                    <td class="text-end">

                        ${formatNumber(row.IN_BW)}

                    </td>

                    <td class="text-end amount-cell">

                        ${formatNumber(row.IN_AMOUNT)}

                    </td>


                    <!-- OUTGOING -->

                    <td class="text-end">

                        ${formatNumber(row.OUT_QTY)}

                    </td>

                    <td class="text-end">

                        ${formatNumber(row.OUT_BW)}

                    </td>

                    <td class="text-end amount-cell">

                        ${formatNumber(row.OUT_AMOUNT)}

                    </td>


                    <!-- ENDING -->

                    <td class="text-end ending-cell">

                        ${formatNumber(row.END_QTY)}

                    </td>

                    <td class="text-end ending-cell">

                        ${formatNumber(row.END_BW)}

                    </td>

                    <td class="text-end ending-cell amount-cell">

                        ${formatNumber(row.END_AMOUNT)}

                    </td>


                    <!-- AVERAGE -->

                    <td class="text-end">

                        ${formatNumber(row.AVG_BW)}

                    </td>

                    <td class="text-end fw-semibold">

                        ${formatNumber(row.AVG_COST)}

                    </td>

                </tr>

            `;

        }).join('');


        /* =================================================
           FINAL TABLE
        ================================================== */

        $('#inventoryPriceResult').html(`

            <div class="inventory-report-wrapper">

                <table class="table inventory-report-table">

                    ${thead}

                    <tbody>

                        ${body}

                    </tbody>

                </table>

            </div>

        `);
    }


    /* =====================================================
       EXPORT EXCEL
    ====================================================== */

    function exportExcel()
    {
        const params = $.param(
            getFilters()
        );

        window.open(

            BASE_URL +
            'report-closing-inventory-price/export_excel?' +
            params,

            '_blank'

        );
    }


    /* =====================================================
       RESET FILTER
    ====================================================== */

    function resetFilter()
    {
        $('#inventoryPeriodFrom').val('2026-10');

        $('#inventoryPeriodTo').val(
            getLocalMonth()
        );

        $('#inventoryMaterial').val('');

        $('#inventorySearch').val('');

        loadData(1);
    }


    /* =====================================================
       EVENTS
    ====================================================== */

    function bindEvents()
    {
        /*
         * PERIOD & MATERIAL
         */

        $('#inventoryPeriodFrom, #inventoryPeriodTo, #inventoryMaterial')
            .on('change', function () {

                loadData(1);

            });


        /*
         * SEARCH WITH DEBOUNCE
         */

        $('#inventorySearch').on('input', function () {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {

                loadData(1);

            }, 350);

        });


        /*
         * RESET FILTER
         */

        $('#btnResetInventoryFilter').on(
            'click',
            function () {

                resetFilter();

            }
        );


        /*
         * PAGINATION
         */

        $(document).on(

            'click',

            '#inventoryPriceReportPagination a',

            function (e) {

                e.preventDefault();

                const page = Number(
                    $(this).data('closing-page')
                );

                if (
                    !page ||
                    $(this).parent().hasClass('disabled')
                ) {

                    return;

                }


                window.scrollTo({

                    top: 0,

                    behavior: 'smooth'

                });


                loadData(page);

            }

        );


        /*
         * EXPORT EXCEL
         */

        $('#btnExportInventoryExcel').on(

            'click',

            function () {

                exportExcel();

            }

        );

    }


    /* =====================================================
       PUBLIC METHODS
    ====================================================== */

    return {

        init: init,

        loadData: loadData,

        resetFilter: resetFilter

    };

})();


/* =========================================================
   DOCUMENT READY
========================================================= */

$(document).ready(function () {

    if (window.ReportClosingInventoryPrice) {

        ReportClosingInventoryPrice.init();

    }

});

</script>
