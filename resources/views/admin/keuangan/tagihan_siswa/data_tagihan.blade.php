@extends('layouts.admin_new')
@section('title',$dataTitle??$mainTitle??$title??'')
@section('style')
    <link rel="stylesheet" href="{{asset('main/libs/select2/select2.css')}}">
    <link rel="stylesheet" href="{{asset('main/libs/datatables-bs5/datatables.bootstrap5.css')}}?v=20260610-row-border">
    <link rel="stylesheet" href="{{asset('main/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{asset('main/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css')}}">
    <style>
        .trx-log-detail-row > td {
            padding: 0 !important;
            background: #f5f7fb;
            border-left: 3px solid #696cff;
        }

        .trx-log-panel {
            padding: 0.75rem 1rem 1rem;
        }

        .trx-log-panel__header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem 1rem;
            margin-bottom: 0.75rem;
        }

        .trx-log-panel__title {
            font-weight: 600;
            color: #566a7f;
            margin-right: auto;
        }

        .trx-log-panel__title i {
            color: #696cff;
            margin-right: 0.25rem;
        }

        .trx-log-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78rem;
            background: #fff;
            border: 1px solid #d9dee3;
            color: #566a7f;
        }

        .trx-log-table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            white-space: nowrap;
            background: #eef0ff !important;
            color: #566a7f;
        }

        .trx-log-table tbody td {
            font-size: 0.82rem;
            vertical-align: middle;
        }

        .trx-log-metode {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .trx-log-amount--debet {
            color: #ff3e1d;
            font-weight: 600;
        }

        .trx-log-amount--kredit {
            color: #71dd37;
            font-weight: 600;
        }

        .trx-log-empty {
            padding: 1.25rem;
            text-align: center;
            color: #a1acb8;
            font-size: 0.9rem;
        }
    </style>
@endsection
@section('content')
    <h3 class="page-heading d-flex text-gray-900 fw-bold flex-column justify-content-center my-0">
        @if(isset($dataTitle) && isset($mainTitle) && $mainTitle != $dataTitle)
            {{$mainTitle .' - '.$dataTitle}}
        @else
            {{$mainTitle??$title??''}}
        @endif
    </h3>
    <ul class="breadcrumb breadcrumb-style2">
        <li class="breadcrumb-item">
            <a href="{{route('admin.index')}}" class="text-hover-primary">Beranda</a>
        </li>
        @if(isset($title))
            <li class="breadcrumb-item">
                {{$title}}
            </li>
        @endif
        @if(isset($mainTitle))
            <li class="breadcrumb-item">
                {{$mainTitle}}
            </li>
        @endif
        @if(isset($dataTitle) && isset($mainTitle) && $mainTitle != $dataTitle)
            <li class="breadcrumb-item active">
                {{$dataTitle}}
            </li>
        @endif
    </ul>

    <div class="card">
        <div class="card-header">
            <div class="row mb-3">
                <h5 class="mb-0 me-2">{{($dataTitle??$mainTitle??$title)}}</h5>
            </div>
        </div>
        <div class="card-body">
            <div class="row px-5 mb-2">
                <ul class="list-group list-group-timeline">
                    <li class="list-group-item list-group-timeline-danger">
                        <strong>Pastikan browser anda tidak memblokir <i>POP-UP</i>!</strong>
                    </li>
                </ul>
            </div>
            <form id="filter-form">
                <fieldset class="form-fieldset">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-5">
                                <label class="form-label" for="tanggal-pembuatan">Tanggal Buat Tagihan<span
                                        class="text-warning">*</span>(tanggal-bulan-tahun - tanggal-bulan-tahun)</label>
                                <input type="text" id="tanggal-pembuatan" name="filter[tanggal-pembuatan]"
                                       placeholder="tanggal/bulan/tahun"
                                       class="form-control" autocomplete="false" inputmode="numeric"/>
                            </div>
                            <div class="mb-5">
                                <label class="form-label" for="filter_periode">
                                    Periode
                                </label>
                                <select class="form-select" id="filter_periode"
                                        name="filter[periode]"
                                        data-control="select2"
                                        data-placeholder="Pilih Periode">
                                    <option value="all">Semua</option>
                                    @isset($periode)
                                        @foreach($periode as $item)
                                            <option value="{{ $item }}">{{ \App\Support\PeriodeHelper::label($item) }}</option>
                                        @endforeach
                                    @else
                                        <option>data kosong</option>
                                    @endisset
                                </select>
                            </div>
                            <div class="mb-5">
                                <label class="form-label" for="post">
                                    Nama Tagihan
                                </label>
                                <select class="form-select" id="post"
                                        name="filter[post][]"
                                        multiple
                                        data-control="select2"
                                        data-placeholder="Pilih Nama Tagihan">
                                    @isset($post)
                                        @foreach($post as $item)
                                            <option
                                                value="{{$item->tagihan}}">{{$item->tagihan}}</option>
                                        @endforeach
                                    @else
                                        <option>data kosong</option>
                                    @endisset
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="col mb-5">
                                <label class="form-label" for="filter[angkatan]]">
                                    Angkatan Siswa
                                </label>
                                <select class="form-select" id="filter[angkatan]"
                                        name="filter[angkatan]"
                                        data-control="select2"
                                        data-placeholder="Pilih Angkatan Siswa">
                                    <option value="all">Semua</option>
                                    @isset($thn_aka)
                                        @foreach($thn_aka as $item)
                                            <option
                                                value="{{$item->thn_aka}}">{{$item->thn_aka}}</option>
                                        @endforeach
                                    @else
                                        <option>data kosong</option>
                                    @endisset
                                </select>
                            </div>
                            <div class="col mb-5">
                                <label class="form-label" for="filter[kelas]">
                                    Kelas
                                </label>
                                <select class="form-select" id="filter[kelas]" name="filter[kelas][]"
                                        multiple
                                        data-control="select2" data-placeholder="Pilih Kelas">
                                    @isset($kelas)
                                        @foreach($kelas as $item)
                                            <option
                                                value="{{$item->unit}}~~{{$item->jenjang}}~~{{$item->kelas}}">{{$item->unit}}
                                                - {{$item->jenjang}} {{$item->kelas}}</option>
                                        @endforeach
                                    @else
                                        <option>data kosong</option>
                                    @endisset
                                </select>
                            </div>
                            <div class="col mb-5">
                                <label class="form-label" for="filter[siswa]">
                                    Siswa
                                </label>
                                <input class="form-control" id="filter[siswa]" name="filter[siswa]"
                                       placeholder="Masukkan NIS/NAMA Siswa" data-placeholder="Pilih siswa">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-flex justify-content-center flex-column flex-md-row justify-content-md-end gap-4">
                            <button type="button" class="btn btn-facebook" id="cetak-kartu-siswa">
                                <span class="ri-info-card-line me-2"></span>
                                Cetak Kartu Siswa
                            </button>
                            <button type="button" class="btn btn-success" id="cetak-kuitansi">
                                <span class="ri-printer-line me-2"></span>
                                Cetak Kuitansi
                            </button>
                            <button type="button" class="btn btn-whatsapp" id="btn-kirim-wa-massal">
                                <span class="ri-whatsapp-line me-2"></span>
                                Kirim WA Massal
                            </button>
                            <button type="button" class="btn btn-google-plus btn-print-rekap">
                                <span class="ri-file-pdf-2-line me-2"></span>
                                Cetak Rekap
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <span class="ri-reset-left-line me-2"></span>
                                Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span class="ri-search-line me-2"></span>
                                Cari
                            </button>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
        <div class="card-datatable table-responsive text-nowrap">
            <div id="tagihan-urutan-toolbar" class="d-none">
                <button type="button" id="btn-naik-toolbar" class="btn btn-outline-primary me-2" disabled>
                    <span class="ri-arrow-up-line me-1"></span>Naikkan
                </button>
                <button type="button" id="btn-turun-toolbar" class="btn btn-outline-primary me-2" disabled>
                    <span class="ri-arrow-down-line me-1"></span>Turunkan
                </button>
            </div>
            <table class="table table-sm table-bordered table-hover"
                   id="main_table">
                <thead class="table-light">

                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <form id="form-delete" class="mainForm">
        <div class="modal modal-blur fade" id="modal-delete" tabindex="-1" role="dialog" aria-hidden="true"
             data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-header ">
                        <div class="modal-title" id="delete-modal-header">
                            Reversal
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-capitalize text-center py-4">
                        <span class="ri-arrow-go-back-line ri-3x"></span>
                        <h4 id="delete-modal-title">Reversal Pembayaran?</h4>
                        <div id="delete-modal-desc">
                            Anda yakin akan melakukan reversal pembayaran terakhir?
                        </div>
                    </div>
                    <div class="modal-body py-4">
                        <fieldset class="form-fieldset">
                            <div class="mb-3 row">
                                <label for="nocust" class="col-sm-4 col-form-label form-label-sm">NIS</label>
                                <div class="col">
                                    <input type="text" readonly class="form-control  form-control-sm" id="nocust"
                                           name="nocust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="nmcust" class="col-sm-4 col-form-label form-label-sm">Nama Siswa</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="nmcust"
                                           name="nmcust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="billnm" class="col-sm-4 col-form-label form-label-sm">Nama Tagihan</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="billnm"
                                           name="billnm">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="billam" class="col-sm-4 col-form-label form-label-sm">Nominal</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="billam"
                                           name="billam">
                                </div>
                            </div>
                        </fieldset>
                        <input type="hidden" id="delete_id" name="item_id" value="">
                        <input type="hidden" id="user_delete_id" name="custid" value="">
                    </div>
                    <div class="modal-footer ">
                        <div class="w-100">
                            <div class="row">
                                <div class="col">
                                    <input type="reset" class="btn btn-outline-secondary w-100" value="Batal"
                                           data-bs-dismiss="modal">
                                </div>
                                <div class="col">
                                    <input type="submit" value="Reversal" id="delete-submit-btn" class="btn btn-warning w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="form-hapus" class="mainForm">
        <div class="modal modal-blur fade" id="modal-hapus" tabindex="-1" role="dialog" aria-hidden="true"
             data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-header ">
                        <div class="modal-title">Hapus Tagihan</div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-capitalize text-center py-4">
                        <span class="ri-delete-bin-line ri-3x"></span>
                        <h4>Hapus Tagihan Siswa?</h4>
                        <div class="text-muted small">
                            Hanya tagihan yang belum pernah dibayar (PAIDST = 0, INSTALLMENT = 0).
                        </div>
                    </div>
                    <div class="modal-body py-4">
                        <fieldset class="form-fieldset">
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label form-label-sm">NIS</label>
                                <div class="col">
                                    <input type="text" readonly class="form-control form-control-sm" id="hapus_nocust"
                                           name="nocust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label form-label-sm">Nama Siswa</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="hapus_nmcust"
                                           name="nmcust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label form-label-sm">Nama Tagihan</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="hapus_billnm"
                                           name="billnm">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label class="col-sm-4 col-form-label form-label-sm">Nominal</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="hapus_billam"
                                           name="billam_total">
                                </div>
                            </div>
                        </fieldset>
                        <input type="hidden" id="hapus_id" name="item_id" value="">
                        <input type="hidden" id="user_hapus_id" name="custid" value="">
                    </div>
                    <div class="modal-footer ">
                        <div class="w-100">
                            <div class="row">
                                <div class="col">
                                    <input type="reset" class="btn btn-outline-secondary w-100" value="Batal"
                                           data-bs-dismiss="modal">
                                </div>
                                <div class="col">
                                    <input type="submit" value="Hapus" class="btn btn-danger w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <form id="form-ubah-urutan" class="mainForm">
        <div class="modal modal-blur fade" id="modal-ubah-urutan" tabindex="-1" role="dialog" aria-hidden="true"
             data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-status bg-danger"></div>
                    <div class="modal-header ">
                        <div class="modal-title">
                            Ubah Urutan
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-capitalize text-center py-4">
                        <span id="logo-urutan" class="ri-delete-bin-line ri-5x"></span>
                        <h4 id="caption-urutan">Ubah Urutan Tagihan Siswa?</h4>
                        <span id="sub-caption-urutan"></span>
                    </div>
                    <div class="modal-body py-4">
                        <fieldset class="form-fieldset">
                            <div class="mb-3 row">
                                <label for="nocust" class="col-sm-4 col-form-label form-label-sm">NIS</label>
                                <div class="col">
                                    <input type="text" readonly class="form-control  form-control-sm" id="urutan-nocust"
                                           name="nocust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="nmcust" class="col-sm-4 col-form-label form-label-sm">Nama Siswa</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="urutan-nmcust"
                                           name="nmcust">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="billnm" class="col-sm-4 col-form-label form-label-sm">Nama Tagihan</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="urutan-billnm"
                                           name="billnm">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="billam" class="col-sm-4 col-form-label form-label-sm">Nominal</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="urutan-billam"
                                           name="billam">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="furutan" class="col-sm-4 col-form-label form-label-sm">Urutan
                                    Tagihan</label>
                                <div class="col-sm-8">
                                    <input type="text" readonly class="form-control form-control-sm" id="urutan-furutan"
                                           name="furutan">
                                </div>
                            </div>
                        </fieldset>
                        <input type="hidden" id="urutan_tagihan_id" name="item_id" value="">
                        <input type="hidden" id="user_urutan_tagihan_id" name="custid" value="">
                        <input type="hidden" id="urutan_tagihan" name="urutan_tagihan" value="">
                    </div>
                    <div class="modal-footer ">
                        <div class="w-100">
                            <div class="row">
                                <div class="col">
                                    <input type="reset" class="btn btn-outline-secondary w-100" value="Batal"
                                           data-bs-dismiss="modal">
                                </div>
                                <div class="col">
                                    <input id="submit-urutan-tagihan" type="submit" value="Naikkan"
                                           class="btn btn-secondary w-100">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="{{asset('main/libs/select2/select2.js')}}"></script>
    <script src="{{asset('main/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
    <script src="{{asset('js/va-format.js')}}?v=20260619"></script>
    <script src="{{asset('js/datatableCustom/Datatable-0-4.js')}}?v=20261125-periode-nonspp"></script>
    <script>
        window.DATA_TAGIHAN_BOOT = {
            columnUrl: @json($columnsUrl ?? null),
            dataUrl: @json($datasUrl ?? null),
            prefetchedColumns: @json($tableColumns ?? []),
        };
    </script>
    <script src="{{asset('js/data-tagihan-init.js')}}?v=20260917-nis-order"></script>
    <script src="{{asset('main/libs/moment/moment.js')}}"></script>
    <script src="{{asset('main/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js')}}"></script>

    <script type="module">
        import * as pdfjsLib from 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.10.38/pdf.min.mjs';

        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.10.38/pdf.worker.min.mjs';
    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/pdfmake.min.js"
            integrity="sha512-axXaF5grZBaYl7qiM6OMHgsgVXdSLxqq0w7F4CQxuFyrcPmn0JfnqsOtYHUun80g6mRRdvJDrTCyL8LQqBOt/Q=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.12/vfs_fonts.min.js"
            integrity="sha512-EFlschXPq/G5zunGPRSYqazR1CMKj0cQc8v6eMrQwybxgIbhsfoO5NAMQX3xFDQIbFlViv53o7Hy+yCWw6iZxA=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @include('partials.pdf_kop_assets')
    @include('partials.kuitansi_alsyukro')

    <script type="text/javascript">
        const select2 = $(`[data-control='select2']`);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function formatRupiah(amount) {
            const value = Number(amount);
            if (!Number.isFinite(value)) return 'Rp 0';
            return 'Rp. ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function formatPeriodeLabel(periode) {
            const raw = (periode == null ? '' : String(periode)).trim();
            if (!raw) return '-';
            if (/^\d{6}$/.test(raw)) {
                const months = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];
                const month = parseInt(raw.substring(4, 6), 10);
                if (month >= 1 && month <= 12) {
                    return months[month - 1] + ' ' + raw.substring(0, 4);
                }
            }
            return raw;
        }

        let dtOptions = {
            tableId: 'main_table',
            formId: 'filter-form',
            columnUrl: '{{($columnsUrl??null)}}',
            dataUrl: '{{($datasUrl??null)}}',
            prefetchedColumns: window.DATA_TAGIHAN_BOOT?.prefetchedColumns ?? [],
            dataColumns: [],
            thead: true,
            tfoot: true,
            scrollX: true,
            order: [[2, 'asc']],
            paging: true,
            searching: true,
            fixedHeader: false,
            pageLength: 10,
            lengthMenu: [10, 25, 50, 75, 100],
            select: true,
            rowId: 'AA',
            buttons: ["excel", "pdf", "print"],
            excelCurrencyTotal: true,
            pdfOrientation: 'landscape',
            pdfPageSize: 'A3',
            pdfMargins: [10, 14, 10, 14],
            pdfFontSize: 6,
            pdfHeaderFontSize: 7,
        };

        function initDataTagihanTable() {
            if (window.__dataTagihanTableBooted) {
                return;
            }
            window.__dataTagihanTableBooted = true;
            if (!dtOptions.columnUrl || !dtOptions.dataUrl) {
                console.error('Data Tagihan: URL tabel tidak lengkap', dtOptions);
                if (typeof errorAlert === 'function') {
                    errorAlert('Konfigurasi tabel tidak lengkap (columnUrl/dataUrl). Silahkan hubungi admin.');
                }
                return;
            }
            if (typeof getDT !== 'function') {
                console.error('Data Tagihan: fungsi getDT tidak ditemukan — script Datatable gagal dimuat');
                if (typeof errorAlert === 'function') {
                    errorAlert('Script tabel gagal dimuat. Tekan Ctrl+F5 untuk muat ulang halaman.');
                }
                return;
            }
            getDT(dtOptions);
            setTimeout(ensureUrutanToolbarButtons, 300);
            $(`#${dtOptions.tableId}`).on('init.dt draw.dt select.dt deselect.dt', function () {
                ensureUrutanToolbarButtons();
                syncTagihanCheckboxSelection();
                updateUrutanToolbarState();
            });
            $(`#${dtOptions.tableId}`).on('draw.dt', function () {
                closeAllTransLogRows();
            });
            if (dtOptions.formId) {
                let filterForm = $(`#${dtOptions.formId}`);
                filterForm.on('submit', function (e) {
                    e.preventDefault();
                    dataReFilter(dtOptions.tableId);
                });
                filterForm.on('reset', function (e) {
                    setTimeout(function () {
                        dataReFilter(dtOptions.tableId);
                        const select2InForm = select2.filter(`#${dtOptions.formId} [data-control='select2']`);
                        if (select2InForm.length) {
                            select2InForm.each(function () {
                                let $this = $(this);
                                $this.trigger('change');
                            });
                        }
                    }, 0);
                });
            }
        }

        const modalDeleteElement = document.getElementById('modal-delete');
        const modalDelete = new bootstrap.Modal(document.getElementById('modal-delete'));
        const modalHapusElement = document.getElementById('modal-hapus');
        const modalHapus = new bootstrap.Modal(document.getElementById('modal-hapus'));

        const modalUrutElement = document.getElementById('modal-ubah-urutan');
        const modalUrut = new bootstrap.Modal(document.getElementById('modal-ubah-urutan'));

        modalDeleteElement.addEventListener('hide.bs.modal', function () {
            const form = document.getElementById('form-delete');
            form.reset();
        });

        modalHapusElement.addEventListener('hide.bs.modal', function () {
            const form = document.getElementById('form-hapus');
            form.reset();
        });

        function fillFormValue(id, rowEl) {
            const rowData = DT[`${dtOptions.tableId}`].row(rowEl).data();
            Object.entries(rowData).forEach(([key, value]) => {
                let input = document.querySelector(`#${id} [name="${key.toLowerCase()}"]`);
                if (input) {
                    input.value = value ?? '';
                }
            });
            if (id === 'form-ubah-urutan') {
                const urutanId = document.getElementById('urutan_tagihan_id');
                const custId = document.getElementById('user_urutan_tagihan_id');
                const furutan = document.getElementById('urutan-furutan');
                if (urutanId) urutanId.value = rowData.item_id ?? rowData.AA ?? '';
                if (custId) custId.value = rowData.CUSTID ?? '';
                if (furutan) furutan.value = rowData.FUrutan ?? rowData.furutan ?? '0';
            }
            if (id === 'form-delete') {
                const deleteId = document.getElementById('delete_id');
                const custId = document.getElementById('user_delete_id');
                const billPaid = parseInt(rowData.BILLPAID ?? rowData.billpaid ?? '0', 10) || 0;

                if (billPaid <= 0) {
                    return;
                }

                if (deleteId) deleteId.value = rowData.item_id ?? rowData.AA ?? '';
                if (custId) custId.value = rowData.CUSTID ?? '';
            }
            if (id === 'form-hapus') {
                const hapusId = document.getElementById('hapus_id');
                const custId = document.getElementById('user_hapus_id');
                const billPaid = parseInt(rowData.BILLPAID ?? rowData.billpaid ?? '0', 10) || 0;
                const installment = parseInt(rowData.INSTALLMENT ?? rowData.installment ?? '0', 10) || 0;
                const paidSt = parseInt(rowData.PAIDST ?? rowData.paidst ?? '0', 10) || 0;

                if (billPaid > 0 || installment > 0 || paidSt !== 0) {
                    warningAlert('Tagihan tidak dapat dihapus. Syarat: PAIDST = 0, INSTALLMENT = 0, belum pernah dibayar.');
                    return;
                }

                document.getElementById('hapus_nocust').value = rowData.NOCUST ?? '';
                document.getElementById('hapus_nmcust').value = rowData.NMCUST ?? '';
                document.getElementById('hapus_billnm').value = rowData.BILLNM ?? '';
                document.getElementById('hapus_billam').value = rowData.BILLAM_TOTAL ?? rowData.BILLAM ?? '';
                if (hapusId) hapusId.value = rowData.item_id ?? rowData.AA ?? '';
                if (custId) custId.value = rowData.CUSTID ?? '';
            }
        }

        function canChangeUrutan(rowEl) {
            const rowData = DT[`${dtOptions.tableId}`].row(rowEl).data();
            const urut = parseInt(rowData?.FUrutan ?? rowData?.furutan ?? '0', 10);
            if (!Number.isFinite(urut) || urut <= 0) {
                warningAlert('Tagihan dengan urutan 0 tidak dapat dinaikkan atau diturunkan.');
                return false;
            }
            return true;
        }

        function getSelectedTagihanRows() {
            if (!DT[`${dtOptions.tableId}`]) {
                return [];
            }
            return DT[`${dtOptions.tableId}`].rows({selected: true}).data().toArray();
        }

        function getSelectedTagihanRow(showAlert = true) {
            const selectedRows = getSelectedTagihanRows();
            if (selectedRows.length === 0) {
                if (showAlert) {
                    warningAlert('Pilih 1 data tagihan dulu.');
                }
                return null;
            }
            if (selectedRows.length > 1) {
                if (showAlert) {
                    warningAlert('Pilih 1 data saja untuk ubah urutan.');
                }
                return null;
            }
            return selectedRows[0];
        }

        function syncTagihanCheckboxSelection() {
            const dt = DT[`${dtOptions.tableId}`];
            if (!dt) {
                return;
            }

            const selectedIndexes = dt.rows({selected: true}).indexes().toArray();
            $('#main_table .checkbox-siswa').each(function () {
                const rowIndex = dt.row($(this).closest('tr')).index();
                this.checked = selectedIndexes.includes(rowIndex);
            });
        }

        function updateUrutanToolbarState() {
            const naikBtn = document.getElementById('btn-naik-toolbar');
            const turunBtn = document.getElementById('btn-turun-toolbar');
            if (!naikBtn || !turunBtn) {
                return;
            }

            const selected = getSelectedTagihanRow(false);
            const urut = parseInt(selected?.FUrutan ?? selected?.furutan ?? '0', 10);
            const canChange = !!selected && Number.isFinite(urut) && urut > 0;

            naikBtn.disabled = !canChange;
            turunBtn.disabled = !canChange;
        }

        function submitUbahUrutanDirect(direction) {
            const selected = getSelectedTagihanRow();
            if (!selected) {
                return;
            }

            const urut = parseInt(selected?.FUrutan ?? selected?.furutan ?? '0', 10);
            if (!Number.isFinite(urut) || urut <= 0) {
                warningAlert('Tagihan dengan urutan 0 tidak dapat dinaikkan atau diturunkan.');
                return;
            }

            const itemId = selected.item_id ?? selected.AA;
            if (!itemId) {
                warningAlert('Data tagihan tidak valid.');
                return;
            }

            loadingAlert(direction === 'naik' ? 'Menaikkan urutan tagihan...' : 'Menurunkan urutan tagihan...');
            let url = '{{route('admin.keuangan.tagihan-siswa.data-tagihan.ubah-urutan',':id')}}';
            url = url.replace(':id', itemId);
            const form = new FormData();
            form.append('urutan_tagihan', direction);
            form.append('custid', selected.CUSTID ?? '');

            fetch(new Request(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: form
            }))
                .then(async response => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw {status: response.status, message: data.message || response.statusText, errors: data.errors};
                    }
                    return data;
                })
                .then(data => {
                    dataReload(dtOptions.tableId);
                    successAlert(data.message || 'Urutan tagihan berhasil diubah.');
                })
                .catch(error => {
                    errorAlert(error.message || 'Gagal mengubah urutan tagihan.');
                });
        }

        function ensureUrutanToolbarButtons() {
            const actionBar = document.querySelector(`#${dtOptions.tableId}_wrapper .dt-action-buttons`);
            const dtButtons = actionBar?.querySelector('.dt-buttons');
            const sourceToolbar = document.getElementById('tagihan-urutan-toolbar');
            const naikBtn = document.getElementById('btn-naik-toolbar');
            const turunBtn = document.getElementById('btn-turun-toolbar');

            if (!actionBar || !dtButtons || !naikBtn || !turunBtn) {
                return;
            }

            if (naikBtn.dataset.mounted !== '1') {
                naikBtn.addEventListener('click', () => submitUbahUrutanDirect('naik'));
                turunBtn.addEventListener('click', () => submitUbahUrutanDirect('turun'));
                naikBtn.dataset.mounted = '1';
            }

            if (naikBtn.closest('.dt-action-buttons') !== actionBar) {
                actionBar.insertBefore(turunBtn, dtButtons);
                actionBar.insertBefore(naikBtn, turunBtn);
            }

            if (sourceToolbar && !sourceToolbar.children.length) {
                sourceToolbar.remove();
            }

            updateUrutanToolbarState();
        }

        function buildWaPayloadFromRows(rows) {
            const payload = {};
            (rows || []).forEach((row) => {
                const custId = String(row?.CUSTID ?? '').trim();
                const billId = String(row?.item_id ?? row?.AA ?? '').trim();
                if (!custId || !billId) {
                    return;
                }
                if (!payload[custId]) {
                    payload[custId] = [];
                }
                if (!payload[custId].includes(billId)) {
                    payload[custId].push(billId);
                }
            });
            return payload;
        }

        function currentCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                || '{{ csrf_token() }}';
        }

        function sendWaTagihan(tagihanPayload, label) {
            const keys = Object.keys(tagihanPayload || {});
            if (keys.length === 0) {
                warningAlert('Tidak ada tagihan yang dipilih.');
                return;
            }

            loadingAlert(`Mengirim WhatsApp ${label || ''}<br><span class="text-danger">*</span> Jangan menutup atau memuat ulang halaman!`);

            fetch(@json(route('admin.keuangan.tagihan-siswa.data-tagihan.send-wa')), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': currentCsrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ tagihan: tagihanPayload }),
            })
                .then(async (response) => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw { status: response.status, message: data.message || response.statusText };
                    }
                    return data;
                })
                .then((data) => {
                    successAlert(data.message || 'Pesan WhatsApp masuk antrian.');
                })
                .catch((error) => {
                    errorAlert(error.message || 'Gagal mengirim WhatsApp.');
                });
        }

        document.querySelector('#main_table tbody').addEventListener('click', function (e) {
            if (e.target.closest('.btn-kuitansi')) {
                const rowEl = e.target.closest('tr');
                if (rowEl && typeof window.generateKuitansiFromRows === 'function') {
                    const rowData = DT[`${dtOptions.tableId}`].row(rowEl).data();
                    window.generateKuitansiFromRows(rowData ? [rowData] : []);
                }
                return;
            }
            if (e.target.closest('.btn-kirim-wa')) {
                const rowEl = e.target.closest('tr');
                if (!rowEl) return;
                const rowData = DT[`${dtOptions.tableId}`].row(rowEl).data();
                if (!rowData) {
                    warningAlert('Data baris tidak ditemukan.');
                    return;
                }
                if (!rowData.has_wa) {
                    warningAlert('Nomor WhatsApp siswa belum diisi. Lengkapi No WA di Data Siswa.');
                    return;
                }
                if (!confirm(`Kirim notifikasi WA untuk tagihan "${rowData.BILLNM || '-'}" atas nama ${rowData.NMCUST || '-'}?`)) {
                    return;
                }
                sendWaTagihan(buildWaPayloadFromRows([rowData]), 'per tagihan');
                return;
            }
            if (e.target.closest('.btn-reversal')) {
                const rowEl = e.target.closest('tr');
                if (rowEl) {
                    fillFormValue('form-delete', rowEl);
                    const deleteId = document.getElementById('delete_id');
                    if (deleteId?.value) {
                        modalDelete.show();
                    }
                }
            }
            if (e.target.closest('.btn-hapus-tagihan')) {
                const rowEl = e.target.closest('tr');
                if (rowEl) {
                    fillFormValue('form-hapus', rowEl);
                    const hapusId = document.getElementById('hapus_id');
                    if (hapusId && hapusId.value) {
                        modalHapus.show();
                    }
                }
            }
        });

        document.getElementById('btn-kirim-wa-massal')?.addEventListener('click', function () {
            const selected = getSelectedTagihanRows();
            if (!selected.length) {
                warningAlert('Pilih minimal 1 tagihan terlebih dahulu.');
                return;
            }

            const withWa = selected.filter((row) => row.has_wa);
            const withoutWa = selected.length - withWa.length;
            if (!withWa.length) {
                warningAlert('Semua tagihan terpilih belum punya No WA. Lengkapi di Data Siswa.');
                return;
            }

            let confirmMsg = `Kirim notifikasi WA untuk ${withWa.length} tagihan terpilih?`;
            if (withoutWa > 0) {
                confirmMsg += `\n\n${withoutWa} tagihan dilewati karena No WA kosong.`;
            }
            if (!confirm(confirmMsg)) {
                return;
            }

            sendWaTagihan(buildWaPayloadFromRows(withWa), 'massal');
        });

        $(document).on('click', '#main_table tbody .btn-detail-trx', async function (e) {
            e.preventDefault();
            e.stopPropagation();

            const $rowEl = $(this).closest('tr');
            const dtRow = DT[`${dtOptions.tableId}`].row($rowEl);
            const rowData = dtRow.data();
            if (!rowData) {
                warningAlert('Data baris tidak ditemukan.');
                return;
            }

            await toggleTransLogRow($rowEl, rowData, this);
        });

        function closeAllTransLogRows() {
            $('#main_table tbody tr.trx-log-detail-row').remove();
            $('#main_table tbody .btn-detail-trx').each(function () {
                $(this).text('+');
            });
        }

        window.ensureUrutanToolbarButtons = ensureUrutanToolbarButtons;
        window.syncTagihanCheckboxSelection = syncTagihanCheckboxSelection;
        window.updateUrutanToolbarState = updateUrutanToolbarState;
        window.closeAllTransLogRows = closeAllTransLogRows;

        async function toggleTransLogRow($rowEl, rowData, buttonEl) {
            const billId = rowData.item_id ?? rowData.AA;
            if (!billId) {
                warningAlert('Data tagihan tidak valid.');
                return;
            }

            const detailId = `trx-log-${billId}`;
            const $existing = $(`#${detailId}`);
            if ($existing.length) {
                $existing.remove();
                buttonEl.textContent = '+';
                return;
            }

            closeAllTransLogRows();

            let logs = Array.isArray(rowData.TRX_LOGS) ? rowData.TRX_LOGS : [];
            if (!logs.length) {
                logs = await fetchTransLog(rowData);
                rowData.TRX_LOGS = logs;
            }

            const colCount = $rowEl.children('td').length || 1;
            const detailHtml = buildTransLogHtml(rowData);
            $rowEl.after(
                `<tr class="trx-log-detail-row" id="${detailId}"><td colspan="${colCount}" class="p-0">${detailHtml}</td></tr>`
            );
            buttonEl.textContent = '-';
        }

        async function fetchTransLog(rowData) {
            try {
                const params = new URLSearchParams({
                    custid: rowData.CUSTID ?? '',
                    billnm: rowData.BILLNM ?? '',
                    bill_transno: rowData.BILL_TRANSNO ?? ''
                });
                const aa = rowData.item_id ?? rowData.AA;
                const url = `{{url('admin/keuangan/tagihan-siswa/data-tagihan/get-trans-log')}}/${aa}?${params.toString()}`;
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    }
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok) {
                    throw new Error(result.message || `Gagal ambil log (${response.status})`);
                }
                return Array.isArray(result.logs) ? result.logs : [];
            } catch (e) {
                errorAlert(e.message || 'Gagal ambil log transaksi');
                return [];
            }
        }

        function metodeBadge(metode) {
            const label = (metode ?? '-').toString().trim() || '-';
            const upper = label.toUpperCase();
            let cls = 'bg-label-secondary';
            if (upper.includes('CASH') || upper.includes('TELLER')) cls = 'bg-label-primary';
            else if (upper.includes('REVERSAL') || upper.includes('JURNAL')) cls = 'bg-label-warning';
            else if (upper.includes('TRANSFER') || upper.includes('VA')) cls = 'bg-label-info';
            return `<span class="badge trx-log-metode ${cls}">${label}</span>`;
        }

        function buildTransLogHtml(rowData) {
            const logs = Array.isArray(rowData.TRX_LOGS) ? rowData.TRX_LOGS : [];

            const rows = logs.length
                ? logs.map((log, idx) => {
                    const debet = Number(log.debet ?? 0);
                    const kredit = Number(log.kredit ?? 0);
                    return `
                    <tr>
                        <td class="text-center text-muted">${idx + 1}</td>
                        <td class="text-nowrap">${log.trxdate ?? '-'}</td>
                        <td>${metodeBadge(log.metode)}</td>
                        <td class="text-end trx-log-amount--debet">${debet > 0 ? formatRupiah(debet) : '-'}</td>
                        <td class="text-end trx-log-amount--kredit">${kredit > 0 ? formatRupiah(kredit) : '-'}</td>
                        <td>${log.fidbank ?? '-'}</td>
                        <td class="text-nowrap">${log.transno ?? '-'}</td>
                        <td class="text-nowrap small text-muted">${log.noreff ?? '-'}</td>
                    </tr>
                `;
                }).join('')
                : '';

            const tableBody = rows || `
                <tr>
                    <td colspan="8">
                        <div class="trx-log-empty">
                            <i class="ri-file-list-3-line ri-lg d-block mb-1"></i>
                            Tidak ada log transaksi
                        </div>
                    </td>
                </tr>
            `;

            return `
                <div class="trx-log-panel">
                    <div class="trx-log-panel__header">
                        <div class="trx-log-panel__title">
                            <i class="ri-history-line"></i> Riwayat Transaksi
                        </div>
                        <span class="trx-log-chip"><strong>Tagihan:</strong> ${rowData.BILLNM ?? '-'}</span>
                        <span class="trx-log-chip"><strong>NIS:</strong> ${rowData.NOCUST ?? '-'}</span>
                        <span class="trx-log-chip"><strong>Nama:</strong> ${rowData.NMCUST ?? '-'}</span>
                        <span class="trx-log-chip"><strong>AA:</strong> ${rowData.item_id ?? rowData.AA ?? '-'}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover trx-log-table mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 48px;">No</th>
                                    <th>Tanggal</th>
                                    <th>Metode</th>
                                    <th class="text-end">Debet</th>
                                    <th class="text-end">Kredit</th>
                                    <th>FID Bank</th>
                                    <th>Trans No</th>
                                    <th>No Ref</th>
                                </tr>
                            </thead>
                            <tbody>${tableBody}</tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        document.getElementById('form-delete').addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm('delete');
        });

        document.getElementById('form-hapus').addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm('hapus');
        });

        document.getElementById('form-ubah-urutan').addEventListener('submit', function (e) {
            e.preventDefault();
            submitForm('ubah-urutan');
        })


        function submitForm(form) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let request, item_id, user_id, url = null;
            switch (form) {
                case 'delete':
                    loadingAlert('Memproses data....');
                    item_id = document.getElementById('delete_id').value;
                    user_id = document.getElementById('user_delete_id').value;
                    url = '{{route('admin.keuangan.tagihan-siswa.data-tagihan.destroy',':id')}}'
                    url = url.replace(':id', item_id)

                    request = new Request(
                        url, {
                            method: "DELETE",
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            }, body: JSON.stringify({
                                user_id: user_id
                            })
                        });
                    break;
                case 'hapus':
                    loadingAlert('Menghapus tagihan....');
                    item_id = document.getElementById('hapus_id').value;
                    user_id = document.getElementById('user_hapus_id').value;
                    url = '{{route('admin.keuangan.tagihan-siswa.data-tagihan.hapus',':id')}}';
                    url = url.replace(':id', item_id);

                    request = new Request(url, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            user_id: user_id,
                        }),
                    });
                    break;
                case'ubah-urutan':
                    loadingAlert('Mengubah Urutan....');
                    item_id = document.getElementById('urutan_tagihan_id').value;
                    user_id = document.getElementById('user_urutan_tagihan_id').value;
                    url = '{{route('admin.keuangan.tagihan-siswa.data-tagihan.ubah-urutan',':id')}}';
                    url = url.replace(':id', item_id);
                    const urutForm = document.getElementById('form-ubah-urutan');
                    const form = new FormData(urutForm)
                    request = new Request(
                        url, {
                            method: "POST",
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                            }, body: form
                        });
                    break;
                default:
                    errorAlert('Data tidak valid!');
                    return;
            }

            fetch(request)
                .then(async response => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw {status: response.status, message: data.message || response.statusText};
                    }
                    return data;
                })
                .then(data => {
                    dataReload(dtOptions.tableId);
                    successAlert(data.message);
                    modalDelete.hide();
                    modalHapus.hide();
                    modalUrut.hide();
                })
                .catch(error => {
                    if (error.status === 422) {
                        const errors = error.error || error.errors;
                        errorAlert(error.message);
                        if (errors) {
                            processErrors(errors)
                        }
                    } else {
                        const errorMessages = {
                            401: 'Sesi anda sudah habis 🙏 <br>Silahkan muat ulang halaman untuk melanjutkan! <br> jika masalah masih terjadi silahkan login kembali!',
                            403: 'Anda tidak memiliki izin untuk mengakses halaman ini 😖',
                            404: 'Halaman yang dituju tidak ditemukan 🧐',
                            405: 'Metode tidak valid 🧐 <br>silahkan muat ulang halaman dan coba lagi!',
                            419: 'Sesi anda sudah habis 🙏 <br>Silahkan muat ulang halaman untuk melanjutkan! <br> jika masalah masih terjadi silahkan login kembali!',
                            429: 'Terlalu banyak permintaan akses <br>silahkan tunggu beberapa saat 🙏',
                        };
                        errorAlert(errorMessages[error.status] || "Terjadi kesalahan, silahkan coba memuat ulang halaman");
                    }
                });
        }

        $(document).on('change', '#main_table .checkbox-siswa', function (e) {
            e.stopPropagation();
            const dt = DT[`${dtOptions.tableId}`];
            if (!dt) {
                return;
            }

            const $row = $(this).closest('tr');
            if (this.checked) {
                $('#main_table .checkbox-siswa').not(this).prop('checked', false);
                dt.rows().deselect();
                dt.row($row).select();
            } else {
                dt.row($row).deselect();
            }
            updateUrutanToolbarState();
        });

        document.addEventListener("DOMContentLoaded", function () {
            document.addEventListener('click', function (e) {
                if (e.target.closest('.paginate_button, .buttons-excel, .buttons-pdf, .buttons-print')) {
                    setTimeout(ensureUrutanToolbarButtons, 120);
                }
            });

            $(document).on('click', '.btn-print-rekap', function (e) {
                loadingAlert(`Membuat Rekap ... <br> Proses ini membutuhkan waktu beberapa saat<br><hr>
                    <p><span class="badge badge-dot bg-danger me-1"></span> Pastikan browser anda tidak memblokir <i>POP-UP</i>! </p>
                `);
                let data = $(`#${dtOptions.formId}`).serialize();
                if (data) {
                    const csrfToken = $('meta[name="csrf-token"]').attr('content')
                    let ajaxOptions = {
                        url: '{{route('admin.keuangan.tagihan-siswa.data-tagihan.cetak-rekap')}}',
                        type: 'get',
                        data: data,
                        datatype: 'json',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        contentType: false,
                        processData: true,
                        cache: false,
                        xhrFields: {
                            responseType: 'blob'
                        },
                        timeout: 180000
                    }
                    $.ajax(ajaxOptions).done(function (response, status, xhr) {
                        try {
                            let blob = new Blob([response], {type: 'application/pdf'});
                            if (typeof window.navigator.msSaveBlob !== 'undefined') {
                                window.navigator.msSaveBlob(blob, filename);
                            } else {
                                let URL = window.URL || window.webkitURL;
                                let previewUrl = URL.createObjectURL(blob);
                                window.open(previewUrl, '_blank');
                            }

                        } catch (ex) {
                            console.log(ex);
                        }
                        successAlert('File tagihan terbuka pada tab baru');
                    }).fail(function (xhr) {
                        if (xhr.status === 422) {
                            const errMessage = response.message || xhr.responseJSON.message;
                            errorAlert(errMessage)
                        } else {
                            const errMessages = {
                                401: 'Anda tidak memiliki izin untuk mengakses halaman ini 😖',
                                403: 'Anda tidak memiliki izin untuk mengakses halaman ini 😖',
                                404: 'Halaman yang dituju tidak ditemukan 🧐',
                                405: 'Metode tidak valid 🧐 <br>silahkan muat ulang halaman dan coba lagi!',
                                419: 'token anda sudah tidak valid 🙏 <br>Silahkan muat ulang halaman untuk mendapat token baru!',
                                429: 'Terlalu banyak permintaan akses <br>silahkan tunggu beberapa saat 🙏',
                                '5xx': 'Terjadi kesalahan saat memproses permintaan 😵‍💫. <br> silahkan muat ulang halaman'
                            };
                            const errMessage =
                                errMessages[xhr.status] ||
                                (xhr.status >= 500 && xhr.status <= 504 ? errMessages['5xx'] :
                                    'Tidak dapat terhubung ke server <br> Silahkan coba muat ulang halaman atau periksa koneksi internet anda.');
                            errorAlert(errMessage);
                        }
                    })
                } else {
                    warningAlert('Isikan form')
                }
            });

            if (select2.length) {
                select2.each(function () {
                    let $this = $(this);
                    // select2Focus($this);
                    $this.wrap('<div class="position-relative"></div>').select2({
                        placeholder: 'Select value',
                        dropdownParent: $this.parent()
                    });
                });
            }

            let date = $('#tanggal-pembuatan');
            date.daterangepicker({
                autoUpdateInput: false,
                todayHighlight: true,
                autoclose: true,
                locale: {
                    format: 'DD-MM-YYYY',
                    separator: " - ",
                    applyLabel: "Terapkan",
                    cancelLabel: "Batal",
                    fromLabel: "Dari",
                    toLabel: "Ke",
                    customRangeLabel: "Kustom",
                    daysOfWeek: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
                    monthNames: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"],
                    firstDay: 0,
                },
                maxDate: moment()
            }, function (start, end) {
                let duration = end.diff(start, 'days');
                if (duration > 100) {
                    warningAlert("Maksimal 100 hari.");
                    date.data('daterangepicker').setStartDate(start);
                    date.data('daterangepicker').setEndDate(start.clone().add(6, 'days'));
                }
            });

            date.on('apply.daterangepicker hide.daterangepicker', function (ev, picker) {
                if (picker.startDate && picker.endDate) {
                    $(this).val(picker.startDate.format('DD-MM-YYYY') + ' ~ ' + picker.endDate.format('DD-MM-YYYY'));
                }
            });

            date.on('cancel.daterangepicker', function (ev, picker) {
                $(this).val('');
            });

            date.on('apply.daterangepicker', function (ev, picker) {
                let duration = picker.endDate.diff(picker.startDate, 'days');
                if (duration > 6) {
                    picker.setEndDate(picker.startDate.clone().add(2, 'days'));
                }
            });

            pdfMake.fonts = {
                Times: {
                    normal: 'https://cdn.jsdelivr.net/npm/@canvas-fonts/times-new-roman@1.0.4/Times New Roman.ttf',
                    bold: 'https://cdn.jsdelivr.net/npm/@canvas-fonts/times-new-roman-bold@1.0.4/Times New Roman Bold.ttf',
                    italics: 'https://cdn.jsdelivr.net/npm/@canvas-fonts/times-new-roman-italic@1.0.4/Times New Roman Italic.ttf',
                    bolditalics: 'https://cdn.jsdelivr.net/npm/@canvas-fonts/times-new-roman-bold@1.0.4/Times New Roman Bold.ttf'
                }, Roboto: {
                    normal: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Regular.ttf',
                    bold: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Medium.ttf',
                    italics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-Italic.ttf',
                    bolditalics: 'https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.66/fonts/Roboto/Roboto-MediumItalic.ttf'
                },
            };

            const instansi = {
                nama_instansi: "{{ config('app.nama_instansi') }}",
                nama_sub_1: "{{ config('app.nama_sub_instansi_1') }}",
                nama_sub_2: "{{ config('app.nama_sub_instansi_2') }}",
                akreditasi: "{{ config('app.akreditasi') }}",
                alamat: "{{ config('app.alamat') }}",
                kontak: {
                    telepon: "{{ config('app.telepon') }}",
                    email: "{{ config('app.email') }}",
                    website: "{{ config('app.website') }}"
                }
            };
            const headerLogo = "{{ base64_encode(file_get_contents(public_path(config('app.logo')))) }}";
            const tandaTangan = @json($tanda_tangan);
            const userName = @json(Auth::user()?->name ?? Auth::user()?->users ?? '');
            const domisili = "{{ config('app.domisili') }}";
            const tanggalSekarang = "{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}";
            const APP_VA_PREFIX = @json((string) (config('app.nova') ?: '96240'));
            const showVA = (nis) => typeof formatNoVA === 'function'
                ? formatNoVA(nis, APP_VA_PREFIX)
                : (() => {
                    const digits = String(nis ?? '').replace(/\D/g, '');
                    if (!digits) return '';
                    const padLen = 16 - APP_VA_PREFIX.length;
                    return APP_VA_PREFIX + digits.padStart(padLen, '0');
                })();

            async function generatePdf(title, bodyContent, unit_logo = false, options = {}) {
                try {
                    let logo = 'data:{{ config('app.logo_mime') }};base64,' + headerLogo;

                    if (unit_logo) {
                        logo = await getLogoUnit(unit_logo);
                    }

                    const orientation = 'portrait';
                    const pageSize = options.pageSize || 'A4';
                    const pageMargins = options.pageMargins || [20, 20, 20, 20];
                    const tanggalSekarang = new Date().toLocaleDateString('id-ID', {
                        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                    });
                    const availableWidth = getContentWidth(pageSize, orientation, pageMargins);

                    // Header (shared)
                                        const headerTable = (typeof buildPdfKopHeader === 'function')
                        ? buildPdfKopHeader(logo)
                        : {
                            alignment: 'center',
                            table: {
                                widths: [60, '*'],
                                body: [[
                                    logo ? { image: logo, width: 60, alignment: 'center' } : '',
                                    {
                                        stack: [
                                            { text: (instansi.nama_instansi || '').toUpperCase(), style: 'headerBig' },
                                            instansi.alamat ? { text: instansi.alamat, style: 'headerSmall' } : '',
                                        ],
                                        alignment: 'center'
                                    }
                                ]]
                            },
                            layout: 'noBorders'
                        };

                    // Footer (shared)
                    const footer = {
                        columns: [
                            {text: '', width: '*'},
                            {
                                stack: [
                                    {
                                        text: `${domisili}, ${tanggalSekarang}`,
                                        margin: [0, 10, 0, 0],
                                        alignment: 'center'
                                    },
                                    tandaTangan ? {
                                        image: tandaTangan,
                                        width: 100,
                                        alignment: 'center'
                                    } : {},
                                    {text: userName, alignment: 'center'}
                                ],
                                width: 'auto'
                            }
                        ]
                    };

                    // Combine all content
                    const content = [
                        headerTable,
                        {
                            margin: [0, 5, 0, 5],
                            canvas: [
                                {type: 'line', x1: 0, y1: 0, x2: availableWidth, y2: 0, lineWidth: 2},
                                {
                                    type: 'line',
                                    x1: 0,
                                    y1: 3,
                                    x2: availableWidth,
                                    y2: 3,
                                    lineWidth: 0.5,
                                    lineColor: '#888'
                                }
                            ]
                        },
                    ];
                    if (title) {
                        content.push({
                            text: String(title || '').toUpperCase(),
                            style: 'title',
                            decoration: options.titleUnderline ? 'underline' : undefined,
                            margin: [0, 5, 0, 5],
                        });
                    }
                    content.push(...(bodyContent || []));
                    if (!options.skipFooter) {
                        content.push(footer);
                    }

                    // PDF definition
                    const docDefinition = {
                        info: {
                            title: String(title || 'KARTU TAGIHAN SISWA').toUpperCase(),
                            subject: 'KARTU TAGIHAN SISWA'
                        },
                        pageSize: pageSize,
                        pageOrientation: orientation,
                        pageMargins: pageMargins,
                        content: content,
                        styles: {
                            headerBig: {fontSize: 16, bold: true, alignment: 'center'},
                            headerSmall: {fontSize: 12, alignment: 'center'},
                            title: {fontSize: 14, bold: true, alignment: 'center'},
                            subTitle: {fontSize: 12, bold: true},
                            tableHeader: {bold: true, fillColor: '#ededed', alignment: 'center'},
                            small: {fontSize: 9, alignment: 'center'},
                            tableFont: {fontSize: 5}
                        },
                        defaultStyle: {font: 'Times'}
                    };

                    pdfMake.createPdf(docDefinition).open();

                    successAlert('File telah didownload <br>' +
                        '<p><span class="badge badge-dot bg-danger me-1"></span> Cek pada menu unduhan browser anda untuk memeriksa!</p>');
                } catch (e) {
                    console.error('Error generating PDF:', e);
                    errorAlert(e.message);
                }
            }

            function formatMetodePembayaran(data, noreff) {
                if (String(noreff || '').trim().toLowerCase() === 'mobile') {
                    return 'ANDROID';
                }
                const reserved = ['mobile', 'mnl', 'teller', 'reversal', 'jurnal saldo', ''];
                const noreffTrim = String(noreff || '').trim();
                if (String(data) === '1140003' && noreffTrim && !reserved.includes(noreffTrim.toLowerCase())) {
                    return noreffTrim;
                }
                const descriptions = {
                    '1140000': 'Manual Cash',
                    '1140001': 'Manual BCAS',
                    '1140002': 'Manual SALDO',
                    '1140003': 'Transfer Bank Lain',
                    '1140004': 'INFAQ',
                    '1140005': 'Transfer Bank BRI',
                    '1200001': 'Loket Manual - Beasiswa',
                    '1200002': 'Loket Manual - Potongan',
                    '1': 'H2H VA BMI - ATM',
                    '2': 'H2H VA BMI - Teller',
                    '3': 'H2H VA BMI - IBANK',
                    '4': 'H2H VA BMI - EDC',
                    '5': 'H2H VA BMI - MOBILE',
                    '6': 'ANDROID',
                    null: 'Nomor VA',
                    '': 'Nomor VA'
                };
                return descriptions[data] || data;
            }

            function paidAmountOf(item) {
                return Number(item?.BILLPAID ?? item?.billpaid ?? 0);
            }

            async function generateKuitansiFromRows(rows) {
                const data = (rows || []).filter(item => paidAmountOf(item) > 0);
                if (!data[0]) {
                    warningAlert('Kuitansi hanya untuk tagihan yang sudah lunas atau pernah dicicil.');
                    return;
                }

                const firstNis = data[0]?.NOCUST ?? data[0]?.nocust;
                const firstCust = data[0]?.CUSTID ?? data[0]?.custid;
                const allSame = data.every(row =>
                    (row.NOCUST ?? row.nocust) === firstNis && (row.CUSTID ?? row.custid) === firstCust
                );
                if (!allSame) {
                    warningAlert('Silahkan pilih tagihan siswa yang sama!');
                    return;
                }

                loadingAlert('Membuat kuitansi...');

                const siswa = data[0];
                const tagihans = data.map(item => ({
                    AA: item.item_id ?? item.AA,
                    BILLCD: item.BILLCD,
                    BILLNM: item.BILLNM,
                    BILLAC: item.BILLAC_CODE || item.BILLAC,
                    BTA: item.BTA,
                    NOMINAL_BAYAR: paidAmountOf(item),
                    BILLAM: Number(item.BILLAM_TOTAL ?? item.BILLAM ?? 0),
                    BILLPAID: paidAmountOf(item),
                    PAIDDT: item.PAIDDT ?? item.PAIDDT_ISO,
                    FIDBANK: item.FIDBANK,
                    NOREFF: item.BILL_NOREFF ?? item.NOREFF,
                    TRANSNO: item.TRANSNO ?? item.BILL_TRANSNO,
                }));

                const content = (typeof buildKuitansiAlSyukroBody === 'function')
                    ? buildKuitansiAlSyukroBody({
                        siswa: {
                            ...siswa,
                            NMCUST: siswa.NMCUST || siswa.nmcust,
                            DESC02: siswa.DESC02,
                            DESC03: siswa.DESC03,
                            CODE02: siswa.CODE02,
                        },
                        tagihans: tagihans,
                        bank: siswa.FIDBANK,
                        biayaLayanan: 0,
                        tandaTangan: typeof tandaTangan !== 'undefined' ? tandaTangan : null,
                        userName: typeof userName !== 'undefined' ? userName : 'Admin Keuangan',
                        formatMetode: formatMetodePembayaran,
                        nomor: tagihans[0]?.TRANSNO || tagihans[0]?.NOREFF || null,
                    })
                    : [];

                Swal.close();
                await generatePdf(
                    (typeof KUITANSI_ALSYUKRO_TITLE !== 'undefined' ? KUITANSI_ALSYUKRO_TITLE : 'BUKTI PEMBAYARAN'),
                    content,
                    siswa.CODE02,
                    (typeof KUITANSI_ALSYUKRO_PDF_OPTIONS !== 'undefined'
                        ? KUITANSI_ALSYUKRO_PDF_OPTIONS
                        : { titleUnderline: true, skipFooter: true, pageSize: { width: 595.28, height: 420.94 }, pageMargins: [28, 24, 28, 24] })
                );
            }

            window.generateKuitansiFromRows = generateKuitansiFromRows;

            document.getElementById('cetak-kuitansi')?.addEventListener('click', async function (e) {
                e.preventDefault();
                const selected = DT[`${dtOptions.tableId}`].rows({selected: true}).data().toArray();
                if (!selected[0]) {
                    warningAlert('Silahkan pilih tagihan yang sudah dibayar atau pernah dicicil!');
                    return;
                }
                await generateKuitansiFromRows(selected);
            });

            document.getElementById('cetak-kartu-siswa').addEventListener('click', async function (e) {
                e.preventDefault();
                loadingAlert('Membuat Kartu Siswa');
                let url = '{{route('admin.keuangan.tagihan-siswa.data-tagihan.cetak-kartu-siswa')}}';
                const form = new FormData(document.getElementById('filter-form'));
                const params = new URLSearchParams();
                for (const [key, value] of form.entries()) {
                    params.append(key, value);
                }
                let data = DT[`${dtOptions.tableId}`].rows({selected: true}).data();
                if (!data[0]) {
                    warningAlert('silahkan pilih siswa!')
                    return;
                }
                params.append('custid', data[0].CUSTID)
                const unit = data[0].CODE02;
                const fullUrl = `${url}?${params.toString()}`;
                const request = new Request(
                    fullUrl, {
                        method: "GET",
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                try {
                    const response = await fetch(request);

                    if (!response.ok) {
                        throw await buildHttpError(response);
                    }

                    const result = await response.json();

                    if (!result?.tagihans?.length) {
                        throw createError("Data Tagihan Kosong", 422);
                    }
                    const data = await generateKartuSiswa(result);
                    const pdf = await generatePdf('KARTU TAGIHAN SISWA', data, unit)
                    // if (!result['tagihans'] || result['tagihans'].length === 0) {
                    //     console.log('kosong');
                    //     const error = new Error("Data Tagihan Kosong");
                    //     error.status = 422;
                    //     throw error;
                    // }

                    if (pdf) {
                        successAlert('Sukses, Rekap telah dicetak');
                    }
                } catch (error) {
                    if (error.status === 422) {
                        const errors = error.error || error.errors;
                        errorAlert(error.message);
                        if (errors) {
                            processErrors(errors)
                        }
                    } else {
                        const errorMessages = {
                            401: 'Sesi anda sudah habis 🙏 <br>Silahkan muat ulang halaman untuk melanjutkan! <br> jika masalah masih terjadi silahkan login kembali!',
                            403: 'Anda tidak memiliki izin untuk mengakses halaman ini 😖',
                            404: 'Halaman yang dituju tidak ditemukan 🧐',
                            405: 'Metode tidak valid 🧐 <br>silahkan muat ulang halaman dan coba lagi!',
                            419: 'Sesi anda sudah habis 🙏 <br>Silahkan muat ulang halaman untuk melanjutkan! <br> jika masalah masih terjadi silahkan login kembali!',
                            429: 'Terlalu banyak permintaan akses <br>silahkan tunggu beberapa saat 🙏',
                        };
                        errorAlert(errorMessages[error.status] || "Terjadi kesalahan, silahkan coba memuat ulang halaman");
                    }
                }
            });

            async function getLogoUnit(unit = false) {
                const fallbackLogo = 'data:{{ config('app.logo_mime') }};base64,' + "{{ base64_encode(file_get_contents(public_path(config('app.logo')))) }}";
                try {
                    if (!unit) {
                        throw 'error';
                    }
                    const cacheKey = `logo_unit_${unit}`;
                    const cachedLogo = localStorage.getItem(cacheKey);
                    if (cachedLogo) {
                        return cachedLogo;
                    }
                    const params = new URLSearchParams();
                    params.append('unit', unit);
                    const request = new Request(
                        `{{ route('admin.master-data.get-logo') }}?${params.toString()}`,
                        {
                            method: "GET",
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        }
                    );
                    const response = await fetch(request);
                    if (!response.ok) {
                        throw 'error';
                    }
                    const result = await response.json();
                    if (!result.data) {
                        throw 'error';
                    }
                    localStorage.setItem(cacheKey, result.data);
                    return result.data;
                } catch {
                    return fallbackLogo;
                }
            }

            async function generateKartuSiswa(data) {
                try {
                    const parsePaidDate = (val) => {
                        if (!val) return null;
                        const iso = new Date(val);
                        if (!Number.isNaN(iso.getTime())) return iso;
                        const m = String(val).match(/^(\d{2})-(\d{2})-(\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/);
                        if (!m) return null;
                        return new Date(+m[3], +m[2] - 1, +m[1], +(m[4] || 0), +(m[5] || 0), +(m[6] || 0));
                    };

                    const formatPaidDate = (val) => {
                        const dt = parsePaidDate(val);
                        if (!dt) return '-';
                        return dt.toLocaleString('id-ID', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    };

                    const bodyContent = [];

                    let siswa = data.siswa;
                    let nocust = siswa.NOCUST === null || siswa.NOCUST === '' || siswa.NOCUST === '-' || !siswa.NOCUST ? false : siswa.NOCUST;

                    const mainTable = [
                        [(nocust ? 'NIS ' : 'No. Pendaftaran'), ': ' + (nocust ? nocust : siswa.NUM2ND), 'Unit', ': ' + siswa.CODE02].map(h => ({
                            text: h,
                            border: [false, false, false, false]
                        })),
                        [(nocust ? 'No. VA ' : '-'), ': ' + (nocust ? showVA(nocust) : ''), 'Kelas', ': ' + siswa.DESC02 + ' '+ siswa.DESC03].map(h => ({
                            text: h,
                            border: [false, false, false, false]
                        })),
                        ['Nama ', ': ' + siswa.NMCUST,'Ayah', ': ' + (siswa.GENUS ?? '-')].map(h => ({
                            text: h,
                            border: [false, false, false, false]
                        })),
                        ['', ' ',  'Ibu', ': ' + (siswa.GENUS1 ?? '')].map(h => ({
                            text: h,
                            border: [false, false, false, false]
                        })),
                    ]

                    bodyContent.push({
                        table: {
                            widths: ['15%', '35%', '15%', '35%'],
                            body: mainTable
                        },
                        layout: {
                            fillColor: null,
                            hLineWidth: () => 0.5,
                            vLineWidth: () => 0.5
                        },
                        margin: [0, 0, 0, 5],
                        fontSize: 9
                    });

                    const tableBody = [
                        ['#', 'Tanggal Bayar', 'Periode', 'Nama Tagihan', 'Total Tagihan', 'Total Bayar', 'Sisa', 'Status']
                            .map(h => ({text: h, style: 'tableHeader'}))
                    ];

                    let totalTagihan = 0;
                    let totalBayar = 0;
                    let totalSisa = 0;
                    const sortedTagihans = [...(data.tagihans || [])].sort((a, b) => {
                        const urutA = Number(a?.FUrutan ?? 0);
                        const urutB = Number(b?.FUrutan ?? 0);
                        if (urutA !== urutB) return urutA - urutB;
                        return String(a?.BILLNM ?? '').localeCompare(String(b?.BILLNM ?? ''));
                    });

                    sortedTagihans.forEach((item, index) => {
                        const tanggalBayar = formatPaidDate(item.PAIDDT_ISO || item.PAIDDT);
                        const jumlahTagihan = Number(item.BILLAM_TOTAL ?? 0);
                        const jumlahBayar = Number(item.BILLPAID ?? 0);
                        const sisaTagihan = Number(item.PAYMENTLEFT ?? item.BILLAM ?? 0);

                        tableBody.push([
                            {text: String(index + 1), alignment: 'center', border: [true, true, true, true]},
                            {text: tanggalBayar, border: [true, true, true, true]},
                            {text: formatPeriodeLabel(item.BILLAC), border: [true, true, true, true]},
                            {text: item.BILLNM || '-', border: [true, true, true, true]},
                            {text: formatRupiah(jumlahTagihan), alignment: 'right', border: [true, true, true, true]},
                            {text: formatRupiah(jumlahBayar), alignment: 'right', border: [true, true, true, true]},
                            {text: formatRupiah(sisaTagihan), alignment: 'right', border: [true, true, true, true]},
                            {
                                text: Number(item.PAIDST) === 1 || sisaTagihan <= 0 ? 'LUNAS' : 'BELUM LUNAS',
                                alignment: 'center',
                                border: [true, true, true, true]
                            }
                        ]);

                        totalTagihan += jumlahTagihan;
                        totalBayar += jumlahBayar;
                        totalSisa += sisaTagihan;
                    });

                    tableBody.push([
                        {text: 'Total', colSpan: 4, style: 'tableHeader', border: [true, true, true, true]},
                        '',
                        '',
                        '',
                        {
                            text: formatRupiah(totalTagihan),
                            style: 'tableHeader',
                            alignment: 'right',
                            border: [true, true, true, true]
                        },
                        {
                            text: formatRupiah(totalBayar),
                            style: 'tableHeader',
                            alignment: 'right',
                            border: [true, true, true, true]
                        },
                        {
                            text: formatRupiah(totalSisa),
                            style: 'tableHeader',
                            alignment: 'right',
                            border: [true, true, true, true]
                        },
                        {
                            text: '',
                            border: [true, true, true, true]
                        }
                    ])

                    bodyContent.push({
                        table: {
                            widths: ['6%', '13%', '11%', '18%', '13%', '13%', '13%', '13%'],
                            body: tableBody
                        },
                        layout: {
                            fillColor: rowIndex => rowIndex === 0 ? '#ededed' : null,
                            hLineWidth: () => 0.5,
                            vLineWidth: () => 0.5
                        },
                        margin: [0, 0, 0, 0],
                        fontSize: 9
                    });

                    return bodyContent;
                } catch (e) {
                    console.log(e)
                }
            }

            function createError(message, status, extra = {}) {
                const err = new Error(message);
                err.status = status;
                Object.assign(err, extra);
                return err;
            }

            async function buildHttpError(response) {
                const status = response.status;
                const contentType = response.headers.get('content-type');

                let message = `Request failed with status ${status}`;
                let extra = {};

                try {
                    if (contentType?.includes('application/json')) {
                        const data = await response.json();
                        message = data.message ?? message;
                        extra = data;
                    } else {
                        const text = await response.text();
                        message = text || message;
                    }
                } catch {
                }

                return createError(message, status, extra);
            }

            function formatRupiah(amount) {
                if (!amount) return 'Rp 0';
                return 'Rp. ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            function getContentWidth(pageSize = 'A4', orientation = 'portrait', margins = [30, 30, 30, 30]) {
                const sizes = {
                    A4: [595.28, 841.89],
                    A5: [419.53, 595.28],
                    A3: [841.89, 1190.55],
                    LETTER: [612, 792],
                    LEGAL: [612, 1008]
                };
                let pageW;
                if (pageSize && typeof pageSize === 'object' && pageSize.width) {
                    pageW = Number(pageSize.width) || sizes.A4[0];
                } else {
                    const key = String(pageSize).toUpperCase();
                    const size = sizes[key] || sizes.A4;
                    pageW = orientation === 'landscape' ? size[1] : size[0];
                }
                const [ml, , mr] = margins;
                return pageW - ml - mr;
            }
        });
    </script>

    {!! ($modalLink??'') !!}
@endsection
