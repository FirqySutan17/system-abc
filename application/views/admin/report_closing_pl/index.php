
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container-fluid closing-pl-page">

    <div class="closing-pl-card">

        <!-- PAGE HEADER -->
        <div class="closing-pl-header">

            <div class="closing-pl-title-wrapper">

                <div class="closing-pl-eyebrow">
                    INVENTORY MANAGEMENT
                    <span>/</span>
                    CLOSING
                </div>

                <h4>Profit &amp; Loss Closing</h4>

                <p>
                    Review monthly profit and loss closing results.
                </p>

            </div>

            <button
                type="button"
                class="btn btn-success closing-pl-export-button"
                id="btnExport">

                <i class="ti ti-file-spreadsheet me-2"></i>
                Export Excel

            </button>

        </div>


        <!-- FILTER PANEL -->
        <div class="closing-pl-filter-panel">

            <div class="closing-pl-filter-heading">

                <div class="closing-pl-filter-title">

                    <span class="closing-pl-filter-icon">
                        <i class="ti ti-adjustments-horizontal"></i>
                    </span>

                    <div>
                        <h6>Report Filters</h6>

                        <small>
                            Filter your profit and loss closing data
                        </small>
                    </div>

                </div>

                <span class="closing-pl-filter-label">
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
                        id="closingPlPeriodFrom"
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
                        id="closingPlPeriodTo"
                        class="form-control"
                        value="<?= date('Y-m'); ?>">

                </div>


                <!-- ACCOUNT -->
                <div class="col-xl-3 col-md-6">

                    <label class="form-label">
                        Account
                    </label>

                    <select
                        id="closingPlAccount"
                        class="form-select">

                        <option value="">
                            All Accounts
                        </option>

                        <?php foreach ($account_list as $account): ?>

                            <option value="<?= html_escape($account->account_cd); ?>">
                                <?= html_escape($account->account_cd . ' - ' . ($account->account_name ?? '')); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- SEARCH -->
                <div class="col-xl-3 col-md-6">

                    <label class="form-label">
                        Search
                    </label>

                    <div class="closing-pl-search-wrapper">

                        <i class="ti ti-search"></i>

                        <input
                            type="text"
                            id="closingPlSearch"
                            class="form-control"
                            placeholder="Search account or item...">

                    </div>

                </div>


                <!-- RESET -->
                <div class="col-xl-2 col-md-6">

                    <button
                        type="button"
                        class="btn btn-light w-100 closing-pl-reset-button"
                        id="btnReset">

                        <i class="ti ti-refresh me-1"></i>
                        Reset Filter

                    </button>

                </div>

            </div>

        </div>


        <!-- TABLE SECTION HEADER -->
        <div class="closing-pl-table-heading">

            <div>

                <div class="closing-pl-table-title">

                    <i class="ti ti-report-analytics"></i>

                    <h6>Closing Details</h6>

                </div>

                <p>
                    Profit and loss closing entries by account and item.
                </p>

            </div>


            <div
                id="closingPlReportInfo"
                class="closing-pl-record-count">

                <i class="ti ti-database me-1"></i>
                Loading...

            </div>

        </div>


        <!-- REPORT INFORMATION -->
        <div class="closing-pl-info-note">

            <i class="ti ti-info-circle"></i>

            <div>
                <strong>Closing Information:</strong>

                This report displays stored monthly closing results
                from <strong>abc_cl_pl</strong>. Amounts are presented
                by plant, period, account name, and item name.
            </div>

        </div>


        <!-- REPORT TABLE -->
        <div id="closingPlResult">

            <div class="closing-pl-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading profit and loss closing data...
                </span>

            </div>

        </div>


        <!-- PAGINATION -->
        <div class="closing-pl-pagination">

            <div class="closing-pl-pagination-info">
                Closing records
            </div>

            <div id="closingPlPagination"></div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   MAIN CONTAINER
========================================================= */

.closing-pl-page {
    padding: 8px 4px 24px;
}

.closing-pl-card {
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

.closing-pl-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 27px;
}

.closing-pl-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.1px;
    color: #64748b;
    margin-bottom: 8px;
}

.closing-pl-eyebrow span {
    color: #cbd5e1;
}

