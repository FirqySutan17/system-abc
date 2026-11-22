
<div class="container-fluid closing-page">

    <!-- PAGE HEADER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div>
                    <h3 class="fw-bold mb-1">
                        Month End Closing Process
                    </h3>
                    <p class="text-muted mb-0">
                        Execute monthly inventory, costing and profit & loss closing procedures.
                    </p>
                </div>
                <div class="mt-3 mt-md-0">
                    <span class="badge bg-light text-dark border px-3 py-2">
                        <i class="ti ti-building me-1"></i>
                        Plant <?= html_escape($plant) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Plant
                    </label>
                    <input type="text"
                           class="form-control bg-light"
                           value="<?= html_escape($plant) ?>"
                           readonly>
                    <small class="text-muted">Fixed plant</small>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Closing Month
                    </label>
                    <input type="month"
                           id="month"
                           class="form-control"
                           min="2026-10">
                    <small class="text-muted">
                        Available from October 2026
                    </small>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Selected Process
                    </label>
                    <div class="form-control bg-light">
                        <span id="selectedCount">4</span> Process Selected
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- PROGRESS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold">Process Progress</span>
                <span id="progressText" class="fw-semibold">0%</span>
            </div>

            <div class="progress closing-progress">
                <div id="processProgress"
                     class="progress-bar bg-danger"
                     role="progressbar"
                     style="width:0%"
                     aria-valuenow="0"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

            <small class="text-muted d-block mt-2" id="progressMessage">
                Ready to start closing process.
            </small>

        </div>
    </div>

    <!-- PROCESS CARDS -->
    <div class="row g-3 closing-process-row">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="process-card selected">
                <div class="process-card-top">
                    <div class="process-icon text-success">
                        <i class="ti ti-package"></i>
                    </div>
                    <input type="checkbox"
                           class="form-check-input process-check"
                           value="inventory_closing"
                           checked>
                </div>

                <div class="process-title">Inventory Closing</div>
                <div class="process-desc">
                    Calculate inventory valuation and ending stock.
                </div>
                <div class="process-card-footer">
                    <span class="process-order">PROCESS 01</span>
                    <span class="process-state">Selected</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="process-card selected">
                <div class="process-card-top">
                    <div class="process-icon text-primary">
                        <i class="ti ti-calculator"></i>
                    </div>
                    <input type="checkbox"
                           class="form-check-input process-check"
                           value="cost_closing"
                           checked>
                </div>

                <div class="process-title">Cost Closing</div>
                <div class="process-desc">
                    Calculate monthly operational costs.
                </div>
                <div class="process-card-footer">
                    <span class="process-order">PROCESS 02</span>
                    <span class="process-state">Selected</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="process-card selected">
                <div class="process-card-top">
                    <div class="process-icon text-dark">
                        <i class="ti ti-chart-line"></i>
                    </div>
                    <input type="checkbox"
                           class="form-check-input process-check"
                           value="sales_pl_closing"
                           checked>
                </div>

                <div class="process-title">Sales P/L Closing</div>
                <div class="process-desc">
                    Generate sales profit and loss calculation.
                </div>
                <div class="process-card-footer">
                    <span class="process-order">PROCESS 03</span>
                    <span class="process-state">Selected</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="process-card selected">
                <div class="process-card-top">
                    <div class="process-icon text-warning">
                        <i class="ti ti-report-money"></i>
                    </div>
                    <input type="checkbox"
                           class="form-check-input process-check"
                           value="pl_closing"
                           checked>
                </div>

                <div class="process-title">P/L Closing</div>
                <div class="process-desc">
                    Finalize monthly profit and loss statement.
                </div>
                <div class="process-card-footer">
                    <span class="process-order">PROCESS 04</span>
                    <span class="process-state">Selected</span>
                </div>
            </div>
        </div>

    </div>

    <!-- NOTICE -->
    <div class="alert alert-warning border-0 mt-4 mb-4">
        <div class="d-flex align-items-start">
            <i class="ti ti-alert-triangle fs-4 me-3"></i>
            <div>
                <strong>Important Notice</strong>
                <div class="small mt-1">
                    Re-running a closing process will recalculate and replace
                    the existing closing result for the selected period.
                    Processes will execute according to the defined order.
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION -->
    <div class="text-center mt-4 mb-4">
        <button type="button"
                id="runProcessBtn"
                class="btn btn-danger btn-lg px-5 shadow-sm">
            <i class="ti ti-player-play me-2"></i>
            Run Closing Process
        </button>
    </div>

    <!-- LOG -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="ti ti-history me-1"></i>
                    Process Activity Log
                </h5>

                <button type="button"
                        id="clearLogBtn"
                        class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-trash me-1"></i>
                    Clear Log
                </button>
            </div>
        </div>

        <div class="card-body closing-log-body"
             id="processLog">

            <div class="closing-log-empty text-center text-muted py-5">
                <i class="ti ti-clipboard-list fs-1 d-block mb-2"></i>
                No closing activity yet.
            </div>

        </div>

    </div>

