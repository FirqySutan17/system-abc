
<div class="mb-4">

    <div class="row g-3 align-items-end">

        <!-- PERIOD FROM -->
        <div class="col-md-2">

            <label class="form-label">
                Period From
            </label>

            <input
                type="month"
                id="inventoryPeriodFrom"
                class="form-control"
                value="2026-10"
            >

        </div>

        <!-- PERIOD TO -->
        <div class="col-md-2">

            <label class="form-label">
                Period To
            </label>

            <input
                type="month"
                id="inventoryPeriodTo"
                class="form-control"
                value="<?= date('Y-m'); ?>"
            >

        </div>

        <!-- MATERIAL -->
        <div class="col-md-3">

            <label class="form-label">
                Material
            </label>

            <select
                id="inventoryMaterial"
                class="form-select"
            >

                <option value="">
                    All Materials
                </option>

                <?php foreach ($materials as $material): ?>

                    <option value="<?= html_escape($material->MATERIAL); ?>">

                        <?= html_escape($material->MATERIAL); ?>
                        -
                        <?= html_escape($material->MATERIAL_NAME); ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- SEARCH -->
        <div class="col-md-3">

            <label class="form-label">
                Search
            </label>

            <input
                type="text"
                id="inventorySearch"
                class="form-control"
                placeholder="Search period or material..."
            >

        </div>

        <!-- EXPORT -->
        <div class="col-md-2">

            <button
                type="button"
                class="btn btn-success w-100"
                id="btnExportInventoryExcel"
            >

                <i class="ti ti-file-spreadsheet me-1"></i>

                Export Excel

            </button>

        </div>

    </div>

</div>


<!-- RESULT -->
<div id="inventoryPriceResult">

    <div class="card border-0 shadow-sm">

        <div class="card-body text-center py-5 text-muted">

            Loading data...

        </div>

    </div>

</div>


<!-- PAGINATION -->
<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

    <div
        id="inventoryPriceReportInfo"
        class="small text-muted"
    ></div>

    <div id="inventoryPriceReportPagination"></div>

</div>


<style>

    .inventory-report-wrapper {
        width: 100%;
        overflow-x: auto;
        position: relative;
    }

    .inventory-report-table {
        width: 100%;
        min-width: 1500px;
        border-collapse: separate !important;
        border-spacing: 0;
        font-size: 12px;
        margin-bottom: 0;
    }

    .inventory-report-table thead th {
        position: sticky;
        top: 0;
        z-index: 5;
        background: #f1f4f8;
        color: #475569;
        font-weight: 700;
        border: 1px solid #dbe3ec !important;
        padding: 11px 9px;
        white-space: nowrap;
        text-align: center;
    }

    .inventory-report-table thead th.group-beginning {
        background: #e8eefc;
        color: #1e40af;
    }

    .inventory-report-table thead th.group-incoming {
        background: #e7f7ef;
        color: #166534;
    }

    .inventory-report-table thead th.group-outgoing {
        background: #fff1e8;
        color: #c2410c;
    }

    .inventory-report-table thead th.group-ending {
        background: #e0f2fe;
        color: #075985;
    }

    .inventory-report-table tbody td {
        padding: 10px 9px;
        border-bottom: 1px solid #edf1f5 !important;
        white-space: nowrap;
        vertical-align: middle;
    }

    .inventory-report-table tbody tr:hover td {
        background: #f8fbff;
    }

    .inventory-report-table .period-cell {
        font-weight: 700;
        color: #334155;
    }

    .inventory-report-table .material-cell {
        font-weight: 600;
        color: #0d6efd;
    }

    .inventory-report-table .amount-cell {
        font-weight: 600;
    }

    .inventory-report-table .ending-cell {
        background: #f0f9ff;
        font-weight: 700;
    }

    .inventory-report-table tfoot td {
        padding: 11px 9px;
        background: #f1f5f9;
        border-top: 2px solid #cbd5e1 !important;
        font-weight: 700;
    }

    .inventory-report-table .empty-cell {
        padding: 45px 10px;
        text-align: center;
        color: #94a3b8;
    }

    @media (max-width: 768px) {

        .inventory-report-table {
            font-size: 11px;
        }

    }

</style>


<script>