.closing-pl-header h4 {
    font-size: 23px;
    font-weight: 700;
    color: #172b4d;
    margin: 0;
    letter-spacing: -0.4px;
}

.closing-pl-header p {
    color: #8793a5;
    font-size: 12px;
    margin: 7px 0 0;
}


/* =========================================================
   EXPORT BUTTON
========================================================= */

.closing-pl-export-button {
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

.closing-pl-export-button:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(5, 150, 105, .2);
}


/* =========================================================
   FILTER PANEL
========================================================= */

.closing-pl-filter-panel {
    background: #f8fafc;
    border: 1px solid #edf1f6;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 29px;
}

.closing-pl-filter-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 19px;
}

.closing-pl-filter-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.closing-pl-filter-icon {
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

.closing-pl-filter-title h6 {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    margin: 0;
}

.closing-pl-filter-title small {
    display: block;
    color: #94a3b8;
    font-size: 10px;
    margin-top: 3px;
}

.closing-pl-filter-label {
    font-size: 10px;
    color: #94a3b8;
}


/* =========================================================
   FILTER INPUTS
========================================================= */

.closing-pl-filter-panel .form-label {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 7px;
}

.closing-pl-filter-panel .form-control,
.closing-pl-filter-panel .form-select {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background-color: #ffffff;
    color: #334155;
    font-size: 12px;
    box-shadow: none;
}

.closing-pl-filter-panel .form-control::placeholder {
    color: #a0aabc;
}

.closing-pl-filter-panel .form-control:focus,
.closing-pl-filter-panel .form-select:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .09);
}


/* =========================================================
   SEARCH
========================================================= */

.closing-pl-search-wrapper {
    position: relative;
}

.closing-pl-search-wrapper > i {
    position: absolute;
    left: 12px;
    top: 12px;
    color: #94a3b8;
    font-size: 16px;
    z-index: 2;
}

.closing-pl-search-wrapper input {
    padding-left: 36px;
}


/* =========================================================
   RESET BUTTON
========================================================= */

.closing-pl-reset-button {
    height: 41px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    color: #475569;
    background: #ffffff;
    font-size: 11px;
    font-weight: 600;
    transition: all .2s ease;
}

.closing-pl-reset-button:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
    color: #1e293b;
}


/* =========================================================
   TABLE SECTION HEADER
========================================================= */

.closing-pl-table-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
}

.closing-pl-table-title {
    display: flex;
    align-items: center;
    gap: 9px;
}

.closing-pl-table-title > i {
    font-size: 17px;
    color: #2563eb;
}

.closing-pl-table-heading h6 {
    color: #1e293b;
    font-size: 14px;
    font-weight: 700;
    margin: 0;
}

.closing-pl-table-heading p {
    color: #94a3b8;
    font-size: 11px;
    margin: 5px 0 0 26px;
}


/* =========================================================
   RECORD COUNT
========================================================= */

.closing-pl-record-count {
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
   INFORMATION NOTE
========================================================= */

.closing-pl-info-note {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px 15px;
    margin-bottom: 15px;
    border: 1px solid #dbeafe;
    background: #f5f9ff;
    color: #47658b;
    border-radius: 9px;
    font-size: 11px;
    line-height: 1.6;
}

.closing-pl-info-note > i {
    font-size: 16px;
    margin-top: 1px;
    flex-shrink: 0;
}


/* =========================================================
   TABLE WRAPPER
========================================================= */

.closing-pl-table-wrapper {
    width: 100%;
    overflow: auto;
    border: 1px solid #e8edf4;
    border-radius: 10px;
    position: relative;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f8fafc;
}

.closing-pl-table-wrapper::-webkit-scrollbar {
    height: 8px;
}

.closing-pl-table-wrapper::-webkit-scrollbar-track {
    background: #f8fafc;
}

.closing-pl-table-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.closing-pl-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}


/* =========================================================
   TABLE
========================================================= */

.closing-pl-table {
    width: 100%;
    min-width: 1250px;
    border-collapse: separate !important;
    border-spacing: 0;
    font-size: 11px;
    margin: 0;
}


/* =========================================================
   TABLE HEADER
========================================================= */

.closing-pl-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    padding: 13px 12px;
    white-space: nowrap;
    text-align: center;
    font-size: 10px;
    font-weight: 700;
    border-right: 1px solid #e5eaf1 !important;
    border-bottom: 1px solid #e5eaf1 !important;
    background: #f8fafc;
    color: #475569;
    height: 43px;
}