</div>

<style>
.closing-page {
    padding-bottom: 25px;
}

.closing-page .card {
    border-radius: 12px;
}

.closing-page .form-label {
    font-size: 13px;
    color: #344054;
    margin-bottom: 7px;
}

.closing-progress {
    height: 10px;
    border-radius: 20px;
    background: #edf0f4;
    overflow: hidden;
}

.closing-progress .progress-bar {
    border-radius: 20px;
    transition: width .35s ease;
}

.closing-process-row {
    align-items: stretch;
}

.process-card {
    height: 100%;
    min-height: 205px;
    padding: 20px;
    border: 1px solid #e7eaf0;
    border-radius: 12px;
    background: #fff;
    transition: all .2s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
}

.process-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(16, 24, 40, .07);
}

.process-card.selected {
    border: 1.5px solid #dc3545;
    background: #fffafa;
}

.process-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 17px;
}

.process-icon {
    font-size: 30px;
    line-height: 1;
}

.process-card .form-check-input {
    width: 18px;
    height: 18px;
    margin: 0;
    cursor: pointer;
}

.process-title {
    font-size: 15px;
    font-weight: 700;
    color: #263238;
    margin-bottom: 7px;
}

.process-desc {
    font-size: 12px;
    color: #7b8492;
    line-height: 1.6;
    flex: 1;
}

.process-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #edf0f4;
    padding-top: 12px;
    margin-top: 17px;
}

.process-order {
    font-size: 10px;
    font-weight: 700;
    color: #98a2b3;
    letter-spacing: .5px;
}

.process-state {
    font-size: 11px;
    font-weight: 600;
    color: #98a2b3;
}

.process-card.selected .process-state {
    color: #dc3545;
}

.closing-log-body {
    min-height: 180px;
    max-height: 400px;
    overflow-y: auto;
}

.closing-log-empty {
    font-size: 13px;
}

.closing-log-entry {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 4px;
    border-bottom: 1px solid #edf0f4;
}

.closing-log-entry:last-child {
    border-bottom: 0;
}

.closing-log-icon {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 14px;
}

.closing-log-icon.process {
    color: #0d6efd;
    background: #eaf2ff;
}

.closing-log-icon.success {
    color: #198754;
    background: #e9f7ef;
}

.closing-log-icon.error {
    color: #dc3545;
    background: #fff0f0;
}

.closing-log-content {
    flex: 1;
    min-width: 0;
}

.closing-log-message {
    font-size: 13px;
    color: #344054;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.closing-log-time {
    font-size: 11px;
    color: #98a2b3;
    margin-top: 3px;
}

#runProcessBtn {
    min-width: 240px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
}

#runProcessBtn:disabled {
    cursor: not-allowed;
    opacity: .75;
}

@media (max-width: 767px) {
    .process-card {
        min-height: 185px;
    }

    #runProcessBtn {
        width: 100%;
    }
}
</style>

