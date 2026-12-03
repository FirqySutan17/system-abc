<div class="container-fluid">
    <div class="card w-100">
        <div class="card-body">

            <h5 class="card-title fw-semibold mb-4">PO - INVENTORY</h5>

            <div class="row mb-3 g-2">

                <div class="col-md-4">
                    <input
                        id="search"
                        type="text"
                        class="form-control"
                        placeholder="Cari PO, Supplier, Material...">
                </div>

                <div class="col-md-2">
                    <select
                        id="statusFilter"
                        class="form-control">

                        <option value="">
                            Semua Status
                        </option>

                        <option value="OPEN">
                            OPEN
                        </option>

                        <option value="PARTIAL">
                            PARTIAL
                        </option>

                        <option value="RECEIVED">
                            RECEIVED
                        </option>

                    </select>
                </div>

                <div class="col-md-2">
                    <input
                        type="date"
                        id="dateFrom"
                        class="form-control">
                </div>

                <div class="col-md-2">
                    <input
                        type="date"
                        id="dateTo"
                        class="form-control">
                </div>

                <div class="col-md-2 text-end">

                    <button
                        id="btnAdd"
                        class="btn btn-primary w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#poAdd">

                        <i class="ti ti-plus"></i>

                        Tambah PO

                    </button>

                </div>

            </div>

            <!-- Table -->
             <div class="table-box position-relative">

                <div id="tableLoading" class="table-loading d-none">
                    <div class="loading-card">
                        <div class="spinner-border text-primary"></div>
                        <div class="mt-3 fw-semibold">Memuat data...</div>
                        <small class="text-muted">Mohon tunggu sesaat</small>
                    </div>
                </div>

                <div class="tableWrapper">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle table-modern" id="mainTable">

                            <thead>
                                <tr>
                                    <th style="text-align: center; vertical-align: middle">PLANT</th>
                                    <th style="text-align: center; vertical-align: middle">PO</th>
                                    <th style="text-align: center; vertical-align: middle">TANGGAL</th>
                                    <th style="text-align: center; vertical-align: middle">SUPPLIER</th>
                                    <th style="text-align: center; vertical-align: middle">MATERIAL</th>
                                    <th style="text-align: center; vertical-align: middle">EKOR / BERAT</th>
                                    <th style="text-align: center; vertical-align: middle">AKTUAL</th>
                                    <th style="text-align: center; vertical-align: middle">TRUCK</th>
                                    <th style="text-align: center; vertical-align: middle">STATUS</th>
                                    <th class="text-center">#</th>
                                </tr>
                            </thead>

                            <tbody id="table-body"></tbody>

                        </table>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-between mt-3">
                <div id="info"></div>
                <div id="pagination"></div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL ADD PO -->
