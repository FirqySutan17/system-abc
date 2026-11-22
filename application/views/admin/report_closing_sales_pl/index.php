
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container-fluid sales-pl-page">

    <div class="sales-pl-card">

        <!-- PAGE HEADER -->
        <div class="sales-pl-header">

            <div class="sales-pl-title-wrapper">

                <div class="sales-pl-eyebrow">
                    INVENTORY MANAGEMENT
                    <span>/</span>
                    CLOSING
                </div>

                <h4>Sales P/L Closing</h4>

                <p>
                    Review monthly sales performance and closing results.
                </p>

            </div>

            <button
                type="button"
                class="btn btn-success sales-pl-export-button"
                id="btnExport">

                <i class="ti ti-file-spreadsheet me-2"></i>
                Export Excel

            </button>

        </div>


        <!-- FILTER PANEL -->
        <div class="sales-pl-filter-panel">

            <div class="sales-pl-filter-heading">

                <div class="sales-pl-filter-title">

                    <span class="sales-pl-filter-icon">
                        <i class="ti ti-adjustments-horizontal"></i>
                    </span>

                    <div>
                        <h6>Report Filters</h6>

                        <small>
                            Filter your sales closing data
                        </small>
                    </div>

                </div>

                <span class="sales-pl-filter-label">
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
                        id="salesPlPeriodFrom"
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
                        id="salesPlPeriodTo"
                        class="form-control"
                        value="<?= date('Y-m'); ?>">

                </div>


                <!-- MATERIAL -->
                <div class="col-xl-3 col-md-6">

                    <label class="form-label">
                        Material
                    </label>

                    <select
                        id="salesPlMaterial"
                        class="form-select">

                        <option value="">
                            All Materials
                        </option>

                        <?php foreach ($material_list as $material): ?>

                            <option value="<?= html_escape($material->MATERIAL); ?>">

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

                    <div class="sales-pl-search-wrapper">

                        <i class="ti ti-search"></i>

                        <input
                            type="text"
                            id="salesPlSearch"
                            class="form-control"
                            placeholder="Search period or material...">

                    </div>

                </div>


                <!-- RESET -->
                <div class="col-xl-2 col-md-6">

                    <button
                        type="button"
                        class="btn btn-light w-100 sales-pl-reset-button"
                        id="btnReset">

                        <i class="ti ti-refresh me-1"></i>
                        Reset Filter

                    </button>

                </div>

            </div>

        </div>


        <!-- TABLE SECTION HEADER -->
        <div class="sales-pl-table-heading">

            <div>

                <div class="sales-pl-table-title">

                    <i class="ti ti-report-analytics"></i>

                    <h6>Closing Details</h6>

                </div>

                <p>
                    Sales movement, inventory valuation and profitability by material.
                </p>

            </div>


            <div
                id="salesPlReportInfo"
                class="sales-pl-record-count">

                <i class="ti ti-database me-1"></i>
                Loading...

            </div>

        </div>


        <!-- SALES REVERSAL INFORMATION -->
        <div class="sales-pl-reversal-note">

            <i class="ti ti-info-circle"></i>

            <div>
                <strong>Sales Reversal:</strong>

                Ending Qty, BW and Amount already include Sales Reversal IN.
                Sales Reversal is not included in Receive and is excluded from Sales Cost.
            </div>

        </div>


        <!-- REPORT TABLE -->
        <div id="salesPlResult">

            <div class="sales-pl-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading sales closing data...
                </span>

            </div>

        </div>


        <!-- PAGINATION -->
        <div class="sales-pl-pagination">

            <div class="sales-pl-pagination-info">
                Sales closing records
            </div>

            <div id="salesPlPagination"></div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   MAIN CONTAINER
========================================================= */

.sales-pl-page {
    padding: 8px 4px 24px;
}

.sales-pl-card {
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

.sales-pl-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.sales-pl-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.1px;
    color: #64748b;
    margin-bottom: 8px;
}

.sales-pl-eyebrow span {
    color: #cbd5e1;
}

.sales-pl-header h4 {
    font-size: 23px;
    font-weight: 700;
    color: #172b4d;
    margin: 0;
    letter-spacing: -0.4px;
}

.sales-pl-header p {
    color: #8793a5;
    font-size: 12px;
    margin: 7px 0 0;
}