window.ReportInventoryPrice = (function () {

    let state = {
        page: 1,
        limit: 20
    };

    let initialized = false;
    let searchTimer = null;

    const BASE_URL =
        '<?= base_url(); ?>';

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

    function formatQty(value)
    {
        return formatNumber(value, 2);
    }

    function formatWeight(value)
    {
        return formatNumber(value, 2);
    }

    function formatAmount(value)
    {
        return formatNumber(value, 2);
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

    function getFilters()
    {
        return {
            period_from: $('#inventoryPeriodFrom').val(),
            period_to: $('#inventoryPeriodTo').val(),
            material: $('#inventoryMaterial').val(),
            search: $('#inventorySearch').val()
        };
    }

    function init()
    {
        if (initialized) {
            return;
        }

        initialized = true;

        bindEvents();

        loadData(1);
    }

    function loadData(page = 1)
    {
        state.page = page;

        $('#inventoryPriceResult').html(`
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5 text-muted">
                    <span class="spinner-border spinner-border-sm me-2"></span>
                    Loading inventory price report...
                </div>
            </div>
        `);

        $.ajax({

            url: BASE_URL + 'report-inventory-price/load_inventory_price',

            type: 'GET',

            dataType: 'json',

            data: {
                ...getFilters(),
                page: state.page,
                limit: state.limit
            },

            success: function (res) {

                if (!res || !res.status) {

                    showError('Unable to load report data.');

                    return;
                }

                renderTable(res.rows || []);

                $('#inventoryPriceReportPagination')
                    .html(res.pagination || '');

                const total = Number(res.total || 0);

                $('#inventoryPriceReportInfo').text(
                    'Total: ' +
                    total.toLocaleString('id-ID') +
                    ' records'
                );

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

    function showError(message)
    {
        $('#inventoryPriceResult').html(`
            <div class="alert alert-danger mb-0">
                ${escapeHtml(message)}
            </div>
        `);

        $('#inventoryPriceReportPagination').empty();
        $('#inventoryPriceReportInfo').empty();
    }

    function renderTable(rows)
    {
        const thead = `

            <thead>

                <tr>

                    <th rowspan="2" style="width:100px;">
                        Period
                    </th>

                    <th rowspan="2" style="min-width:150px;">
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

                    <th class="group-beginning">Qty</th>
                    <th class="group-beginning">BW</th>
                    <th class="group-beginning">Amount</th>

                    <th class="group-incoming">Qty</th>
                    <th class="group-incoming">BW</th>
                    <th class="group-incoming">Amount</th>

                    <th class="group-outgoing">Qty</th>
                    <th class="group-outgoing">BW</th>
                    <th class="group-outgoing">Amount</th>

                    <th class="group-ending">Qty</th>
                    <th class="group-ending">BW</th>
                    <th class="group-ending">Amount</th>

                </tr>

            </thead>

        `;

        if (!rows.length) {

            $('#inventoryPriceResult').html(`

                <div class="table-responsive inventory-report-wrapper">

                    <table class="table inventory-report-table">

                        ${thead}

                        <tbody>

                            <tr>
                                <td colspan="16" class="empty-cell">
                                    Data Tidak Ditemukan
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            `);

            return;
        }

        let total = {
            BG_QTY: 0,
            BG_BW: 0,
            BG_AMOUNT: 0,

            IN_QTY: 0,
            IN_BW: 0,
            IN_AMOUNT: 0,

            OUT_QTY: 0,
            OUT_BW: 0,
            OUT_AMOUNT: 0,

            END_QTY: 0,
            END_BW: 0,
            END_AMOUNT: 0
        };

        let body = rows.map(function (row) {

            Object.keys(total).forEach(function (key) {
                total[key] += numberValue(row[key]);
            });

            return `

                <tr>

                    <td class="period-cell">
                        ${formatPeriod(row.YMD)}
                    </td>

                    <td class="material-cell">
                        ${escapeHtml(row.MATERIAL || '-')}
                        <div class="small text-muted">
                            ${escapeHtml(row.MATERIAL_NAME || '')}
                        </div>
                    </td>

                    <td class="text-end">
                        ${formatQty(row.BG_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(row.BG_BW)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatAmount(row.BG_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatQty(row.IN_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(row.IN_BW)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatAmount(row.IN_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatQty(row.OUT_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(row.OUT_BW)}
                    </td>

                    <td class="text-end amount-cell">
                        ${formatAmount(row.OUT_AMOUNT)}
                    </td>

                    <td class="text-end ending-cell">
                        ${formatQty(row.END_QTY)}
                    </td>

                    <td class="text-end ending-cell">
                        ${formatWeight(row.END_BW)}
                    </td>

                    <td class="text-end ending-cell amount-cell">
                        ${formatAmount(row.END_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(row.AVG_BW)}
                    </td>

                    <td class="text-end fw-semibold">
                        ${formatAmount(row.AVG_COST)}
                    </td>

                </tr>

            `;

        }).join('');

        const tfoot = `

            <tfoot>

                <tr>

                    <td colspan="2" class="text-end">
                        Total
                    </td>

                    <td class="text-end">
                        ${formatQty(total.BG_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(total.BG_BW)}
                    </td>

                    <td class="text-end">
                        ${formatAmount(total.BG_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatQty(total.IN_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(total.IN_BW)}
                    </td>

                    <td class="text-end">
                        ${formatAmount(total.IN_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatQty(total.OUT_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(total.OUT_BW)}
                    </td>

                    <td class="text-end">
                        ${formatAmount(total.OUT_AMOUNT)}
                    </td>

                    <td class="text-end">
                        ${formatQty(total.END_QTY)}
                    </td>

                    <td class="text-end">
                        ${formatWeight(total.END_BW)}
                    </td>

                    <td class="text-end">
                        ${formatAmount(total.END_AMOUNT)}
                    </td>

                    <td></td>
                    <td></td>

                </tr>

            </tfoot>

        `;

        $('#inventoryPriceResult').html(`

            <div class="table-responsive inventory-report-wrapper">

                <table class="table inventory-report-table">

                    ${thead}

                    <tbody>
                        ${body}
                    </tbody>

                    ${tfoot}

                </table>

            </div>

        `);
    }

    function exportExcel()
    {
        const params = $.param(getFilters());

        window.open(
            BASE_URL +
            'report-inventory-price/export_excel?' +
            params,
            '_blank'
        );
    }

    function bindEvents()
    {
        $('#inventoryPeriodFrom, #inventoryPeriodTo, #inventoryMaterial')
            .on('change', function () {
                loadData(1);
            });

        $('#inventorySearch').on('input', function () {

            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                loadData(1);
            }, 350);

        });

        $(document).on(
            'click',
            '#inventoryPriceReportPagination a',
            function (e) {

                e.preventDefault();

                const page = Number(
                    $(this).data('inventory-pagination-page')
                );

                if (!page || $(this).parent().hasClass('disabled')) {
                    return;
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

                loadData(page);

            }
        );

        $('#btnExportInventoryExcel').on(
            'click',
            function () {
                exportExcel();
            }
        );
    }

    return {
        init: init,
        loadData: loadData
    };

})();

$(document).ready(function () {

    if (window.ReportInventoryPrice) {
        ReportInventoryPrice.init();
    }

});

</script>