.closing-pl-table thead th:last-child {
    border-right: none !important;
}


/* =========================================================
   TABLE BODY
========================================================= */

.closing-pl-table tbody td {
    height: 58px;
    padding: 10px 12px;
    color: #475569;
    background: #ffffff;
    border-bottom: 1px solid #edf1f5 !important;
    white-space: nowrap;
    vertical-align: middle;
    font-variant-numeric: tabular-nums;
}

.closing-pl-table tbody tr:last-child td {
    border-bottom: none !important;
}

.closing-pl-table tbody tr:hover td {
    background: #f8fbff;
}


/* =========================================================
   PERIOD
========================================================= */

.closing-pl-table .period-cell {
    font-weight: 700;
    color: #334155;
    font-size: 11px;
}


/* =========================================================
   ACCOUNT
========================================================= */

.closing-pl-table .account-cell {
    color: #2563eb;
    font-weight: 700;
    font-size: 11px;
}


/* =========================================================
   ITEM
========================================================= */

.closing-pl-table .item-cell {
    color: #64748b;
    font-size: 11px;
}


/* =========================================================
   AMOUNT
========================================================= */

.closing-pl-table .amount-cell {
    font-weight: 600;
    color: #334155;
}


/* =========================================================
   GRAND TOTAL
========================================================= */

.closing-pl-table tfoot th {
    padding: 14px 12px;
    background: #eff6ff;
    color: #1e40af;
    font-size: 11px;
    font-weight: 700;
    border-top: 1px solid #dbeafe !important;
    white-space: nowrap;
}


/* =========================================================
   EMPTY STATE
========================================================= */

.closing-pl-table .empty-cell {
    padding: 55px 15px;
    text-align: center;
    color: #94a3b8;
}


/* =========================================================
   LOADING
========================================================= */