/* =========================================================
   EXPORT BUTTON
========================================================= */

.sales-pl-export-button {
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

.sales-pl-export-button:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(5, 150, 105, .2);
}


/* =========================================================
   FILTER PANEL
========================================================= */

.sales-pl-filter-panel {
    background: #f8fafc;
    border: 1px solid #edf1f6;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 29px;
}

.sales-pl-filter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 19px;
}

.sales-pl-filter-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.sales-pl-filter-icon {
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

.sales-pl-filter-title h6 {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    margin: 0;
}

.sales-pl-filter-title small {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 3px;
}

.sales-pl-filter-label {
    font-size: 10px;
    color: #94a3b8;
}


/* =========================================================
   FILTER INPUTS
========================================================= */

.sales-pl-filter-panel .form-label {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 7px;
}

.sales-pl-filter-panel .form-control,
.sales-pl-filter-panel .form-select {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background-color: #ffffff;
    color: #334155;
    font-size: 12px;
    box-shadow: none;
}

.sales-pl-filter-panel .form-control::placeholder {
    color: #a0aabc;
}

.sales-pl-filter-panel .form-control:focus,
.sales-pl-filter-panel .form-select:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .09);
}


/* =========================================================
   SEARCH
========================================================= */

.sales-pl-search-wrapper {
    position: relative;
}

.sales-pl-search-wrapper > i {
    position: absolute;
    left: 12px;
    top: 12px;
    color: #94a3b8;
    font-size: 16px;
    z-index: 2;
}

.sales-pl-search-wrapper input {
    padding-left: 36px;
}


/* =========================================================
   RESET BUTTON
========================================================= */

.sales-pl-reset-button {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    background: #ffffff;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.sales-pl-reset-button:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
}


/* =========================================================
   TABLE SECTION HEADER
========================================================= */

.sales-pl-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.sales-pl-table-title {
    display: flex;
    align-items: center;
    gap: 9px;
}

.sales-pl-table-title > i {
    font-size: 17px;
    color: #2563eb;
}

.sales-pl-table-heading h6 {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
    margin: 0;
}

.sales-pl-table-heading p {
    color: #94a3b8;
    font-size: 11px;
    margin: 5px 0 0 26px;
}


/* =========================================================
   RECORD COUNT
========================================================= */

.sales-pl-record-count {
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
   SALES REVERSAL NOTE
========================================================= */

.sales-pl-reversal-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #fde7bd;
    background: #fffbf2;
    color: #9a6700;
    border-radius: 9px;
    font-size: 11px;
    line-height: 1.6;
}

.sales-pl-reversal-note > i {
    font-size: 16px;
    margin-top: 1px;
    flex-shrink: 0;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.sales-pl-table-wrapper {
    width: 100%;
    overflow: auto;
    border: 1px solid #e8edf4;
    border-radius: 10px;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f8fafc;
}

.sales-pl-table-wrapper::-webkit-scrollbar {
    height: 8px;
}

.sales-pl-table-wrapper::-webkit-scrollbar-track {
    background: #f8fafc;
}

.sales-pl-table-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.sales-pl-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}


/* =========================================================
   TABLE
========================================================= */

.sales-pl-table {
    width: 100%;
    min-width: 1750px;
    border-collapse: separate !important;
    border-spacing: 0;
    font-size: 11px;
    margin: 0;
}


/* =========================================================
   TABLE HEADER
========================================================= */