<script>
$(document).ready(function () {

    const closingUrl = "<?= site_url('closing-process/run') ?>";
    const csrfName = "<?= $this->security->get_csrf_token_name() ?>";
    const csrfHash = "<?= $this->security->get_csrf_hash() ?>";

    // Default month
    const now = new Date();

    $('#month').val(
        now.getFullYear() + '-' +
        String(now.getMonth() + 1).padStart(2, '0')
    );

    updateSelectedCount();

    // Update selected card
    $(document).on('change', '.process-check', function () {
        const card = $(this).closest('.process-card');
        const selected = $(this).is(':checked');

        card.toggleClass('selected', selected);
        card.find('.process-state').text(
            selected ? 'Selected' : 'Not Selected'
        );

        updateSelectedCount();
    });

    function updateSelectedCount() {
        $('#selectedCount').text($('.process-check:checked').length);
    }

    function escapeHtml(value) {
        return $('<div/>').text(value == null ? '' : value).html();
    }

    function addLog(message, type, time) {

        const config = {
            process: {
                icon: 'ti-loader',
                label: 'PROCESS'
            },
            success: {
                icon: 'ti-check',
                label: 'SUCCESS'
            },
            error: {
                icon: 'ti-x',
                label: 'ERROR'
            }
        };

        const item = config[type] || config.process;

        const html = `
            <div class="closing-log-entry">
                <div class="closing-log-icon ${type}">
                    <i class="ti ${item.icon}"></i>
                </div>
                <div class="closing-log-content">
                    <div class="closing-log-message">
                        ${escapeHtml(message)}
                    </div>
                    <div class="closing-log-time">
                        ${escapeHtml(time || new Date().toLocaleString())}
                    </div>
                </div>
                <span class="badge ${
                    type === 'success' ? 'bg-success' :
                    type === 'error' ? 'bg-danger' : 'bg-primary'
                }">${item.label}</span>
            </div>
        `;

        $('.closing-log-empty').remove();
        $('#processLog').append(html);

        $('#processLog').scrollTop(
            $('#processLog')[0].scrollHeight
        );
    }

    function updateProgress(percent, message) {

        percent = Math.max(0, Math.min(100, percent));

        $('#processProgress')
            .css('width', percent + '%')
            .attr('aria-valuenow', percent);

        $('#progressText').text(percent + '%');
        $('#progressMessage').text(message || '');
    }

    function setLoading(loading) {

        $('#runProcessBtn').prop('disabled', loading);

        $('.process-check, #month').prop('disabled', loading);

        if (loading) {
            $('#runProcessBtn').html(
                '<span class="spinner-border spinner-border-sm me-2"></span>' +
                'Processing...'
            );
        } else {
            $('#runProcessBtn').html(
                '<i class="ti ti-player-play me-2"></i>' +
                'Run Closing Process'
            );
        }
    }

    function resetProgress() {
        updateProgress(0, 'Preparing closing process...');
    }

    $('#clearLogBtn').on('click', function () {
        if ($('#runProcessBtn').prop('disabled')) {
            return;
        }

        $('#processLog').html(
            '<div class="closing-log-empty text-center text-muted py-5">' +
                '<i class="ti ti-clipboard-list fs-1 d-block mb-2"></i>' +
                'No closing activity yet.' +
            '</div>'
        );

        resetProgress();
    });

    $('#runProcessBtn').on('click', function () {

        const month = $('#month').val();

        const selected = $('.process-check:checked').map(function () {
            return this.value;
        }).get();

        if (!month) {
            addLog('Closing month must be selected.', 'error');
            return;
        }

        if (month < '2026-10') {
            addLog('Closing period starts from October 2026.', 'error');
            return;
        }

        if (selected.length === 0) {
            addLog('Please select at least one closing process.', 'error');
            return;
        }

        const confirmation =
            'Are you sure you want to run the selected closing process?\n\n' +
            'Plant: 0001\n' +
            'Closing Month: ' + month + '\n' +
            'Selected Processes: ' + selected.length + '\n\n' +
            'Existing closing results for this period may be recalculated.';

        if (!confirm(confirmation)) {
            return;
        }

        $('#processLog').empty();
        resetProgress();
        setLoading(true);

        const postData = {
            month: month,
            process: selected
        };

        postData[csrfName] = csrfHash;

        $.ajax({
            url: closingUrl,
            type: 'POST',
            data: postData,
            dataType: 'json',

            success: function (res) {

                const logs = res.logs || [];
                const total = selected.length;

                let completed = 0;

                logs.forEach(function (log) {

                    const type = log.status || 'process';

                    addLog(
                        log.message,
                        type,
                        log.finished_at || log.started_at
                    );

                    if (type === 'success' || type === 'error') {
                        completed++;
                    }

                    updateProgress(
                        Math.round((completed / total) * 100),
                        completed + ' of ' + total + ' process completed.'
                    );
                });

                if (res.status) {
                    updateProgress(100, 'All selected closing processes completed.');
                } else {
                    updateProgress(
                        Math.round((completed / total) * 100),
                        'Closing stopped because a process failed.'
                    );
                }

                if (res.message) {
                    addLog(
                        res.message,
                        res.status ? 'success' : 'error'
                    );
                }
            },

            error: function (xhr) {

                let message = 'Server error occurred.';

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                addLog(message, 'error');
                updateProgress(0, 'Closing process failed.');
            },

            complete: function () {
                setLoading(false);
            }
        });

    });

});
</script>