<style>
    .po-section-card{
        border:1px solid #e9ecef;
        border-radius:16px;
        padding:20px;
        background:#fff;
        box-shadow:0 2px 10px rgba(0,0,0,.04);
        margin-bottom:18px;
    }

    .po-section-title{
        font-size:15px;
        font-weight:700;
        color:#1e325f;
        margin-bottom:18px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .po-label{
        font-size:13px;
        font-weight:600;
        margin-bottom:6px;
        color:#495057;
    }

    .po-input{
        border-radius:10px !important;
        min-height:42px;
    }

    .po-input:focus{
        border-color:#1e4db7;
        box-shadow:0 0 0 .15rem rgba(30,77,183,.15);
    }

    .po-table thead th{
        background:#1e325f;
        color:#fff;
        font-size:13px;
        font-weight:600;
        text-align:center;
        vertical-align:middle;
        border:none;
        padding:12px 10px;
    }

    .po-table tbody td{
        vertical-align:middle;
    }

    .po-summary{
        background:#f8f9fb;
        border:1px solid #e9ecef;
        border-radius:14px;
        padding:18px;
    }

    .summary-item{
        display:flex;
        justify-content:space-between;
        margin-bottom:8px;
        font-size:13px;
    }

    .summary-item:last-child{
        margin-bottom:0;
    }

    .summary-value{
        font-weight:700;
    }

    .summary-ok{
        color:#198754;
    }

    .summary-over{
        color:#dc3545;
    }

    .btn-modern{
        border-radius:10px;
        min-height:42px;
        font-weight:600;
    }

    .modal-content{
        border:none;
        border-radius:20px;
        overflow:hidden;
    }

    .modal-header{
        background:#1e325f;
        color:#fff;
        border:none;
        padding:18px 22px;
    }

    .modal-header .btn-close{
        filter:brightness(0) invert(1);
    }

    .modal-footer{
        border-top:1px solid #edf0f2;
        padding:18px 22px;
    }

    @media(max-width:768px){

        .po-section-card{
            padding:15px;
        }

        .po-table{
            min-width:900px;
        }
    }
</style>

<!-- MODAL CREATE PO -->
<div class="modal fade" id="poAdd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="fpoAdd">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title mb-0" style="color:#fff">
                        PURCHASE ORDER - CREATE
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <!-- ================= HEADER ================= -->
                    <div class="po-section-card">

                        <div class="po-section-title">
                            <span>
                                <i class="ti ti-package me-1"></i>
                                PO INFORMATION
                            </span>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="po-label">Plant *</label>

                                <select
                                    id="plantAdd"
                                    class="form-control po-input"
                                    required>
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddenPlantAdd"
                                    name="PLANT">
                            </div>

                            <div class="col-md-4">
                                <label class="po-label">No. PO</label>

                                <input
                                    type="text"
                                    id="PO_ADD_AUTO"
                                    class="form-control po-input"
                                    readonly
                                    placeholder="Otomatis"
                                    style="background:#f5f6f8">
                            </div>

                            <div class="col-md-4">
                                <label class="po-label">Tanggal PO *</label>

                                <input
                                    type="date"
                                    name="PO_DATE"
                                    class="form-control po-input"
                                    value="<?= date('Y-m-d'); ?>"
                                    required>
                            </div>

                            <div class="col-md-4">
                                <label class="po-label">Tipe PO *</label>

                                <select
                                    id="typeAdd"
                                    class="form-control po-input"
                                    required>
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddenTypeAdd"
                                    name="TYPE">
                            </div>

                            <div class="col-md-4">
                                <label class="po-label">Supplier *</label>

                                <select
                                    id="supplierAdd"
                                    class="form-control po-input"
                                    required>
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddensupplierAdd"
                                    name="SUPPLIER">
                            </div>

                            <div class="col-md-4">
                                <label class="po-label">Material *</label>

                                <select
                                    id="materialAdd"
                                    class="form-control po-input"
                                    required>
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddenMaterialAdd"
                                    name="MATERIAL">
                            </div>

                            <!-- ================= JANTAN & BETINA ================= -->
                            <div class="col-md-12">
                                <div class="po-section-card mt-2">

                                    <div class="po-section-title">
                                        <span>
                                            <i class="ti ti-scale me-1"></i>
                                            JANTAN & BETINA (QTY & BW)
                                        </span>
                                    </div>

                                    <div class="row g-3">

                                        <!-- JANTAN QTY -->
                                        <div class="col-md-3">
                                            <label class="po-label">Qty (Jantan)</label>
                                            <input
                                                type="text"
                                                id="masterJantanQty"
                                                name="JANTAN_QTY"
                                                class="form-control po-input decimal-input"
                                                placeholder="0,00">
                                        </div>

                                        <!-- JANTAN BW -->
                                        <div class="col-md-3">
                                            <label class="po-label">Berat (Jantan)</label>
                                            <input
                                                type="text"
                                                id="masterJantanBw"
                                                name="JANTAN_BW"
                                                class="form-control po-input decimal-input"
                                                placeholder="0,00">
                                        </div>

                                        <!-- BETINA QTY -->
                                        <div class="col-md-3">
                                            <label class="po-label">Qty (Betina)</label>
                                            <input
                                                type="text"
                                                id="masterBetinaQty"
                                                name="BETINA_QTY"
                                                class="form-control po-input decimal-input"
                                                placeholder="0,00">
                                        </div>

                                        <!-- BETINA BW -->
                                        <div class="col-md-3">
                                            <label class="po-label">Berat (Betina)</label>
                                            <input
                                                type="text"
                                                id="masterBetinaBw"
                                                name="BETINA_BW"
                                                class="form-control po-input decimal-input"
                                                placeholder="0,00">
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- ================= END JANTAN & BETINA ================= -->

                            <div class="col-md-3">
                                <label class="po-label">Qty / Ekor *</label>

                                <input
                                    type="text"
                                    id="masterJumlah"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Berat / BW *</label>

                                <input
                                    type="text"
                                    id="masterBerat"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Avg BW</label>

                                <input
                                    type="text"
                                    id="masterAvgBw"
                                    name="AVG_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Harga *</label>

                                <input
                                    type="text"
                                    id="masterHarga"
                                    class="form-control po-input rupiah-input"
                                    placeholder="0">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Mati (Qty)</label>

                                <input
                                    type="text"
                                    id="masterMatiQty"
                                    name="MATI_QTY"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Mati (BW)</label>

                                <input
                                    type="text"
                                    id="masterMatiBw"
                                    name="MATI_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Actual Hasil Timbang</label>

                                <input
                                    type="text"
                                    id="masterActualTimbang"
                                    name="ACTUAL_HASIL_TIMBANG"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Susut (BW)</label>

                                <input
                                    type="text"
                                    id="masterSusutBw"
                                    name="SUSUT_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Claim Qty</label>

                                <input
                                    type="text"
                                    id="masterClaimQty"
                                    name="CLAIM_QTY"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Claim BW</label>

                                <input
                                    type="text"
                                    id="masterClaimBw"
                                    name="CLAIM_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Total Terima Qty</label>

                                <input
                                    type="text"
                                    id="masterTerimaQty"
                                    name="TOTAL_TERIMA_QTY"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Total Terima BW</label>

                                <input
                                    type="text"
                                    id="masterTerimaBw"
                                    name="TOTAL_TERIMA_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">BW (Final)</label>

                                <input
                                    type="text"
                                    id="masterBayarBw"
                                    name="TOTAL_BAYAR_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Total bayar *</label>

                                <input
                                    type="text"
                                    id="masterTotal"
                                    class="form-control po-input rupiah-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0">
                            </div>

                            <!-- ================= DOWN PAYMENT ================= -->
                            <div class="col-md-6">
                                <label class="po-label">Down Payment (DP)</label>
                                <input
                                    type="text"
                                    id="dpAmountAdd"
                                    name="DP_AMOUNT"
                                    class="form-control po-input rupiah-input"
                                    placeholder="0">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Tanggal DP</label>
                                <input
                                    type="date"
                                    id="dpDateAdd"
                                    name="DP_DATE"
                                    class="form-control po-input">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Metode Pembayaran DP</label>
                                <select
                                    id="dpPaymentMethodAdd"
                                    name="DP_PAYMENT_METHOD"
                                    class="form-control po-input">
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="CASH">CASH</option>
                                    <option value="TRANSFER">TRANSFER</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">No. Slip DP</label>
                                <input
                                    type="text"
                                    id="dpSlipNoAdd"
                                    name="DP_SLIP_NO"
                                    class="form-control po-input"
                                    placeholder="Input nomor slip">
                            </div>
                            <!-- ================= END DOWN PAYMENT ================= -->

                            <div class="col-md-6">
                                <label class="po-label">No Truck</label>

                                <input
                                    type="text"
                                    id="masterTruck"
                                    class="form-control po-input"
                                    placeholder="Input truck number">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Driver</label>

                                <input
                                    type="text"
                                    id="masterDriver"
                                    class="form-control po-input"
                                    placeholder="Input driver name">
                            </div>

                            <div class="col-md-12">
                                <label class="po-label">Remark</label>

                                <textarea
                                    name="REMARK"
                                    rows="2"
                                    class="form-control po-input"
                                    placeholder="Input remark..."></textarea>
                            </div>

                        </div>
                    </div>

                    <!-- ================= DETAIL ================= -->
                    <!-- <div class="po-section-card">

                        <div class="po-section-title">

                            <span>
                                <i class="ti ti-list-details me-1"></i>
                                CUSTOMER DETAIL
                            </span>

                            <button
                                type="button"
                                class="btn btn-success btn-sm btn-modern"
                                id="addDetailRowAdd">

                                <i class="ti ti-plus"></i>
                                Add Detail
                            </button>
                        </div>

                        <div class="tableWrapper">
                            <div class="table-responsive">

                                <table
                                    class="table table-bordered po-table"
                                    id="poDetailTableAdd">

                                    <thead>
                                        <tr>
                                            <th style="width:25%">Customer</th>
                                            <th>Jumlah</th>
                                            <th>Berat</th>
                                            <th>Harga</th>
                                            <th>Total</th>
                                            <th style="width:60px">#</th>
                                        </tr>
                                    </thead>

                                    <tbody></tbody>

                                </table>

                            </div>
                        </div>

                        <div class="po-summary mt-3">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="summary-item">
                                        <span>Master Jumlah</span>
                                        <span
                                            class="summary-value"
                                            id="sumMasterJumlah">
                                            0.00
                                        </span>
                                    </div>

                                    <div class="summary-item">
                                        <span>Used Jumlah</span>
                                        <span
                                            class="summary-value"
                                            id="sumDetailJumlah">
                                            0.00
                                        </span>
                                    </div>

                                    <div class="summary-item">
                                        <span>Remaining Jumlah</span>
                                        <span
                                            class="summary-value summary-ok"
                                            id="remainingJumlah">
                                            0.00
                                        </span>
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="summary-item">
                                        <span>Master Berat</span>
                                        <span
                                            class="summary-value"
                                            id="sumMasterBerat">
                                            0.00
                                        </span>
                                    </div>

                                    <div class="summary-item">
                                        <span>Used Berat</span>
                                        <span
                                            class="summary-value"
                                            id="sumDetailBerat">
                                            0.00
                                        </span>
                                    </div>

                                    <div class="summary-item">
                                        <span>Remaining Berat</span>
                                        <span
                                            class="summary-value summary-ok"
                                            id="remainingBerat">
                                            0.00
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div> -->

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light btn-modern"
                        data-bs-dismiss="modal">

                        Close
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-modern">

                        <i class="ti ti-device-floppy me-1"></i>
                        Save PO
                    </button>

                </div>

            </div>

        </form>
    </div>
</div>

<!-- MODAL EDIT PO -->
<div class="modal fade" id="poEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <form id="fpoEdit">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title mb-0" style="color:#fff">
                        PURCHASE ORDER - EDIT
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <!-- ================= HEADER ================= -->

                    <div class="po-section-card">

                        <div class="po-section-title">
                            <span>
                                <i class="ti ti-package me-1"></i>
                                PO INFORMATION
                            </span>
                        </div>

                        <input
                            type="hidden"
                            id="orig_po">

                        <div class="row g-3">

                            <div class="col-md-4">

                                <label class="po-label">
                                    Plant *
                                </label>

                                <input
                                    type="text"
                                    id="PLANT_NAME_EDIT"
                                    class="form-control po-input"
                                    readonly
                                    style="background:#f5f6f8">

                                <input
                                    type="hidden"
                                    id="PLANT_EDIT">

                            </div>

                            <div class="col-md-4">

                                <label class="po-label">
                                    No. PO
                                </label>

                                <input
                                    type="text"
                                    id="PO_EDIT_AUTO"
                                    class="form-control po-input"
                                    readonly
                                    style="background:#f5f6f8">

                            </div>

                            <div class="col-md-4">

                                <label class="po-label">
                                    Tanggal PO *
                                </label>

                                <input
                                    type="date"
                                    name="PO_DATE"
                                    class="form-control po-input">

                            </div>

                            <div class="col-md-4">

                                <label class="po-label">
                                    Tipe PO *
                                </label>

                                <select
                                    id="typeEdit"
                                    class="form-control po-input">
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddenTypeEdit">

                            </div>

                            <div class="col-md-4">

                                <label class="po-label">
                                    Supplier *
                                </label>

                                <select
                                    id="supplierEdit"
                                    class="form-control po-input">
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddensupplierEdit">

                            </div>

                            <div class="col-md-4">

                                <label class="po-label">
                                    Material *
                                </label>

                                <select
                                    id="materialEdit"
                                    class="form-control po-input">
                                </select>

                                <input
                                    type="hidden"
                                    id="hiddenMaterialEdit">

                            </div>

                            <!-- ================= JANTAN & BETINA ================= -->
                            <div class="po-section-card">

                                <div class="po-section-title">
                                    <span>
                                        <i class="ti ti-scale me-1"></i>
                                        JANTAN &amp; BETINA (QTY &amp; BW)
                                    </span>
                                </div>

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <label class="po-label">Qty (Jantan)</label>
                                        <input
                                            type="text"
                                            id="masterJantanQtyEdit"
                                            class="form-control po-input decimal-input"
                                            placeholder="0,00">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="po-label">Berat (Jantan)</label>
                                        <input
                                            type="text"
                                            id="masterJantanBwEdit"
                                            class="form-control po-input decimal-input"
                                            placeholder="0,00">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="po-label">Qty (Betina)</label>
                                        <input
                                            type="text"
                                            id="masterBetinaQtyEdit"
                                            class="form-control po-input decimal-input"
                                            placeholder="0,00">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="po-label">Berat (Betina)</label>
                                        <input
                                            type="text"
                                            id="masterBetinaBwEdit"
                                            class="form-control po-input decimal-input"
                                            placeholder="0,00">
                                    </div>

                                </div>

                            </div>
                            <!-- ================= END JANTAN & BETINA ================= -->

                            <div class="col-md-3">

                                <label class="po-label">
                                    Qty / Ekor *
                                </label>

                                <input
                                    type="text"
                                    id="masterJumlahEdit"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Berat / BW *
                                </label>

                                <input
                                    type="text"
                                    id="masterBeratEdit"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Avg BW
                                </label>

                                <input
                                    type="text"
                                    id="masterAvgBwEdit"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Harga *
                                </label>

                                <input
                                    type="text"
                                    id="masterHargaEdit"
                                    class="form-control po-input rupiah-input"
                                    placeholder="0">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Mati (Qty)
                                </label>

                                <input
                                    type="text"
                                    id="masterMatiQtyEdit"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Mati (BW)
                                </label>

                                    <input
                                        type="text"
                                        id="masterMatiBwEdit"
                                        name="MATI_BW"
                                        class="form-control po-input decimal-input"
                                        readonly
                                        style="background:#f5f6f8"
                                        placeholder="0,00">

                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Actual Hasil Timbang</label>

                                <input
                                    type="text"
                                    id="masterActualTimbangEdit"
                                    name="ACTUAL_HASIL_TIMBANG"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Susut (BW)
                                </label>

                                <input
                                    type="text"
                                    id="masterSusutBwEdit"
                                    name="SUSUT_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Claim Qty</label>

                                <input
                                    type="text"
                                    id="masterClaimQtyEdit"
                                    name="CLAIM_QTY"
                                    class="form-control po-input decimal-input"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">
                                <label class="po-label">Claim BW</label>

                                <input
                                    type="text"
                                    id="masterClaimBwEdit"
                                    name="CLAIM_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Total Terima Qty
                                </label>

                                <input
                                    type="text"
                                    id="masterTerimaQtyEdit"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-3">

                                <label class="po-label">
                                    Total Terima BW
                                </label>

                                <input
                                    type="text"
                                    id="masterTerimaBwEdit"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">

                            </div>

                            <div class="col-md-6">
                                <label class="po-label">BW (Final)</label>

                                <input
                                    type="text"
                                    id="masterBayarBwEdit"
                                    name="TOTAL_BAYAR_BW"
                                    class="form-control po-input decimal-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0,00">
                            </div>

                            <div class="col-md-6">

                                <label class="po-label">
                                    Total *
                                </label>

                                <input
                                    type="text"
                                    id="masterTotalEdit"
                                    class="form-control po-input rupiah-input"
                                    readonly
                                    style="background:#f5f6f8"
                                    placeholder="0">

                            </div>

                            <!-- ================= DOWN PAYMENT ================= -->
                            <div class="col-md-6">
                                <label class="po-label">Down Payment (DP)</label>
                                <input
                                    type="text"
                                    id="dpAmountEdit"
                                    name="DP_AMOUNT"
                                    class="form-control po-input rupiah-input"
                                    placeholder="0">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Tanggal DP</label>
                                <input
                                    type="date"
                                    id="dpDateEdit"
                                    name="DP_DATE"
                                    class="form-control po-input">
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">Metode Pembayaran DP</label>
                                <select
                                    id="dpPaymentMethodEdit"
                                    name="DP_PAYMENT_METHOD"
                                    class="form-control po-input">
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="CASH">CASH</option>
                                    <option value="TRANSFER">TRANSFER</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="po-label">No. Slip DP</label>
                                <input
                                    type="text"
                                    id="dpSlipNoEdit"
                                    name="DP_SLIP_NO"
                                    class="form-control po-input"
                                    placeholder="Input nomor slip">
                            </div>
                            <!-- ================= END DOWN PAYMENT ================= -->

                            <div class="col-md-6">

                                <label class="po-label">
                                    No Truck
                                </label>

                                <input
                                    type="text"
                                    id="masterTruckEdit"
                                    class="form-control po-input"
                                    placeholder="Input truck number">

                            </div>

                            <div class="col-md-6">

                                <label class="po-label">
                                    Driver
                                </label>

                                <input
                                    type="text"
                                    id="masterDriverEdit"
                                    class="form-control po-input"
                                    placeholder="Input driver name">

                            </div>

                            <div class="col-md-12">

                                <label class="po-label">
                                    Remark
                                </label>

                                <textarea
                                    name="REMARK"
                                    rows="2"
                                    class="form-control po-input"
                                    placeholder="Input remark..."></textarea>

                            </div>

                        </div>

                    </div>

                    <!-- ================= DETAIL ================= -->

                    <!--
                    <div class="po-section-card">

                        <div class="po-section-title">

                            <span>
                                <i class="ti ti-list-details me-1"></i>
                                CUSTOMER DETAIL
                            </span>

                            <button
                                type="button"
                                class="btn btn-success btn-sm btn-modern"
                                id="addDetailRowEdit">

                                <i class="ti ti-plus"></i>
                                Add Detail
                            </button>

                        </div>

                        <div class="tableWrapper">

                            <div class="table-responsive">

                                <table
                                    class="table table-bordered po-table"
                                    id="poDetailTableEdit">

                                    <thead>

                                        <tr>

                                            <th style="width:25%">
                                                Customer
                                            </th>

                                            <th>
                                                Jumlah
                                            </th>

                                            <th>
                                                Berat
                                            </th>

                                            <th>
                                                Harga
                                            </th>

                                            <th>
                                                Total
                                            </th>

                                            <th style="width:60px">
                                                #
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody></tbody>

                                </table>

                            </div>

                        </div>

                        <div class="po-summary mt-3">

                            <div class="row">

                                <div class="col-md-6">

                                    <div class="summary-item">

                                        <span>
                                            Master Jumlah
                                        </span>

                                        <span
                                            class="summary-value"
                                            id="sumMasterJumlahEdit">

                                            0.00

                                        </span>

                                    </div>

                                    <div class="summary-item">

                                        <span>
                                            Used Jumlah
                                        </span>

                                        <span
                                            class="summary-value"
                                            id="sumDetailJumlahEdit">

                                            0.00

                                        </span>

                                    </div>

                                    <div class="summary-item">

                                        <span>
                                            Remaining Jumlah
                                        </span>

                                        <span
                                            class="summary-value summary-ok"
                                            id="remainingJumlahEdit">

                                            0.00

                                        </span>

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="summary-item">

                                        <span>
                                            Master Berat
                                        </span>

                                        <span
                                            class="summary-value"
                                            id="sumMasterBeratEdit">

                                            0.00

                                        </span>

                                    </div>

                                    <div class="summary-item">

                                        <span>
                                            Used Berat
                                        </span>

                                        <span
                                            class="summary-value"
                                            id="sumDetailBeratEdit">

                                            0.00

                                        </span>

                                    </div>

                                    <div class="summary-item">

                                        <span>
                                            Remaining Berat
                                        </span>

                                        <span
                                            class="summary-value summary-ok"
                                            id="remainingBeratEdit">

                                            0.00

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                    -->
                                    </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light btn-modern"
                        data-bs-dismiss="modal">

                        Close

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary btn-modern">

                        <i class="ti ti-device-floppy me-1"></i>
                        Update PO

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- MODAL DETAIL VIEW PO -->
<div class="modal fade" id="poDetailView" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title mb-0" style="color:#fff">
                    PURCHASE ORDER - DETAIL
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>


            <div class="modal-body">

                <!-- ================= PO INFORMATION ================= -->

                <div class="po-section-card">

                    <div class="po-section-title">

                        <span>
                            <i class="ti ti-package me-1"></i>
                            PO INFORMATION
                        </span>

                    </div>


                    <div class="row g-3">

                        <!-- PLANT -->

                        <div class="col-md-4">

                            <label class="po-label">
                                Plant
                            </label>

                            <input
                                type="text"
                                id="detailPlant"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- PO -->

                        <div class="col-md-4">

                            <label class="po-label">
                                No. PO
                            </label>

                            <input
                                type="text"
                                id="detailPO"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- DATE -->

                        <div class="col-md-4">

                            <label class="po-label">
                                Tanggal PO
                            </label>

                            <input
                                type="text"
                                id="detailPODate"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- TYPE -->

                        <div class="col-md-4">

                            <label class="po-label">
                                Tipe PO
                            </label>

                            <input
                                type="text"
                                id="detailPOType"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- SUPPLIER -->

                        <div class="col-md-4">

                            <label class="po-label">
                                Supplier
                            </label>

                            <input
                                type="text"
                                id="detailSupplier"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- MATERIAL -->

                        <div class="col-md-4">

                            <label class="po-label">
                                Material
                            </label>

                            <input
                                type="text"
                                id="detailMaterial"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>

                        <!-- ================= JANTAN & BETINA - DETAIL VIEW ================= -->
                        <div class="po-section-card">
                            <div class="po-section-title">
                                <span>
                                    <i class="ti ti-scale me-1"></i>
                                    JANTAN &amp; BETINA (QTY &amp; BW)
                                </span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="po-label">Qty (Jantan)</label>
                                    <input
                                        type="text"
                                        id="detailJantanQty"
                                        class="form-control po-input detail-view-input"
                                        readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="po-label">Berat (Jantan)</label>
                                    <input
                                        type="text"
                                        id="detailJantanBw"
                                        class="form-control po-input detail-view-input"
                                        readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="po-label">Qty (Betina)</label>
                                    <input
                                        type="text"
                                        id="detailBetinaQty"
                                        class="form-control po-input detail-view-input"
                                        readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="po-label">Berat (Betina)</label>
                                    <input
                                        type="text"
                                        id="detailBetinaBw"
                                        class="form-control po-input detail-view-input"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <!-- ================= END JANTAN & BETINA - DETAIL VIEW ================= -->


                        <!-- QTY -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Qty / Ekor
                            </label>

                            <input
                                type="text"
                                id="detailJumlah"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- BERAT -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Berat / BW
                            </label>

                            <input
                                type="text"
                                id="detailBerat"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- AVG BW -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Avg BW
                            </label>

                            <input
                                type="text"
                                id="detailAvgBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- HARGA -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Harga
                            </label>

                            <input
                                type="text"
                                id="detailHarga"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- MATI QTY -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Mati (Qty)
                            </label>

                            <input
                                type="text"
                                id="detailMatiQty"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- MATI BW -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Mati (BW)
                            </label>

                            <input
                                type="text"
                                id="detailMatiBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- ACTUAL -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Actual Hasil Timbang
                            </label>

                            <input
                                type="text"
                                id="detailActualTimbang"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- SUSUT -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Susut (BW)
                            </label>

                            <input
                                type="text"
                                id="detailSusutBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- CLAIM QTY -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Claim Qty
                            </label>

                            <input
                                type="text"
                                id="detailClaimQty"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- CLAIM BW -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Claim BW
                            </label>

                            <input
                                type="text"
                                id="detailClaimBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- TOTAL TERIMA QTY -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Total Terima Qty
                            </label>

                            <input
                                type="text"
                                id="detailTerimaQty"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- TOTAL TERIMA BW -->

                        <div class="col-md-3">

                            <label class="po-label">
                                Total Terima BW
                            </label>

                            <input
                                type="text"
                                id="detailTerimaBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- BW FINAL -->

                        <div class="col-md-6">

                            <label class="po-label">
                                BW (Final)
                            </label>

                            <input
                                type="text"
                                id="detailBayarBw"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- TOTAL -->

                        <div class="col-md-6">

                            <label class="po-label">
                                Total
                            </label>

                            <input
                                type="text"
                                id="detailTotal"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- DOWN PAYMENT & PAYMENT SUMMARY -->

                        <div class="col-md-6">
                            <label class="po-label">Down Payment (DP)</label>
                            <input type="text" id="detailDpAmount" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">Tanggal DP</label>
                            <input type="text" id="detailDpDate" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">Metode Pembayaran DP</label>
                            <input type="text" id="detailDpMethod" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">No. Slip DP</label>
                            <input type="text" id="detailDpSlipNo" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">Paid Amount</label>
                            <input type="text" id="detailPaidAmount" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">Remaining</label>
                            <input type="text" id="detailRemaining" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="po-label">Payment Status</label>
                            <input type="text" id="detailPaymentStatus" class="form-control po-input detail-view-input" readonly>
                        </div>

                        <!-- TRUCK -->

                        <div class="col-md-6">

                            <label class="po-label">
                                No Truck
                            </label>

                            <input
                                type="text"
                                id="detailTruck"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- DRIVER -->

                        <div class="col-md-6">

                            <label class="po-label">
                                Driver
                            </label>

                            <input
                                type="text"
                                id="detailDriver"
                                class="form-control po-input detail-view-input"
                                readonly>

                        </div>


                        <!-- REMARK -->

                        <div class="col-md-12">

                            <label class="po-label">
                                Remark
                            </label>

                            <textarea
                                id="detailRemark"
                                rows="2"
                                class="form-control po-input detail-view-input"
                                readonly>
                            </textarea>

                        </div>

                    </div>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-light btn-modern"
                    data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

<style>
    .table-box{
        min-height:300px;
    }

    .table-modern{
        border-collapse:separate;
        border-spacing:0;
    }

    .table-modern thead th{
        background:#f8fafc;
        font-size:13px;
        font-weight:700;
        color:#334155;
        border-bottom:1px solid #e2e8f0;
        white-space:nowrap;
    }

    .table-modern tbody td{
        vertical-align:middle;
        font-size:13px;
        border-color:#f1f5f9;
    }

    .table-modern tbody tr:hover{
        background:#f8fafc;
    }

    .table-loading{
        position:absolute;
        inset:0;
        background:rgba(255,255,255,.8);
        z-index:10;
        display:flex;
        align-items:center;
        justify-content:center;
        backdrop-filter:blur(2px);
    }

    .loading-card{
        background:#fff;
        padding:25px 35px;
        border-radius:16px;
        box-shadow:0 10px 30px rgba(0,0,0,.08);
        text-align:center;
    }   

    .loading-hide{
        opacity:.35;
        pointer-events:none;
    }

    .summary-box{
        background:#f8f9fa;
        border-radius:12px;
        padding:12px;
        text-align:center;
        border:1px solid #e9ecef;
    }

    .summary-box h6{
        margin:0;
        font-weight:700;
        font-size:18px;
    }

    .summary-ok{
        color:#198754;
    }

    .summary-over{
        color:#dc3545;
    }
    .select2-container {
        width: 100% !important;
    }

    .select2-container--bootstrap-5
    .select2-selection {

        min-height: 44px !important;

        border-radius: 12px !important;

        border: 1px solid #dbe2ea !important;

        font-size: 12px !important;
    }

    .select2-container--bootstrap-5
    .select2-selection--single {

        padding-top: 6px !important;

        padding-left: 12px !important;
    }

    .select2-container--bootstrap-5
    .select2-selection__rendered {

        color: #212529 !important;

        line-height: 28px !important;

        padding-left: 0 !important;
    }

    .select2-container--bootstrap-5
    .select2-selection__arrow {

        height: 42px !important;
    }

    .select2-dropdown {

        z-index: 999999 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option {
        line-height: 1;
        font-size: 13px !important;
    }
    .detail-view-input{
        background:#f5f6f8 !important;
        cursor:default;
    }
</style>

<script>
    const LOGIN_USER = "<?= $this->session->userdata('username'); ?>";
    const LOGIN_ROLE = "<?= $this->session->userdata('role_id'); ?>";
</script>

<script>
    var state = {

        page: 1,

        limit: 10,

        search: '',

        status: '',

        date_from: '',

        date_to: '',

        order: 'PO',

        dir: 'DESC'
    };

    let searchTimer = null;

    $('#search').on('keyup', function(){

        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {

            state.search = $(this).val();

            loadPage(1);

        }, 500);

    });

    $('#statusFilter').on('change', function(){
        state.status = $(this).val();
        loadPage(1);
    });

    $('#dateFrom, #dateTo').on('change', function(){
        let from = $('#dateFrom').val();
        let to = $('#dateTo').val();
        if(from && to && from > to){
            alert('Tanggal From tidak boleh lebih besar dari Date To');
            return;
        }
        state.date_from = from;
        state.date_to = to;
        loadPage(1);
    });

    $('#btnFilter').on('click', function(){

        state.status = $('#statusFilter').val();

        state.date_from = $('#dateFrom').val();

        state.date_to = $('#dateTo').val();

        loadPage(1);

    });

    function formatTanggalIndo(dateStr) {
        if (!dateStr) return '';

        const bulan = [
            'Januari','Februari','Maret','April','Mei','Juni',
            'Juli','Agustus','September','Oktober','November','Desember'
        ];

        const d = new Date(dateStr);
        return d.getDate() + ' ' +
            bulan[d.getMonth()] + ' ' +
            d.getFullYear();
    }

    function initPlantSelect2(selector, modalId){
        $(selector).select2({
            theme:'bootstrap-5',
            placeholder:'-- PILIH PLANT --',
            dropdownParent: $(modalId + ' .modal-body'),
            width:'100%',
            ajax: {
                url: "<?= base_url('po/get_plant'); ?>",
                dataType: "json",
                delay: 250,
                processResults: function(data){
                    return {
                        results: data
                    };
                }
            }
        });

        $(selector).on('select2:select', function(e){
            $('#hiddenPlantAdd').val(e.params.data.id);
        });

        $(selector).on('select2:clear', function(){
            $('#hiddenPlantAdd').val('');
        });
    }

    function setDefaultPlant(selector){
        $.ajax({
            url: "<?= base_url('po/get_plant'); ?>",
            dataType: "json",
            success: function(data){

                if(data.length > 0){

                    let first = data[0];

                    $(selector).empty();

                    let option = new Option(
                        first.text,
                        first.id,
                        true,
                        true
                    );

                    $(selector)
                        .append(option)
                        .trigger('change');

                    $('#hiddenPlantAdd').val(first.id);
                }
            }
        });
    }

    function initTypeSelect2(selector, modalId, hiddenInput){
        $(selector).select2({
            theme:'bootstrap-5',
            placeholder:'-- PILIH TIPE PO --',
            dropdownParent: $(modalId + ' .modal-body'),
            width:'100%',
            ajax: {
                url: "<?= base_url('po/get_po_type'); ?>",
                dataType: "json",
                delay: 250,
                data: function(params){
                    return { q: params.term };
                },
                processResults: function(data){
                    return { results: data };
                }
            }
        });

        $(selector).on('select2:select', function(e){
            $(hiddenInput).val(e.params.data.id);
        });

        $(selector).on('select2:clear', function(){
            $(hiddenInput).val('');
        });
    }

    function setDefaultType(selector, hiddenInput){
        $.ajax({
            url: "<?= base_url('po/get_po_type'); ?>",
            dataType: "json",
            success: function(data){
                if(data.length > 0){
                    let first = data[0];

                    $(selector).empty();

                    let option = new Option(
                        first.text,
                        first.id,
                        true,
                        true
                    );

                    $(selector)
                        .append(option)
                        .trigger('change');

                    $(hiddenInput).val(first.id);
                }
            }
        });
    }

    function showTableLoading(){
        $('#tableLoading').removeClass('d-none');
        $('.tableWrapper').addClass('loading-hide');
    }

    function hideTableLoading(){
        $('#tableLoading').addClass('d-none');
        $('.tableWrapper').removeClass('loading-hide');
    }

    // Load table
    function loadPage(page = 1) {
        state.page = page;
        showTableLoading();
        $.get('<?= base_url("po/load_data"); ?>', state, function(resp){
            resp = typeof resp === 'string' ? JSON.parse(resp) : resp;
            var tbody = $('#table-body');
            tbody.empty();

            resp.rows.forEach(function(row){
                let actionBtn = `
                    <button
                        class="btn btn-outline-info detailBtn"
                        data-po="${row.PO}"
                        data-plant="${row.PLANT}">
                        View
                    </button>

                    <button
                        class="btn btn-outline-primary exportPdf"
                        data-po="${row.PO}"
                        data-plant="${row.PLANT}">
                        Print
                    </button>
                `;

                    if (row.STATUS === 'OPEN') {

                        actionBtn += `
                            <button
                                class="btn btn-outline-warning editBtn"
                                data-po="${row.PO}"
                                data-plant="${row.PLANT}">
                                Edit
                            </button>

                            <button
                                class="btn btn-outline-danger deleteBtn"
                                data-po="${row.PO}"
                                data-plant="${row.PLANT}">
                                Hapus
                            </button>
                        `;

                    } else {

                        actionBtn += `
                            <span class="badge bg-success">
                                LOCKED
                            </span>
                        `;

                    }

                let statusBadge = '';

                switch (row.STATUS) {

                    case 'OPEN':

                        statusBadge = `
                            <span class="badge bg-warning">
                                OPEN
                            </span>
                        `;

                        break;

                    case 'RECEIVED':

                        statusBadge = `
                            <span class="badge bg-success">
                                RECEIVED
                            </span>
                        `;

                        break;

                    case 'PARTIAL':

                        statusBadge = `
                            <span class="badge bg-info">
                                PARTIAL
                            </span>
                        `;

                        break;

                    case 'PAID':

                        statusBadge = `
                            <span class="badge bg-primary">
                                PAID
                            </span>
                        `;

                        break;

                    default:

                        statusBadge = `
                            <span class="badge bg-secondary">
                                -
                            </span>
                        `;

                }

                var tr = `
                <tr>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="fw-semibold">
                            ${row.PLANT_NAME || '-'}
                        </div>
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="fw-bold text-primary">
                            #${row.PO}
                        </div>
                        <small class="text-muted">
                            ${row.PO_TYPE_NAME || '-'}
                        </small>
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        ${formatTanggalIndo(row.PO_DATE)}
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="fw-semibold">
                            ${row.SUPPLIER_NAME || '-'}
                        </div>
                        <small class="text-muted">
                            ${row.SUPPLIER}
                        </small>
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="fw-semibold">
                            ${row.MATERIAL_NAME || '-'}
                        </div>
                        <small class="text-muted">
                            ${row.MATERIAL || '-'}
                        </small>
                    </td>

                    <td class="text-end" style="vertical-align: middle">
                        <div>
                            <span class="fw-semibold">Ekor :</span>
                            ${formatDecimalID(row.JUMLAH)}
                        </div>

                        <div>
                            <span class="fw-semibold">Berat :</span>
                            ${formatDecimalID(row.BERAT)}
                        </div>
                    </td>

                    <td class="text-end" style="vertical-align: middle">
                        <div>
                            <span class="fw-semibold">Ekor :</span>
                            ${formatDecimalID(row.TOTAL_TERIMA_QTY)}
                        </div>

                        <div>
                            <span class="fw-semibold">Berat :</span>
                            ${formatDecimalID(row.TOTAL_TERIMA_BW)}
                        </div>
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="fw-semibold">
                            ${row.NO_TRUCK || '-'}
                        </div>

                        <small class="text-muted">
                            ${row.DRIVER || '-'}
                        </small>
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        ${statusBadge}
                    </td>

                    <td class="text-center" style="vertical-align: middle">
                        <div class="btn-group btn-group-sm">
                            ${actionBtn}
                        </div>
                    </td>

                </tr>
                `;
                tbody.append(tr);
            });

            $('#pagination').html(resp.pagination);
            $('#info').text(`Menampilkan halaman ${resp.page} dari ${Math.ceil(resp.total/state.limit)} (Total ${resp.total} data)`);
        }).always(function(){
            hideTableLoading();
        });
    }

    // Inisialisasi select2 supplier
    function initSupplierSelect2(selector, modalId, hiddenInput){
        $(selector).select2({
            theme:'bootstrap-5',
            placeholder:'-- PILIH SUPPLIER --',
            dropdownParent: $(modalId + ' .modal-body'),
            width:'100%',
            ajax: {
                url: "<?= base_url('po/get_supplier'); ?>",
                dataType: "json",
                delay: 250,
                data: function(params){
                    return {
                        q: params.term
                    };
                },
                processResults: function(data){
                    return {
                        results: data
                    };
                }
            }
        });

        $(selector).on('select2:select', function(e){
            $(hiddenInput).val(e.params.data.id);
        });

        $(selector).on('select2:clear', function(){
            $(hiddenInput).val('');
        });
    }

    function initCustomerSelect2(el, modalId){
        $(el).select2({
            theme:'bootstrap-5',
            placeholder:'-- PILIH CUSTOMER --',
            dropdownParent: $(modalId + ' .modal-body'),
            width:'100%',
            ajax: {
                url: "<?= base_url('po/get_customer'); ?>",
                dataType: "json",
                delay: 250,
                data: function(params){
                    return {
                        q: params.term
                    };
                },
                processResults: function(data){
                    return {
                        results: data
                    };
                }
            }
        });
    }

    // Inisialisasi select2 material

    function initMaterialSelect2Header(selector, modalId){

        $(selector).select2({
            theme:'bootstrap-5',
            placeholder:'-- PILIH MATERIAL --',
            dropdownParent: $(modalId + ' .modal-body'),
            width:'100%',
            ajax: {
                url: "<?= base_url('po/get_material'); ?>",
                dataType: "json",
                delay: 250,
                data: function(params){
                    return {
                        q: params.term
                    };
                },
                processResults: function(data){
                    return {
                        results: data
                    };
                }
            }
        });

        $(selector).on('select2:select', function(e){
            $('#hiddenMaterialAdd').val(e.params.data.id);
        });

        $(selector).on('select2:clear', function(){
            $('#hiddenMaterialAdd').val('');
        });
    }

    function setDefaultMaterial(selector, hiddenInput){

        $.ajax({

            url: "<?= base_url('po/get_material'); ?>",

            dataType: "json",

            data: {
                q: '01220021'
            },

            success: function(data){

                if(data.length > 0){

                    let material = data.find(x => x.id == '01220021');

                    if(!material){
                        material = data[0];
                    }

                    $(selector).empty();

                    let option = new Option(
                        material.text,
                        material.id,
                        true,
                        true
                    );

                    $(selector)
                        .append(option)
                        .trigger('change');

                    $(hiddenInput).val(material.id);
                }
            }
        });
    }

    $(document).on('input', '.rupiah-input', function(){

        let value = $(this).val().replace(/\D/g,'');

        if(value === ''){
            $(this).val('');
            return;
        }

        $(this).val(
            parseInt(value,10).toLocaleString('id-ID')
        );
    });

    function cleanInt(val){
        return val ? val.replace(/\D/g,'') : '0';
    }

    function cleanDecimal(val){
        if(!val) return '0';
        return val.replace(/,/g,''); // hanya hapus pemisah ribuan
    }

    function cleanRupiah(val){
        if(!val) return '0';
        return val.replace(/\./g,'').replace(/,/g,'');
    }

    function formatDecimalID(value, decimals = 2) {
        if (value === null || value === '' || isNaN(value)) return '';

        return parseFloat(value)
            .toLocaleString('id-ID', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
    }

    function formatMoneyID(value){
        if(value === null || value === '' || isNaN(value)) return '';

        return parseFloat(value).toLocaleString('id-ID',{
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function parseDecimalID(value) {
        if (!value) return 0;
        return parseFloat(
            value.replace(/\./g, '').replace(',', '.')
        ) || 0;
    }

    function addDetailRow(tableId, modalId, data = null){

        let customer = data?.CUSTOMER ?? '';

        let customerText = customer && data?.CUSTOMER_NAME
            ? customer + ' - ' + data.CUSTOMER_NAME
            : '';

        let row = `
        <tr>

            <input
                type="hidden"
                class="detail-id"
                value="${data?.ID ?? ''}">

            <td>

                <select
                    class="form-control customerSelect"
                    name="DETAIL[][CUSTOMER]">
                </select>

            </td>

            <td>

                <input
                    type="text"
                    class="form-control jumlah decimal-input"
                    style="text-align:right"
                    value="${data ? formatDecimalID(data.JUMLAH) : ''}"
                    placeholder="0,00">

            </td>

            <td>

                <input
                    type="text"
                    class="form-control berat decimal-input"
                    style="text-align:right"
                    value="${data ? formatDecimalID(data.BERAT) : ''}"
                    placeholder="0,00">

            </td>

            <td>

                <input
                    type="text"
                    class="form-control harga rupiah-input"
                    style="text-align:right"
                    value="${data ? formatMoneyID(data.HARGA) : ''}"
                    placeholder="0">

            </td>

            <td>

                <input
                    type="text"
                    class="form-control total rupiah-input"
                    style="text-align:right;background:#f5f6f8"
                    value="${data ? formatMoneyID(data.TOTAL) : ''}"
                    placeholder="0"
                    readonly>

            </td>

            <td class="text-center">

                <button
                    type="button"
                    class="btn btn-danger btn-sm removeRow">

                    <i class="ti ti-trash"></i>

                </button>

            </td>

        </tr>`;

        $(tableId + ' tbody').append(row);

        let $last = $(tableId + ' tbody tr:last');

        let $customer = $last.find('.customerSelect');

        initCustomerSelect2($customer, modalId);

        if(customer){

            let opt = new Option(
                customerText,
                customer,
                true,
                true
            );

            $customer.append(opt).trigger('change');
        }

        function calculateRowTotal(row){

            let berat = parseDecimalID(
                row.find('.berat').val()
            ) || 0;

            let harga = parseRupiah(
                row.find('.harga').val()
            ) || 0;

            let total = berat * harga;

            row.find('.total').val(
                formatMoneyID(total)
            );

            calculateSummary();

            calculateSummaryEdit();
        }

        /*
        |--------------------------------------------------------------------------
        | EVENT AUTO CALCULATE
        |--------------------------------------------------------------------------
        */

        $last.find('.berat, .harga').on(
            'input keyup change',
            function(){

                calculateRowTotal($last);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | INITIAL CALCULATE
        |--------------------------------------------------------------------------
        */

        calculateRowTotal($last);
    }

    function calculateSummary(){

        let masterJumlah = parseDecimalID(
            $('#masterJumlah').val()
        );

        let masterBerat = parseDecimalID(
            $('#masterBerat').val()
        );

        let detailJumlah = 0;
        let detailBerat  = 0;

        $('#poDetailTableAdd tbody tr').each(function(){

            detailJumlah += parseDecimalID(
                $(this).find('.jumlah').val()
            );

            detailBerat += parseDecimalID(
                $(this).find('.berat').val()
            );
        });

        let remainJumlah = masterJumlah - detailJumlah;
        let remainBerat  = masterBerat - detailBerat;

        $('#sumMasterJumlah').text(
            formatDecimalID(masterJumlah)
        );

        $('#sumMasterBerat').text(
            formatDecimalID(masterBerat)
        );

        $('#sumDetailJumlah').text(
            formatDecimalID(detailJumlah)
        );

        $('#sumDetailBerat').text(
            formatDecimalID(detailBerat)
        );

        $('#remainingJumlah')
            .text(formatDecimalID(remainJumlah))
            .removeClass('summary-ok summary-over')
            .addClass(remainJumlah < 0
                ? 'summary-over'
                : 'summary-ok');

        $('#remainingBerat')
            .text(formatDecimalID(remainBerat))
            .removeClass('summary-ok summary-over')
            .addClass(remainBerat < 0
                ? 'summary-over'
                : 'summary-ok');
    }

    function calculateSummaryEdit(){

        let masterJumlah = parseDecimalID(
            $('#masterJumlahEdit').val()
        );

        let masterBerat = parseDecimalID(
            $('#masterBeratEdit').val()
        );

        let detailJumlah = 0;
        let detailBerat  = 0;

        $('#poDetailTableEdit tbody tr').each(function(){

            detailJumlah += parseDecimalID(
                $(this).find('.jumlah').val()
            );

            detailBerat += parseDecimalID(
                $(this).find('.berat').val()
            );

        });

        let remainJumlah = masterJumlah - detailJumlah;
        let remainBerat  = masterBerat - detailBerat;

        $('#sumMasterJumlahEdit')
            .text(formatDecimalID(masterJumlah));

        $('#sumDetailJumlahEdit')
            .text(formatDecimalID(detailJumlah));

        $('#remainingJumlahEdit')
            .text(formatDecimalID(remainJumlah))
            .removeClass('summary-ok summary-over')
            .addClass(
                remainJumlah < 0
                ? 'summary-over'
                : 'summary-ok'
            );

        $('#remainingBeratEdit')
            .text(formatDecimalID(remainBerat))
            .removeClass('summary-ok summary-over')
            .addClass(
                remainBerat < 0
                ? 'summary-over'
                : 'summary-ok'
            );
    }

    $(document).on('input', '.decimal-input', function () {

        let value = $(this).val();

        // Hanya angka dan koma
        value = value.replace(/[^0-9,]/g, '');

        // Hanya boleh ada 1 koma
        let parts = value.split(',');

        let integer = parts[0];

        let decimal = parts.length > 1
            ? parts[1].substring(0, 2)
            : '';

        // Format ribuan
        integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        // Gabungkan lagi
        if(parts.length > 1){

            value = integer + ',' + decimal;

        }else{

            value = integer;

        }

        $(this).val(value);

    });

    $(document).on(
        'input',
        '#masterJumlah, #masterBerat, .jumlah, .berat',
        function(){
            calculateSummary();
        }
    );

    $(document).on(
        'input',
        '#masterJumlahEdit, #masterBeratEdit, #poDetailTableEdit .jumlah, #poDetailTableEdit .berat',
        function(){
            calculateSummaryEdit();
        }
    );

    $(document).on('blur', '.decimal-input', function () {
        let val = parseDecimalID(this.value);
        this.value = formatDecimalID(val);
    });

    function parseRupiah(value){

        if(!value) return 0;

        return parseFloat(
            value.replace(/\./g,'')
                .replace(',', '.')
        ) || 0;
    }

    function calculateGenderTotal() {

        let jantanQty = parseDecimalID(
            $('#masterJantanQty').val()
        ) || 0;

        let jantanBw = parseDecimalID(
            $('#masterJantanBw').val()
        ) || 0;

        let betinaQty = parseDecimalID(
            $('#masterBetinaQty').val()
        ) || 0;

        let betinaBw = parseDecimalID(
            $('#masterBetinaBw').val()
        ) || 0;

        // Total Qty / Ekor
        let totalQty = jantanQty + betinaQty;

        // Total Berat / BW
        let totalBw = jantanBw + betinaBw;

        // Isi field existing, tetap editable
        $('#masterJumlah').val(
            formatDecimalID(totalQty)
        );

        $('#masterBerat').val(
            formatDecimalID(totalBw)
        );

        // Perbarui seluruh perhitungan aktual existing
        calculateActualHeader();

        // Perbarui summary detail jika digunakan
        calculateSummary();
    }

    function calculateGenderTotalEdit() {
        let jantanQty = parseDecimalID(
            $('#masterJantanQtyEdit').val()
        ) || 0;

        let jantanBw = parseDecimalID(
            $('#masterJantanBwEdit').val()
        ) || 0;

        let betinaQty = parseDecimalID(
            $('#masterBetinaQtyEdit').val()
        ) || 0;

        let betinaBw = parseDecimalID(
            $('#masterBetinaBwEdit').val()
        ) || 0;

        let totalQty = jantanQty + betinaQty;
        let totalBw = jantanBw + betinaBw;

        $('#masterJumlahEdit').val(
            formatDecimalID(totalQty)
        );

        $('#masterBeratEdit').val(
            formatDecimalID(totalBw)
        );

        calculateActualHeader(true);
    }

    function calculateActualHeader(isEdit = false){

        const prefix = isEdit ? 'Edit' : '';

        let qty = parseDecimalID(
            $('#masterJumlah' + prefix).val()
        ) || 0;

        let berat = parseDecimalID(
            $('#masterBerat' + prefix).val()
        ) || 0;

        let matiQty = parseDecimalID(
            $('#masterMatiQty' + prefix).val()
        ) || 0;

        let actualTimbang = parseDecimalID(
            $('#masterActualTimbang' + prefix).val()
        ) || 0;

        let claimQty = parseDecimalID(
            $('#masterClaimQty' + prefix).val()
        ) || 0;

        let harga = parseRupiah(
            $('#masterHarga' + prefix).val()
        ) || 0;

        // ================= VALIDASI RINGAN =================

        if (matiQty > qty) {
            matiQty = qty;
        }

        if (claimQty > matiQty) {
            claimQty = matiQty;
        }

        // ================= AVG BW =================

        let avgBw = 0;

        if (qty > 0) {
            avgBw = berat / qty;
        }

        // ================= MATI BW =================

        let matiBw = avgBw * matiQty;

        // ================= TOTAL TERIMA QTY =================

        let totalTerimaQty = qty - matiQty;

        if (totalTerimaQty < 0) {
            totalTerimaQty = 0;
        }

        // ================= TOTAL TERIMA BW =================

        let maxTerimaBw = berat - matiBw;

        let susutBw = 0;
        let totalTerimaBw = 0;

        if (actualTimbang > 0) {

            if (actualTimbang > maxTerimaBw) {
                actualTimbang = maxTerimaBw;
            }

            susutBw = maxTerimaBw - actualTimbang;
            totalTerimaBw = actualTimbang;

        } else {

            susutBw = 0;
            totalTerimaBw = maxTerimaBw;

        }

        // ================= CLAIM =================

        let claimBw = avgBw * claimQty;

        // ================= TOTAL BAYAR =================

        let totalBayarBw = totalTerimaBw - claimBw;

        if (totalBayarBw < 0) {
            totalBayarBw = 0;
        }

        // ================= TOTAL =================

        let total = totalBayarBw * harga;

        // ================= SET VALUE =================

        $('#masterAvgBw' + prefix).val(
            formatDecimalID(avgBw)
        );

        $('#masterMatiBw' + prefix).val(
            formatDecimalID(matiBw)
        );

        $('#masterSusutBw' + prefix).val(
            formatDecimalID(susutBw)
        );

        $('#masterTerimaQty' + prefix).val(
            formatDecimalID(totalTerimaQty)
        );

        $('#masterTerimaBw' + prefix).val(
            formatDecimalID(totalTerimaBw)
        );

        $('#masterClaimBw' + prefix).val(
            formatDecimalID(claimBw)
        );

        $('#masterBayarBw' + prefix).val(
            formatDecimalID(totalBayarBw)
        );

        $('#masterTotal' + prefix).val(
            formatMoneyID(total)
        );

    }

    $(document).on(
        'keyup change',
        '#masterJumlah,#masterBerat,#masterHarga,#masterMatiQty,#masterActualTimbang,#masterClaimQty',
        function(){
            calculateActualHeader();
        }
    );

    $(document).on(
        'input change',
        '#masterJantanQty, #masterJantanBw, #masterBetinaQty, #masterBetinaBw',
        function() {
            calculateGenderTotal();
        }
    );

    $(document).on(
        'keyup change',
        '#masterJumlah,#masterBerat,#masterHarga,#masterMatiQty,#masterActualTimbang,#masterClaimQty',
        function(){

            calculateActualHeader();

        }
    );

    $(document).on(
        'keyup change',
        '#masterJumlahEdit,#masterBeratEdit,#masterHargaEdit,#masterMatiQtyEdit,#masterActualTimbangEdit,#masterClaimQtyEdit',
        function(){

            calculateActualHeader(true);

        }
    );

    $(document).on(
        'input change',
        '#masterJantanQtyEdit, #masterJantanBwEdit, #masterBetinaQtyEdit, #masterBetinaBwEdit',
        function() {
            calculateGenderTotalEdit();
        }
    );

    $(function(){
        const today = new Date();

        const firstDay = new Date(
            today.getFullYear(),
            today.getMonth(),
            1
        );

        const formatDate = (date) => {

            let y = date.getFullYear();

            let m = String(
                date.getMonth() + 1
            ).padStart(2, '0');

            let d = String(
                date.getDate()
            ).padStart(2, '0');

            return `${y}-${m}-${d}`;

        };

        $('#dateFrom').val(
            formatDate(firstDay)
        );

        $('#dateTo').val(
            formatDate(today)
        );

        state.date_from = $('#dateFrom').val();

        state.date_to = $('#dateTo').val();

        loadPage(1);

        // Inisialisasi select2 add
        initPlantSelect2('#plantAdd', '#poAdd');
        setDefaultPlant('#plantAdd');
        initSupplierSelect2('#supplierAdd', '#poAdd', '#hiddensupplierAdd');
        initTypeSelect2('#typeAdd', '#poAdd', '#hiddenTypeAdd');
        initTypeSelect2('#typeEdit', '#poEdit', '#hiddenTypeEdit');
        setDefaultType('#typeAdd', '#hiddenTypeAdd');
        initMaterialSelect2Header(
            '#materialAdd',
            '#poAdd'
        );
        initMaterialSelect2Header(
            '#materialEdit',
            '#poEdit'
        );
        setDefaultMaterial(
            '#materialAdd',
            '#hiddenMaterialAdd'
        );
        $('#addDetailRowAdd').click(function(){ addDetailRow('#poDetailTableAdd','#poAdd'); });

        // Inisialisasi select2 edit
        initSupplierSelect2(
            '#supplierEdit',
            '#poEdit',
            '#hiddensupplierEdit'
        );
        $('#addDetailRowEdit').click(function(){ addDetailRow('#poDetailTableEdit','#poEdit'); });

        // Remove row
        $('#poDetailTableAdd, #poDetailTableEdit').on(
            'click',
            '.removeRow',
            function(){

                $(this).closest('tr').remove();

                calculateSummary();

                calculateSummaryEdit();
            }
        );

        $('#fpoAdd').submit(function(e){

            e.preventDefault();
            let masterJumlah = parseDecimalID(
                $('#masterJumlah').val()
            );

            let masterBerat = parseDecimalID(
                $('#masterBerat').val()
            );

            if(!$('#hiddenMaterialAdd').val()){
                alert('Material wajib dipilih');
                return;
            }

            if(!$('#hiddensupplierAdd').val()){
                alert('Supplier wajib dipilih');
                return;
            }

            if(masterJumlah <= 0){
                alert('Jumlah master harus lebih dari 0');
                return;
            }

            if(masterBerat <= 0){
                alert('Berat master harus lebih dari 0');
                return;
            }

            

            let totalJumlah = 0;
            let totalBerat  = 0;

            let DETAIL = [];
            let hasError = false;

            $('#poDetailTableAdd tbody tr').each(function(){

                let jumlah = parseDecimalID(
                    $(this).find('.jumlah').val()
                );

                let berat = parseDecimalID(
                    $(this).find('.berat').val()
                );

                let customer = $(this)
                    .find('.customerSelect')
                    .val();

                if(!customer){
                    alert('Customer detail wajib dipilih');
                    hasError = true;
                    return false;
                }

                totalJumlah += jumlah;
                totalBerat += berat;

                DETAIL.push({

                    CUSTOMER : $(this)
                        .find('.customerSelect')
                        .val(),

                    JUMLAH : jumlah,

                    BERAT : berat,

                    HARGA : parseRupiah(
                        $(this).find('.harga').val()
                    ),

                    TOTAL : parseRupiah(
                        $(this).find('.total').val()
                    )
                });
            });

            if(hasError){
                return;
            }

        // ================= VALIDATION =================
        if(totalJumlah > masterJumlah){

            alert(
                'Total jumlah detail melebihi master jumlah'
            );

            return;
        }

        if(totalBerat > masterBerat){

            alert(
                'Total berat detail melebihi master berat'
            );

            return;
        }

        // ================= SUBMIT =================
        $('#fpoAdd button[type=submit]')
                .prop('disabled', true);

            $.post('<?= base_url("po/create"); ?>', {

                PLANT : $('#hiddenPlantAdd').val(),

                TYPE : $('#hiddenTypeAdd').val(),

                MATERIAL : $('#hiddenMaterialAdd').val(),

                PO_DATE : $('input[name="PO_DATE"]').val(),

                SUPPLIER : $('#hiddensupplierAdd').val(),

                // ================= MASTER =================

                JUMLAH : masterJumlah,

                BERAT : masterBerat,

                JANTAN_QTY : parseDecimalID(
                    $('#masterJantanQty').val()
                ),

                JANTAN_BW : parseDecimalID(
                    $('#masterJantanBw').val()
                ),

                BETINA_QTY : parseDecimalID(
                    $('#masterBetinaQty').val()
                ),

                BETINA_BW : parseDecimalID(
                    $('#masterBetinaBw').val()
                ),

                HARGA : parseRupiah(
                    $('#masterHarga').val()
                ),

                // ================= DOWN PAYMENT =================

                DP_AMOUNT: parseRupiah(
                    $('#dpAmountAdd').val()
                ),

                DP_DATE: $('#dpDateAdd').val(),

                DP_PAYMENT_METHOD: $('#dpPaymentMethodAdd').val(),

                DP_SLIP_NO: $('#dpSlipNoAdd').val(),

                // ================= ACTUAL =================

                MATI_QTY : parseDecimalID(
                    $('#masterMatiQty').val()
                ),

                ACTUAL_HASIL_TIMBANG : parseDecimalID(
                    $('#masterActualTimbang').val()
                ),

                CLAIM_QTY : parseDecimalID(
                    $('#masterClaimQty').val()
                ),

                // ================= OTHER =================

                NO_TRUCK : $('#masterTruck').val(),

                DRIVER : $('#masterDriver').val(),

                REMARK : $('textarea[name="REMARK"]').val(),

                DETAIL : DETAIL

            }, function(resp){

                $('#fpoAdd button[type=submit]')
                    .prop('disabled', false);

                resp = typeof resp === 'string'
                    ? JSON.parse(resp)
                    : resp;

                alert(resp.message);

                if(resp.status){

                    $('#poAdd').modal('hide');

                    $('#fpoAdd')[0].reset();

                    $('#masterJantanQty').val('');
                    $('#masterJantanBw').val('');
                    $('#masterBetinaQty').val('');
                    $('#masterBetinaBw').val('');

                    $('#poDetailTableAdd tbody').empty();

                    $('#plantAdd').val(null).trigger('change');

                    $('#supplierAdd').val(null).trigger('change');

                    $('#materialAdd').val(null).trigger('change');

                    $('#hiddenMaterialAdd').val('');

                    $('#hiddenTypeAdd').val('');

                    $('#hiddenPlantAdd').val('');

                    $('#hiddensupplierAdd').val('');

                    // ================= RESET ACTUAL =================

                    $('#masterAvgBw').val('');

                    $('#masterMatiQty').val('');

                    $('#masterMatiBw').val('');

                    $('#masterSusutBw').val('');

                    $('#masterTerimaQty').val('');

                    $('#masterTerimaBw').val('');

                    $('#masterActualTimbang').val('');

                    $('#masterClaimQty').val('');

                    $('#masterClaimBw').val('');

                    $('#masterBayarBw').val('');

                    calculateActualHeader();

                    calculateSummary();

                    loadPage(state.page);

                }

            }, 'json');
        });

        // Click detail view
        $(document).on('click', '.detailBtn', function () {

            let po = $(this).data('po');
            let plant = $(this).data('plant');

            $.get(
                '<?= base_url("po/detail"); ?>',
                {
                    po: po,
                    plant: plant
                },
                function (resp) {

                    resp = (typeof resp === 'string')
                        ? JSON.parse(resp)
                        : resp;

                    if (!resp.status) {

                        alert(resp.message);

                        return;
                    }

                    let h = resp.header;


                    // =====================================
                    // PO INFORMATION
                    // =====================================

                    $('#detailPlant')
                        .val(h.AJ_NAME || h.PLANT || '-');

                    $('#detailPO')
                        .val(h.PO || '-');

                    $('#detailPODate')
                        .val(formatTanggalIndo(h.PO_DATE));

                    $('#detailPOType')
                        .val(h.PO_TYPE || '-');

                    $('#detailSupplier')
                        .val(
                            h.SUPPLIER_NAME
                                ? h.SUPPLIER + ' - ' + h.SUPPLIER_NAME
                                : h.SUPPLIER || '-'
                        );

                    $('#detailMaterial')
                        .val(
                            h.MATERIAL_NAME
                                ? h.MATERIAL + ' - ' + h.MATERIAL_NAME
                                : h.MATERIAL || '-'
                        );


                    // =====================================
                    // MASTER
                    // =====================================

                    $('#detailJumlah')
                        .val(formatDecimalID(h.JUMLAH));

                    $('#detailBerat')
                        .val(formatDecimalID(h.BERAT));

                    $('#detailJantanQty')
                        .val(formatDecimalID(h.JANTAN_QTY));

                    $('#detailJantanBw')
                        .val(formatDecimalID(h.JANTAN_BW));

                    $('#detailBetinaQty')
                        .val(formatDecimalID(h.BETINA_QTY));

                    $('#detailBetinaBw')
                        .val(formatDecimalID(h.BETINA_BW));

                    $('#detailAvgBw')
                        .val(formatDecimalID(h.AVG_BW));

                    $('#detailHarga')
                        .val(formatMoneyID(h.HARGA));


                    // =====================================
                    // ACTUAL
                    // =====================================

                    $('#detailMatiQty')
                        .val(formatDecimalID(h.MATI_QTY));

                    $('#detailMatiBw')
                        .val(formatDecimalID(h.MATI_BW));

                    $('#detailActualTimbang')
                        .val(formatDecimalID(h.ACTUAL_HASIL_TIMBANG));

                    $('#detailSusutBw')
                        .val(formatDecimalID(h.SUSUT_BW));


                    // =====================================
                    // CLAIM
                    // =====================================

                    $('#detailClaimQty')
                        .val(formatDecimalID(h.CLAIM_QTY));

                    $('#detailClaimBw')
                        .val(formatDecimalID(h.CLAIM_BW));


                    // =====================================
                    // RECEIVE
                    // =====================================

                    $('#detailTerimaQty')
                        .val(formatDecimalID(h.TOTAL_TERIMA_QTY));

                    $('#detailTerimaBw')
                        .val(formatDecimalID(h.TOTAL_TERIMA_BW));

                    $('#detailBayarBw')
                        .val(formatDecimalID(h.TOTAL_BAYAR_BW));


                    // =====================================
                    // TOTAL
                    // =====================================

                    $('#detailTotal')
                        .val(formatMoneyID(h.TOTAL));

                    // ================= DOWN PAYMENT & PAYMENT SUMMARY =================

                    $('#detailDpAmount')
                        .val(formatMoneyID(h.DP_AMOUNT));

                    $('#detailDpDate')
                        .val(h.DP_DATE ? formatTanggalIndo(h.DP_DATE) : '-');

                    $('#detailDpMethod')
                        .val(h.DP_PAYMENT_METHOD || '-');

                    $('#detailDpSlipNo')
                        .val(h.DP_SLIP_NO || '-');

                    $('#detailPaidAmount')
                        .val(formatMoneyID(h.PAID_AMOUNT));

                    $('#detailRemaining')
                        .val(formatMoneyID(h.REMAINING));

                    $('#detailPaymentStatus')
                        .val(h.PAYMENT_STATUS || '-');


                    // =====================================
                    // OTHER
                    // =====================================

                    $('#detailTruck')
                        .val(h.NO_TRUCK || '-');

                    $('#detailDriver')
                        .val(h.DRIVER || '-');

                    $('#detailRemark')
                        .val(h.REMARK || '-');

                    // =====================================
                    // SHOW
                    // =====================================

                    $('#poDetailView').modal('show');

                },
                'json'
            );

        });

        // Click edit
        $(document).on('click', '.editBtn', function () {

            let po    = $(this).data('po');
            let plant = $(this).data('plant');

            $.get(
                '<?= base_url("po/edit"); ?>',
                {
                    po: po,
                    plant: plant
                },
                function (resp) {

                    resp = (typeof resp === 'string')
                        ? JSON.parse(resp)
                        : resp;

                    if (!resp.status) {

                        alert(resp.message);

                        return;

                    }

                    let h = resp.header;

                    // =====================================
                    // KEY
                    // =====================================

                    $('#orig_po').val(h.PO);

                    $('#PLANT_EDIT').val(h.PLANT);

                    $('#PLANT_NAME_EDIT').val(h.PLANT_NAME);

                    $('#PO_EDIT_AUTO').val(h.PO);

                    // =====================================
                    // DATE
                    // =====================================

                    $('#fpoEdit input[name="PO_DATE"]')
                        .val(h.PO_DATE);

                    // =====================================
                    // TYPE
                    // =====================================

                    $('#typeEdit')
                        .empty()
                        .append(
                            new Option(
                                h.PO_TYPE_NAME,
                                h.PO_TYPE,
                                true,
                                true
                            )
                        )
                        .trigger('change');

                    $('#hiddenTypeEdit')
                        .val(h.PO_TYPE);

                    // =====================================
                    // SUPPLIER
                    // =====================================

                    $('#supplierEdit')
                        .empty()
                        .append(
                            new Option(
                                h.SUPPLIER + ' - ' + h.SUPPLIER_NAME,
                                h.SUPPLIER,
                                true,
                                true
                            )
                        )
                        .trigger('change');

                    $('#hiddensupplierEdit')
                        .val(h.SUPPLIER);

                    // =====================================
                    // MATERIAL
                    // =====================================

                    $('#materialEdit')
                        .empty()
                        .append(
                            new Option(
                                h.MATERIAL_NAME,
                                h.MATERIAL,
                                true,
                                true
                            )
                        )
                        .trigger('change');

                    $('#hiddenMaterialEdit')
                        .val(h.MATERIAL);

                    // =====================================
                    // MASTER
                    // =====================================

                    $('#masterJumlahEdit')
                        .val(formatDecimalID(h.JUMLAH));

                    $('#masterBeratEdit')
                        .val(formatDecimalID(h.BERAT));

                    $('#masterJantanQtyEdit').val(
                        formatDecimalID(h.JANTAN_QTY)
                    );

                    $('#masterJantanBwEdit').val(
                        formatDecimalID(h.JANTAN_BW)
                    );

                    $('#masterBetinaQtyEdit').val(
                        formatDecimalID(h.BETINA_QTY)
                    );

                    $('#masterBetinaBwEdit').val(
                        formatDecimalID(h.BETINA_BW)
                    );

                    $('#masterAvgBwEdit')
                        .val(formatDecimalID(h.AVG_BW));

                    $('#masterMatiQtyEdit')
                        .val(formatDecimalID(h.MATI_QTY));

                    $('#masterMatiBwEdit')
                        .val(formatDecimalID(h.MATI_BW));

                    $('#masterSusutBwEdit')
                        .val(formatDecimalID(h.SUSUT_BW));

                    $('#masterTerimaQtyEdit')
                        .val(formatDecimalID(h.TOTAL_TERIMA_QTY));

                    $('#masterTerimaBwEdit')
                        .val(formatDecimalID(h.TOTAL_TERIMA_BW));

                    $('#masterActualTimbangEdit')
                        .val(formatDecimalID(h.ACTUAL_HASIL_TIMBANG));

                    $('#masterClaimQtyEdit')
                        .val(formatDecimalID(h.CLAIM_QTY));

                    $('#masterClaimBwEdit')
                        .val(formatDecimalID(h.CLAIM_BW));

                    $('#masterBayarBwEdit')
                        .val(formatDecimalID(h.TOTAL_BAYAR_BW));

                    $('#masterHargaEdit')
                        .val(formatMoneyID(h.HARGA));

                    $('#masterTotalEdit')
                        .val(formatMoneyID(h.TOTAL));

                    // ================= DOWN PAYMENT =================

                    $('#dpAmountEdit')
                        .val(formatMoneyID(h.DP_AMOUNT));

                    $('#dpDateEdit')
                        .val(h.DP_DATE || '');

                    $('#dpPaymentMethodEdit')
                        .val(h.DP_PAYMENT_METHOD || '');

                    $('#dpSlipNoEdit')
                        .val(h.DP_SLIP_NO || '');

                    $('#masterTruckEdit')
                        .val(h.NO_TRUCK);

                    $('#masterDriverEdit')
                        .val(h.DRIVER);

                    $('#fpoEdit textarea[name="REMARK"]')
                        .val(h.REMARK);

                    // =====================================
                    // DETAIL
                    // =====================================

                    $('#poDetailTableEdit tbody').empty();

                    /*
                    |--------------------------------------------------------------------------
                    | Customer Detail sementara disable
                    |--------------------------------------------------------------------------
                    */

                    /*
                    if(resp.detail){

                        resp.detail.forEach(function(row){

                            addDetailRow(
                                '#poDetailTableEdit',
                                '#poEdit',
                                row
                            );

                        });

                    }
                    */

                    // =====================================
                    // RECALCULATE
                    // =====================================

                    calculateActualHeader(true);

                    if (typeof calculateSummaryEdit === 'function') {

                        calculateSummaryEdit();

                    }

                    // =====================================
                    // SHOW
                    // =====================================

                    $('#poEdit').modal('show');

                },
                'json'
            );

        });

        // Submit edit
        $('#fpoEdit').submit(function (e) {

            e.preventDefault();

            /*
            |--------------------------------------------------------------------------
            | MASTER
            |--------------------------------------------------------------------------
            */

            let masterJumlah = parseDecimalID(
                $('#masterJumlahEdit').val()
            );

            let masterBerat = parseDecimalID(
                $('#masterBeratEdit').val()
            );

            let masterHarga = parseRupiah(
                $('#masterHargaEdit').val()
            );

            let matiQty = parseDecimalID(
                $('#masterMatiQtyEdit').val()
            );

            let actualHasilTimbang = parseDecimalID(
                $('#masterActualTimbangEdit').val()
            );

            let claimQty = parseDecimalID(
                $('#masterClaimQtyEdit').val()
            );

            /*
            |--------------------------------------------------------------------------
            | VALIDASI
            |--------------------------------------------------------------------------
            */

            if (masterJumlah <= 0) {

                alert('Qty / Ekor harus lebih dari 0');

                return;

            }

            if (masterBerat <= 0) {

                alert('Berat / BW harus lebih dari 0');

                return;

            }

            if (masterHarga <= 0) {

                alert('Harga harus lebih dari 0');

                return;

            }

            if (matiQty > masterJumlah) {

                alert('Mati Qty tidak boleh melebihi Qty');

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | DETAIL
            |--------------------------------------------------------------------------
            */

            let DETAIL = [];

            /*
            |--------------------------------------------------------------------------
            | Customer Detail sementara disable
            |--------------------------------------------------------------------------
            */

            /*
            $('#poDetailTableEdit tbody tr').each(function(){

                DETAIL.push({

                    ID : $(this).find('.detail-id').val(),

                    CUSTOMER : $(this)
                        .find('.customerSelect')
                        .val(),

                    JUMLAH : parseDecimalID(
                        $(this).find('.jumlah').val()
                    ),

                    BERAT : parseDecimalID(
                        $(this).find('.berat').val()
                    ),

                    HARGA : parseRupiah(
                        $(this).find('.harga').val()
                    ),

                    TOTAL : parseRupiah(
                        $(this).find('.total').val()
                    )

                });

            });
            */

            /*
            |--------------------------------------------------------------------------
            | BUTTON
            |--------------------------------------------------------------------------
            */

            $('#fpoEdit button[type=submit]')
                .prop('disabled', true);

            /*
            |--------------------------------------------------------------------------
            | SUBMIT
            |--------------------------------------------------------------------------
            */

            $.post(

                '<?= base_url("po/update"); ?>',

                {

                    orig_po: $('#orig_po').val(),

                    PLANT: $('#PLANT_EDIT').val(),

                    TYPE: $('#hiddenTypeEdit').val(),

                    MATERIAL: $('#hiddenMaterialEdit').val(),

                    PO_DATE: $('#fpoEdit input[name="PO_DATE"]').val(),

                    SUPPLIER: $('#hiddensupplierEdit').val(),

                    JUMLAH: masterJumlah,

                    BERAT: masterBerat,

                    JANTAN_QTY: parseDecimalID(
                        $('#masterJantanQtyEdit').val()
                    ),

                    JANTAN_BW: parseDecimalID(
                        $('#masterJantanBwEdit').val()
                    ),

                    BETINA_QTY: parseDecimalID(
                        $('#masterBetinaQtyEdit').val()
                    ),

                    BETINA_BW: parseDecimalID(
                        $('#masterBetinaBwEdit').val()
                    ),

                    MATI_QTY: matiQty,

                    ACTUAL_HASIL_TIMBANG: actualHasilTimbang,

                    CLAIM_QTY: claimQty,

                    HARGA: masterHarga,

                    // ================= DOWN PAYMENT =================

                    DP_AMOUNT: parseRupiah(
                        $('#dpAmountEdit').val()
                    ),

                    DP_DATE: $('#dpDateEdit').val(),

                    DP_PAYMENT_METHOD: $('#dpPaymentMethodEdit').val(),

                    DP_SLIP_NO: $('#dpSlipNoEdit').val(),

                    NO_TRUCK: $('#masterTruckEdit').val(),

                    DRIVER: $('#masterDriverEdit').val(),

                    REMARK: $('#fpoEdit textarea[name="REMARK"]').val(),

                    DETAIL: DETAIL

                },

                function (resp) {

                    $('#fpoEdit button[type=submit]')
                        .prop('disabled', false);

                    resp = (typeof resp === 'string')
                        ? JSON.parse(resp)
                        : resp;

                    alert(resp.message);

                    if (resp.status) {

                        $('#poEdit').modal('hide');

                        loadPage(state.page);

                    }

                },

                'json'

            );

        });

        $(document).on("click", ".exportPdf", function () {
            let po    = $(this).data("po");
            let plant = $(this).data("plant");

            window.open(
                "<?= base_url('po/print_pdf'); ?>?po=" + po + "&plant=" + plant,
                "_blank"
            );
        });

        $(document).on('click', '.deleteBtn', function () {

            let po    = $(this).data('po');
            let plant = $(this).data('plant');

            if (!confirm(`Yakin ingin menghapus PO ${po} ?`)) return;

            $.ajax({
                url: "<?= base_url('po/remove'); ?>",
                type: "POST",
                data: {
                    po: po,
                    plant: plant
                },
                success: function (res) {
                    res = typeof res === 'string' ? JSON.parse(res) : res;

                    alert(res.message);

                    if (res.status) {
                        loadPage(state.page);
                    }
                },
                error: function () {
                    alert("Gagal menghubungi server");
                }
            });
        });
    });

    $('#poEdit').on('hidden.bs.modal', function(){

        $('#fpoEdit')[0].reset();

        $('#poDetailTableEdit tbody').empty();

        $('#supplierEdit').val(null).trigger('change');

        $('#materialEdit').val(null).trigger('change');

        $('#typeEdit').val(null).trigger('change');

        $('#hiddenMaterialEdit').val('');

        $('#hiddenTypeEdit').val('');

        $('#hiddensupplierEdit').val('');

        calculateSummaryEdit();
    });
</script>