.sales-pl-table thead th {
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

.sales-pl-table thead tr:first-child th {
    top: 0;
    height: 40px;
}

.sales-pl-table thead tr:nth-child(2) th {
    top: 40px;
    height: 37px;
}


/* BEGINNING */

.sales-pl-table thead th.group-beginning {
    background: #eef2ff;
    color: #4338ca;
}


/* RECEIVE */

.sales-pl-table thead th.group-receive {
    background: #ecfdf5;
    color: #047857;
}


/* SALES COST */

.sales-pl-table thead th.group-sales-cost {
    background: #fff7ed;
    color: #c2410c;
}


/* ENDING */

.sales-pl-table thead th.group-ending {
    background: #eff6ff;
    color: #1d4ed8;
}


/* SALES PERFORMANCE */

.sales-pl-table thead th.group-performance {
    background: #f5f3ff;
    color: #6d28d9;
}


/* =========================================================
   TABLE BODY
========================================================= */

.sales-pl-table tbody td {
    height: 58px;
    padding: 10px 12px;
    color: #475569;
    background: #ffffff;
    border-bottom: 1px solid #edf1f5 !important;
    white-space: nowrap;
    vertical-align: middle;
    font-variant-numeric: tabular-nums;
}

.sales-pl-table tbody tr:last-child td {
    border-bottom: none !important;
}

.sales-pl-table tbody tr:hover td {
    background: #f8fbff;
}


/* =========================================================
   PERIOD
========================================================= */

.sales-pl-table .period-cell {
    font-weight: 700;
    color: #334155;
    font-size: 11px;
}


/* =========================================================
   MATERIAL
========================================================= */

.sales-pl-table .material-cell {
    color: #2563eb;
    font-weight: 700;
    font-size: 11px;
}

.sales-pl-table .material-name {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 400;
    margin-top: 4px;
}


/* =========================================================
   AMOUNT
========================================================= */

.sales-pl-table .amount-cell {
    font-weight: 600;
    color: #334155;
}


/* =========================================================
   ENDING HIGHLIGHT
========================================================= */

.sales-pl-table .ending-cell {
    background: #f0f7ff;
    color: #1e40af;
    font-weight: 700;
}

.sales-pl-table tbody tr:hover .ending-cell {
    background: #e7f1ff;
}


/* =========================================================
   PROFIT
========================================================= */

.sales-pl-table .profit-cell {
    background: #f5f3ff;
    color: #6d28d9;
    font-weight: 700;
}

.sales-pl-table tbody tr:hover .profit-cell {
    background: #ede9fe;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.sales-pl-table .empty-cell {
    padding: 55px 15px;
    text-align: center;
    color: #94a3b8;
}


/* =========================================================
   LOADING
========================================================= */

.sales-pl-loading {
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

.sales-pl-loading .spinner-border {
    color: #2563eb;
}


/* =========================================================
   ERROR
========================================================= */

.sales-pl-error {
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

.sales-pl-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 19px;
}

.sales-pl-pagination-info {
    font-size: 11px;
    color: #94a3b8;
}

.sales-pl-pagination .pagination {
    display: flex;
    gap: 4px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.sales-pl-pagination .pagination a,
.sales-pl-pagination .pagination span {
    display: block;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    color: #475569;
    background: #ffffff;
    font-size: 11px;
    min-width: 31px;
    text-align: center;
    padding: 6px 10px;
    text-decoration: none;
}

.sales-pl-pagination .pagination a:hover {
    background: #f1f5f9;
    color: #2563eb;
}

.sales-pl-pagination .pagination .active a {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.sales-pl-pagination .pagination .disabled a,
.sales-pl-pagination .pagination .disabled span {
    background: #f8fafc;
    color: #cbd5e1;
    pointer-events: none;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .sales-pl-card {
        padding: 22px;
    }

}

@media (max-width: 992px) {

    .sales-pl-header {
        align-items: flex-start;
    }

    .sales-pl-header h4 {
        font-size: 21px;
    }

}

@media (max-width: 768px) {

    .sales-pl-page {
        padding: 5px 0 20px;
    }

    .sales-pl-card {
        padding: 16px;
        border-radius: 12px;
    }

    .sales-pl-header {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
    }

    .sales-pl-header h4 {
        font-size: 19px;
    }

    .sales-pl-export-button {
        width: 100%;
    }

    .sales-pl-filter-panel {
        padding: 15px;
    }

    .sales-pl-filter-label {
        display: none;
    }

    .sales-pl-table-heading {
        align-items: flex-start;
    }

    .sales-pl-pagination {
        flex-direction: column;
        align-items: flex-start;
    }

}

</style>


<script>

window.ReportClosingSalesPl = (function () {

    let state = {
        page: 1,
        limit: 20
    };

    let initialized = false;
    let searchTimer = null;

    const BASE_URL = '<?= base_url(); ?>';


    /* =====================================================
       HELPERS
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

            period_from: $('#salesPlPeriodFrom').val(),

            period_to: $('#salesPlPeriodTo').val(),

            item: $('#salesPlMaterial').val(),

            search: $('#salesPlSearch').val()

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

        $('#salesPlResult').html(`

            <div class="sales-pl-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading sales closing data...
                </span>

            </div>

        `);


        $.ajax({

            url:
                BASE_URL +
                'ReportClosingSalesPl/load_data',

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


                renderPagination(
                    Number(res.page || 1),
                    Number(res.pages || 1),
                    Number(res.total || 0),
                    Number(res.limit || state.limit)
                );


                const total = Number(
                    res.total || 0
                );


                $('#salesPlReportInfo').html(`

                    <i class="ti ti-database me-1"></i>

                    ${total.toLocaleString('id-ID')} records

                `);

            },


            error: function (xhr) {

                console.error(
                    'Sales P/L Report Error:',
                    xhr.responseText
                );

                showError(
                    'An error occurred while loading the report.'
                );

            }

        });
    }


    /* =====================================================
       ERROR
    ====================================================== */

    function showError(message)
    {
        $('#salesPlResult').html(`

            <div class="sales-pl-error">

                <i class="ti ti-alert-circle me-2"></i>

                ${escapeHtml(message)}

            </div>

        `);

        $('#salesPlPagination').empty();

        $('#salesPlReportInfo').empty();
    }


    /* =====================================================
       TABLE HEADER
    ====================================================== */

    function getTableHeader()
    {
        return `

            <thead>

                <tr>

                    <th rowspan="2" style="width:85px;">
                        Period
                    </th>

                    <th rowspan="2" style="min-width:170px;">
                        Material
                    </th>

                    <th colspan="3" class="group-beginning">
                        Beginning
                    </th>

                    <th colspan="3" class="group-receive">
                        Receive
                    </th>

                    <th colspan="3" class="group-sales-cost">
                        Sales Cost
                    </th>

                    <th colspan="3" class="group-ending">
                        Ending
                    </th>

                    <th colspan="3" class="group-performance">
                        Sales Performance
                    </th>

                </tr>


                <tr>

                    <!-- BEGINNING -->

                    <th class="group-beginning">Qty</th>
                    <th class="group-beginning">BW</th>
                    <th class="group-beginning">Amount</th>


                    <!-- RECEIVE -->

                    <th class="group-receive">Qty</th>
                    <th class="group-receive">BW</th>
                    <th class="group-receive">Amount</th>


                    <!-- SALES COST -->

                    <th class="group-sales-cost">Qty</th>
                    <th class="group-sales-cost">BW</th>
                    <th class="group-sales-cost">Amount</th>


                    <!-- ENDING -->

                    <th class="group-ending">Qty</th>
                    <th class="group-ending">BW</th>
                    <th class="group-ending">Amount</th>


                    <!-- SALES PERFORMANCE -->

                    <th class="group-performance">Sales Net Amount</th>
                    <th class="group-performance">Culling Amount</th>
                    <th class="group-performance">Sales Profit</th>

                </tr>

            </thead>

        `;
    }


    /* =====================================================
       RENDER TABLE
    ====================================================== */

    function renderTable(rows)
    {
        const thead = getTableHeader();


        /* EMPTY STATE */

        if (!rows || rows.length === 0) {

            $('#salesPlResult').html(`

                <div class="sales-pl-table-wrapper">

                    <table class="table sales-pl-table">

                        ${thead}

                        <tbody>

                            <tr>

                                <td
                                    colspan="17"
                                    class="empty-cell"
                                >

                                    <i class="ti ti-database-off fs-3 d-block mb-2"></i>

                                    No sales closing data found

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            `);

            return;
        }


        /* TABLE BODY */

        const body = rows.map(function (row) {

            return `

                <tr>

                    <!-- PERIOD -->

                    <td class="period-cell">

                        ${formatPeriod(row.YMD)}

                    </td>


                    <!-- MATERIAL -->

                    <td class="material-cell">

                        ${escapeHtml(row.ITEM || '-')}

                        <span class="material-name">

                            ${escapeHtml(
                                row.ITEM_NAME || ''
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


                    <!-- RECEIVE -->

                    <td class="text-end">
                        ${formatNumber(row.PR_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatNumber(row.PR_BW)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatNumber(row.PR_AMOUNT)}
                    </td>


                    <!-- SALES COST -->

                    <td class="text-end">
                        ${formatNumber(row.SL_COST_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatNumber(row.SL_COST_BW)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatNumber(row.SL_COST_AMOUNT)}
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


                    <!-- SALES PERFORMANCE -->

                    <td class="text-end amount-cell">
                        ${formatNumber(row.SL_NET_AMOUNT)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatNumber(row.CULLING_AMOUNT)}
                    </td>

                    <td class="text-end profit-cell">
                        ${formatNumber(row.SL_PROFIT)}
                    </td>

                </tr>

            `;

        }).join('');


        /* FINAL TABLE */

        $('#salesPlResult').html(`

            <div class="sales-pl-table-wrapper">

                <table class="table sales-pl-table">

                    ${thead}

                    <tbody>

                        ${body}

                    </tbody>

                </table>

            </div>

        `);
    }


    /* =====================================================
       PAGINATION
    ====================================================== */

    function renderPagination(page, pages, total, limit)
    {
        let html = '';

        if (pages > 1) {

            // Previous
            html += `
                <li class="${page <= 1 ? 'disabled' : ''}">
                    <a href="#" data-page="${page - 1}">
                        <i class="ti ti-chevron-left"></i>
                    </a>
                </li>
            `;


            const start = Math.max(1, page - 2);
            const end = Math.min(pages, page + 2);


            if (start > 1) {

                html += `
                    <li>
                        <a href="#" data-page="1">1</a>
                    </li>
                `;

                if (start > 2) {
                    html += `
                        <li class="disabled">
                            <span>...</span>
                        </li>
                    `;
                }

            }


            for (let i = start; i <= end; i++) {

                html += `
                    <li class="${i === page ? 'active' : ''}">
                        <a href="#" data-page="${i}">
                            ${i}
                        </a>
                    </li>
                `;

            }


            if (end < pages) {

                if (end < pages - 1) {

                    html += `
                        <li class="disabled">
                            <span>...</span>
                        </li>
                    `;

                }

                html += `
                    <li>
                        <a href="#" data-page="${pages}">
                            ${pages}
                        </a>
                    </li>
                `;

            }


            // Next
            html += `
                <li class="${page >= pages ? 'disabled' : ''}">
                    <a href="#" data-page="${page + 1}">
                        <i class="ti ti-chevron-right"></i>
                    </a>
                </li>
            `;

        }


        $('#salesPlPagination').html(`
            <ul class="pagination">
                ${html}
            </ul>
        `);


        const from = total > 0
            ? ((page - 1) * limit) + 1
            : 0;

        const to = Math.min(page * limit, total);


        $('.sales-pl-pagination-info').text(
            'Showing ' +
            from.toLocaleString('id-ID') +
            ' - ' +
            to.toLocaleString('id-ID') +
            ' of ' +
            total.toLocaleString('id-ID') +
            ' records'
        );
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
            'ReportClosingSalesPl/export_excel?' +
            params,

            '_blank'

        );
    }


    /* =====================================================
       RESET FILTER
    ====================================================== */

    function resetFilter()
    {
        $('#salesPlPeriodFrom').val('2026-10');

        $('#salesPlPeriodTo').val(
            getLocalMonth()
        );

        $('#salesPlMaterial').val('');

        $('#salesPlSearch').val('');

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

        $('#salesPlPeriodFrom, #salesPlPeriodTo, #salesPlMaterial')
            .on('change', function () {

                loadData(1);

            });


        /*
         * SEARCH WITH DEBOUNCE
         */

        $('#salesPlSearch').on('input', function () {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {

                loadData(1);

            }, 350);

        });


        /*
         * RESET FILTER
         */

        $('#btnReset').on(
            'click',
            function () {

                resetFilter();

            }
        );


        /*
         * PAGINATION
         */

        $('#salesPlPagination').on(
            'click',
            'a[data-page]',
            function (e) {

                e.preventDefault();

                const page = Number(
                    $(this).data('page')
                );

                if (
                    !page ||
                    $(this).parent().hasClass('disabled') ||
                    page === state.page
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

        $('#btnExport').on(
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

    if (window.ReportClosingSalesPl) {

        ReportClosingSalesPl.init();

    }

});

</script>