.closing-pl-loading {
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

.closing-pl-loading .spinner-border {
    color: #2563eb;
}


/* =========================================================
   ERROR
========================================================= */

.closing-pl-error {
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

.closing-pl-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 19px;
}

.closing-pl-pagination-info {
    font-size: 11px;
    color: #94a3b8;
}

.closing-pl-pagination .pagination {
    display: flex;
    gap: 4px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.closing-pl-pagination .pagination a,
.closing-pl-pagination .pagination span {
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

.closing-pl-pagination .pagination a:hover {
    background: #f1f5f9;
    color: #2563eb;
}

.closing-pl-pagination .pagination .active a {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}

.closing-pl-pagination .pagination .disabled a,
.closing-pl-pagination .pagination .disabled span {
    background: #f8fafc;
    color: #cbd5e1;
    pointer-events: none;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1200px) {

    .closing-pl-card {
        padding: 22px;
    }

}

@media (max-width: 992px) {

    .closing-pl-header {
        align-items: flex-start;
    }

    .closing-pl-header h4 {
        font-size: 21px;
    }

}

@media (max-width: 768px) {

    .closing-pl-page {
        padding: 5px 0 20px;
    }

    .closing-pl-card {
        padding: 16px;
        border-radius: 12px;
    }

    .closing-pl-header {
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
    }

    .closing-pl-header h4 {
        font-size: 19px;
    }

    .closing-pl-export-button {
        width: 100%;
    }

    .closing-pl-filter-panel {
        padding: 15px;
    }

    .closing-pl-filter-label {
        display: none;
    }

    .closing-pl-table-heading {
        align-items: flex-start;
    }

    .closing-pl-pagination {
        flex-direction: column;
        align-items: flex-start;
    }

}

</style>


<script>

window.ReportClosingPl = (function () {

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

            period_from: $('#closingPlPeriodFrom').val(),

            period_to: $('#closingPlPeriodTo').val(),

            account: $('#closingPlAccount').val(),

            search: $('#closingPlSearch').val()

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

        $('#closingPlResult').html(`

            <div class="closing-pl-loading">

                <span class="spinner-border spinner-border-sm"></span>

                <span>
                    Loading profit and loss closing data...
                </span>

            </div>

        `);


        $.ajax({

            url:
                BASE_URL +
                'ReportClosingPl/load_data',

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
                    res.rows || [],
                    Number(res.grand_total || 0)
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


                $('#closingPlReportInfo').html(`

                    <i class="ti ti-database me-1"></i>

                    ${total.toLocaleString('id-ID')} records

                `);

            },


            error: function (xhr) {

                console.error(
                    'Closing P/L Report Error:',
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
        $('#closingPlResult').html(`

            <div class="closing-pl-error">

                <i class="ti ti-alert-circle me-2"></i>

                ${escapeHtml(message)}

            </div>

        `);

        $('#closingPlPagination').empty();

        $('#closingPlReportInfo').empty();

    }


    /* =====================================================
       TABLE HEADER
    ====================================================== */

    function getTableHeader()
    {
        return `
            <thead>
                <tr>
                    <th style="width:65px;">No.</th>
                    <th style="width:100px;">Plant</th>
                    <th style="width:120px;">Period</th>
                    <th style="width:140px;">Account Code</th>
                    <th style="width:240px;">Account Name</th>
                    <th style="width:120px;">Item Code</th>
                    <th style="width:220px;">Item Name</th>
                    <th style="width:180px;">Amount</th>
                </tr>
            </thead>
        `;
    }

    /* =====================================================
       RENDER TABLE
    ====================================================== */

    function renderTable(rows, grandTotal)
    {
        const thead = getTableHeader();

        if (!rows || rows.length === 0) {
            $('#closingPlResult').html(`
                <div class="closing-pl-table-wrapper">
                    <table class="table closing-pl-table">
                        ${thead}
                        <tbody>
                            <tr>
                                <td colspan="8" class="empty-cell">
                                    <i class="ti ti-database-off fs-3 d-block mb-2"></i>
                                    No profit and loss closing data found
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="7" class="text-end">GRAND TOTAL</th>
                                <th class="text-end">${formatNumber(grandTotal)}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            `);
            return;
        }

        const body = rows.map(function (row, index) {
            const number = ((state.page - 1) * state.limit) + index + 1;

            return `
                <tr>
                    <td class="text-center">${number}</td>
                    <td>${escapeHtml(row.plant || '-')}</td>
                    <td class="period-cell">${formatPeriod(row.ymd)}</td>
                    <td class="account-cell">${escapeHtml(row.account_cd || '-')}</td>
                    <td>${escapeHtml(row.account_name || '-')}</td>
                    <td class="item-cell">${escapeHtml(row.item || '-')}</td>
                    <td>${escapeHtml(row.item_name || '-')}</td>
                    <td class="text-end amount-cell">${formatNumber(row.amount)}</td>
                </tr>
            `;
        }).join('');

        $('#closingPlResult').html(`
            <div class="closing-pl-table-wrapper">
                <table class="table closing-pl-table">
                    ${thead}
                    <tbody>${body}</tbody>
                    <tfoot>
                        <tr>
                            <th colspan="7" class="text-end">GRAND TOTAL</th>
                            <th class="text-end">${formatNumber(grandTotal)}</th>
                        </tr>
                    </tfoot>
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


        $('#closingPlPagination').html(`
            <ul class="pagination">
                ${html}
            </ul>
        `);


        const from = total > 0
            ? ((page - 1) * limit) + 1
            : 0;

        const to = Math.min(page * limit, total);


        $('.closing-pl-pagination-info').text(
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
            'ReportClosingPl/export_excel?' +
            params,

            '_blank'

        );
    }


    /* =====================================================
       RESET FILTER
    ====================================================== */

    function resetFilter()
    {
        $('#closingPlPeriodFrom').val('2026-10');

        $('#closingPlPeriodTo').val(
            getLocalMonth()
        );

        $('#closingPlAccount').val('');

        $('#closingPlSearch').val('');

        loadData(1);
    }


    /* =====================================================
       EVENTS
    ====================================================== */

    function bindEvents()
    {
        /*
         * PERIOD & ACCOUNT
         */

        $('#closingPlPeriodFrom, #closingPlPeriodTo, #closingPlAccount')
            .on('change', function () {

                loadData(1);

            });


        /*
         * SEARCH WITH DEBOUNCE
         */

        $('#closingPlSearch').on('input', function () {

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

        $('#closingPlPagination').on(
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

    if (window.ReportClosingPl) {

        ReportClosingPl.init();

    }

});

</script>
