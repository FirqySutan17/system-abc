<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Culling extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Hak akses modul tetap mengikuti permission aplikasi.
        // Pembatasan data berdasarkan role_id / plant session tidak digunakan.
        if (!has_permission('inventory_receive')) {
            show_404();
        }
        $this->load->model('Culling_model');
        $this->load->library('session');
        $this->load->helper(['url', 'file']);
    }

    private function json_response($payload)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }

    private function parse_number($value)
    {
        if ($value === null || $value === '') return 0.0;
        $value = trim((string)$value);
        // Hidden input dari JavaScript dikirim sebagai decimal standar (1234.56).
        // Jika masih ada koma, berarti input berformat Indonesia (1.234,56).
        if (strpos($value, ',') !== false) {
            $value = str_replace('.', '', $value);
            $value = str_replace(',', '.', $value);
        }
        if (!is_numeric($value)) throw new Exception('Format angka tidak valid.');
        return (float)$value;
    }

    private function validate_input()
    {
        $plant = trim((string)$this->input->post('PLANT', true));
        $sales = trim((string)$this->input->post('SALES', true));
        $ymd = trim((string)$this->input->post('YMD', true));
        $classOutInput = trim((string)$this->input->post('CLASS_OUT', true));
        $classOutRow = $this->Culling_model->resolve_class_out($classOutInput);
        if (!$classOutRow) throw new Exception('Class Out tidak valid atau tidak aktif.');
        $classOutName = strtoupper(trim($classOutRow['CODE_NAME']));
        $classOutCode = (string)$classOutRow['CODE'];
        $ekor = $this->parse_number($this->input->post('EKOR', true));
        $berat = $this->parse_number($this->input->post('BERAT', true));
        $remark = trim((string)$this->input->post('REMARK', true));

        if (
            $plant === '' ||
            $sales === '' ||
            $ymd === '' ||
            $classOutInput === ''
        ) {
            throw new Exception('Plant, Tanggal, Sales dan Class Out wajib diisi.');
        }
        if (!in_array($classOutName, ['DIGANTI', 'MATI'], true)) {
            throw new Exception('Class Out harus DIGANTI atau MATI.');
        }
        if ($ekor <= 0) throw new Exception('Jumlah Ekor harus lebih besar dari 0.');
        if ($berat < 0) throw new Exception('Berat tidak boleh kurang dari 0.');
        $date = DateTime::createFromFormat('Y-m-d', $ymd);
        if (!$date || $date->format('Y-m-d') !== $ymd) throw new Exception('Format tanggal tidak valid.');

        $salesData = $this->Culling_model->get_sales_context($sales, $plant, true);
        if (!$salesData) throw new Exception('Sales tidak ditemukan, sudah dihapus, atau detail Sales tidak tersedia.');
        if ((int)$salesData['BASIS_COUNT'] !== 1) {
            throw new Exception('Sales memiliki lebih dari satu CALC_BASIS. Culling memerlukan satu basis per Sales.');
        }
        if ((int)$salesData['MATERIAL_COUNT'] !== 1 || empty($salesData['MATERIAL'])) {
            throw new Exception('Sales harus memiliki tepat satu Material.');
        }

        $basis = strtoupper(trim($salesData['CALC_BASIS']));
        if (!in_array($basis, ['EKOR', 'BERAT'], true)) throw new Exception('CALC_BASIS Sales tidak valid.');
        $harga = (float)$salesData['HARGA'];
        $jumlah = round(($basis === 'BERAT' ? $berat : $ekor) * $harga, 2);

        return [
            'plant' => $plant, 'sales' => $sales, 'ymd' => $ymd,
            'class_out' => $classOutCode, 'class_out_name' => $classOutName,
            'ekor' => $ekor, 'berat' => $berat,
            'remark' => $remark, 'sales_data' => $salesData,
            'harga' => $harga, 'jumlah' => $jumlah, 'basis' => $basis
        ];
    }

    private function apply_culling_effect($record, $direction, $referenceNo, $createdBy)
    {
        // direction OUT applies the original Culling; IN reverses it.
        $factor = ($direction === 'OUT') ? -1 : 1;
        $classOut = $this->Culling_model->get_class_out_name($record['class_out']);
        $plant = $record['plant'];
        $sales = $record['SALES'];

        if ($classOut === 'DIGANTI') {
            $salesContext = $this->Culling_model->get_sales_context($sales, $plant, true);
            if (!$salesContext || empty($salesContext['MATERIAL'])) {
                throw new Exception('Material Sales tidak ditemukan untuk memproses pembalikan stok.');
            }
            $qtyDelta = (float)$record['EKOR'] * $factor;
            $bwDelta = (float)$record['berat'] * $factor;
            $stock = $this->Culling_model->get_company_stock_for_update($plant, $salesContext['MATERIAL']);
            if (!$stock) throw new Exception('Company Stock tidak ditemukan untuk Plant dan Material Sales tersebut.');

            $newQty = (float)$stock['QTY'] + $qtyDelta;
            $newBw = (float)$stock['BW'] + $bwDelta;
            if ($newQty < -0.000001 || $newBw < -0.000001) {
                throw new Exception('Stok tidak mencukupi untuk transaksi Culling DIGANTI.');
            }
            if (!$this->Culling_model->update_company_stock($plant, $salesContext['MATERIAL'], max(0, $newQty), max(0, $newBw), $createdBy)) {
                throw new Exception('Gagal memperbarui Company Stock.');
            }
            if (!$this->Culling_model->insert_stock_card(
                $plant,
                $salesContext['MATERIAL'],
                $direction === 'OUT' ? 0 : (float)$record['EKOR'],
                $direction === 'OUT' ? 0 : (float)$record['berat'],
                $direction === 'OUT' ? (float)$record['EKOR'] : 0,
                $direction === 'OUT' ? (float)$record['berat'] : 0,
                $referenceNo,
                $record['ymd'],
                $direction === 'OUT' ? 'Culling DIGANTI OUT' : 'Culling DIGANTI reversal IN',
                $createdBy
            )) throw new Exception('Gagal membuat Stock Card Culling.');
            return;
        }

        if ($classOut === 'MATI') {
            $salesRow = $this->Culling_model->get_sales_header_for_update($sales, $plant);
            if (!$salesRow) throw new Exception('Header Sales tidak ditemukan saat memperbarui Sales REMAIN.');
            $amount = (float)$record['jumlah'];
            $newRemain = (float)$salesRow['REMAIN'] + ($direction === 'OUT' ? -$amount : $amount);
            if ($newRemain < -0.000001) {
                throw new Exception('Nilai Culling MATI melebihi Sales REMAIN. Sisa piutang Sales tidak mencukupi.');
            }
            if (!$this->Culling_model->update_sales_remain($sales, $plant, max(0, $newRemain), $createdBy)) {
                throw new Exception('Gagal memperbarui Sales REMAIN.');
            }
        }
    }

    public function index()
    {
        $this->load->view('templates/header', ['title' => 'Culling']);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/culling/list');
        $this->load->view('templates/footer');
    }

    public function load_data()
    {
        $page = max(1, (int)$this->input->get('page'));
        $limit = min(100, max(1, (int)$this->input->get('limit')));
        $filters = [
            'search' => trim((string)$this->input->get('search', true)),
            'plant' => trim((string)$this->input->get('plant', true)),
            'date_from' => trim((string)$this->input->get('date_from', true)),
            'date_to' => trim((string)$this->input->get('date_to', true)),
            'order' => trim((string)$this->input->get('order', true)),
            'dir' => strtoupper((string)$this->input->get('dir', true))
        ];
        if (!in_array($filters['dir'], ['ASC', 'DESC'], true)) $filters['dir'] = 'DESC';
        $start = ($page - 1) * $limit;
        $rows = $this->Culling_model->get_data($limit, $start, $filters);
        $total = $this->Culling_model->count_data($filters);
        $pages = max(1, (int)ceil($total / $limit));
        $this->json_response([
            'status' => true, 'rows' => $rows, 'total' => (int)$total,
            'page' => $page, 'pages' => $pages,
            'pagination' => $this->build_pagination($pages, $page)
        ]);
    }

    private function build_pagination($pages, $current)
    {
        $html = '<ul class="pagination pagination-sm">';
        for ($i = 1; $i <= $pages; $i++) {
            $active = ($i == $current) ? 'active' : '';
            $html .= '<li class="page-item ' . $active . '"><a href="javascript:void(0)" class="page-link" onclick="loadPage(' . $i . ')">' . $i . '</a></li>';
        }
        return $html . '</ul>';
    }

    public function get_plant()
    {
        $this->json_response($this->Culling_model->get_plant_select2());
    }

    public function get_class_out()
    {
        $term = trim((string)$this->input->get('q', true));
        $this->json_response($this->Culling_model->get_class_out_select2($term));
    }

    public function get_sales()
    {
        $search = trim((string)$this->input->get('search', true));
        $this->json_response(['status' => true, 'data' => $this->Culling_model->get_sales_for_culling($search)]);
    }

    public function create()
    {
        $this->db->trans_begin();
        try {
            $input = $this->validate_input();
            $now = date('Y-m-d H:i:s');
            $user = $this->session->userdata('username');
            $data = [
                'plant' => $input['plant'], 'ymd' => $input['ymd'], 'SALES' => $input['sales'],
                'EKOR' => $input['ekor'], 'HARGA' => $input['harga'], 'jumlah' => $input['jumlah'],
                'berat' => $input['berat'], 'class_out' => $input['class_out'], 'remark' => $input['remark'],
                'CREATED_BY' => $user, 'CREATED_AT' => $now
            ];

            if (!$this->db->insert('abc_mst_culling', $data)) {
                throw new Exception('Gagal menyimpan data Culling.');
            }

            $id = (int)$this->db->insert_id();

            if ($id <= 0) {
                throw new Exception(
                    'Gagal mendapatkan ID Culling dari database.'
                );
            }

            $record = array_merge($data, [
                'idno' => $id
            ]);

            $referenceNo = 'CUL-' . $id;

            $this->apply_culling_effect(
                $record,
                'OUT',
                $referenceNo,
                $user
            );
            if ($this->db->trans_status() === false) throw new Exception('Transaksi database gagal.');
            $this->db->trans_commit();
            $this->json_response(['status' => true, 'message' => 'Data Culling berhasil disimpan.', 'idno' => $id]);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->json_response(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function edit()
    {
        $idno = (int)$this->input->get('idno', true);
        if (!$idno) return $this->json_response(['status' => false, 'message' => 'ID Culling kosong.']);
        $header = $this->Culling_model->get_culling_header($idno);
        if (!$header) return $this->json_response(['status' => false, 'message' => 'Data Culling tidak ditemukan.']);
        $salesContext = $this->Culling_model->get_sales_context($header['SALES'], $header['plant']);
        $header['CALC_BASIS'] = $salesContext['CALC_BASIS'] ?? 'EKOR';
        $this->json_response(['status' => true, 'header' => $header]);
    }

    public function update()
    {
        $this->db->trans_begin();
        try {
            $idno = (int)$this->input->post('IDNO');
            if (!$idno) throw new Exception('ID Culling kosong.');
            $old = $this->Culling_model->get_culling_header_for_update($idno);
            if (!$old) throw new Exception('Data Culling tidak ditemukan.');
            $input = $this->validate_input();
            $user = $this->session->userdata('username');
            $referenceNo = 'CUL-' . $idno;

            // Reverse transaction lama dahulu, kemudian terapkan transaksi baru.
            $this->apply_culling_effect($old, 'IN', $referenceNo, $user);
            $data = [
                'plant' => $input['plant'], 'ymd' => $input['ymd'], 'SALES' => $input['sales'],
                'EKOR' => $input['ekor'], 'HARGA' => $input['harga'], 'jumlah' => $input['jumlah'],
                'berat' => $input['berat'], 'class_out' => $input['class_out'], 'remark' => $input['remark'],
                'UPDATED_BY' => $user, 'UPDATED_AT' => date('Y-m-d H:i:s')
            ];
            if (!$this->db->where('idno', $idno)->update('abc_mst_culling', $data)) throw new Exception('Gagal memperbarui data Culling.');
            $newRecord = array_merge($data, ['idno' => $idno]);
            $this->apply_culling_effect($newRecord, 'OUT', $referenceNo, $user);
            if ($this->db->trans_status() === false) throw new Exception('Transaksi database gagal.');
            $this->db->trans_commit();
            $this->json_response(['status' => true, 'message' => 'Data Culling berhasil diperbarui.']);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->json_response(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function remove()
    {
        $this->db->trans_begin();
        try {
            $idno = (int)$this->input->post('idno');
            if (!$idno) throw new Exception('ID Culling wajib diisi.');
            $old = $this->Culling_model->get_culling_header_for_update($idno);
            if (!$old) throw new Exception('Data Culling tidak ditemukan.');
            $user = $this->session->userdata('username');
            $this->apply_culling_effect($old, 'IN', 'CUL-' . $idno, $user);
            if (!$this->db->where('idno', $idno)->delete('abc_mst_culling')) throw new Exception('Gagal menghapus data Culling.');
            if ($this->db->trans_status() === false) throw new Exception('Transaksi database gagal.');
            $this->db->trans_commit();
            $this->json_response(['status' => true, 'message' => 'Data Culling berhasil dihapus.']);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->json_response(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function print_pdf()
    {
        $idno = (int)
            $this->input->get(
                'idno',
                true
            );

        if (empty($idno)) {

            show_error(
                'ID Culling tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        $header = $this->db

            ->select("
                c.*,

                p.CODE_NAME
                    AS PLANT_NAME,

                co.CODE_NAME
                    AS CLASS_OUT_NAME
            ", false)

            ->from('abc_mst_culling c')

            ->join(
                'abc_cd_code p',
                "
                    p.CODE = c.plant
                    AND p.HEAD_CODE='PLANT'
                ",
                'left',
                false
            )

            ->join(
                'abc_cd_code co',
                "
                    co.CODE = c.class_out
                    AND co.HEAD_CODE='CLASS OUT'
                ",
                'left',
                false
            )

            ->where(
                'c.idno',
                $idno
            )

            ->get()

            ->row();

        if (!$header) {

            show_error(
                'Data culling tidak ditemukan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        $summary = [

            'jumlah' =>
                (float)
                $header->jumlah,

            'berat' =>
                (float)
                $header->berat
        ];

        $data = [

            'header' =>
                $header,

            'summary' =>
                $summary
        ];

        /*
        |--------------------------------------------------------------------------
        | HTML
        |--------------------------------------------------------------------------
        */

        $html =
            $this->load->view(
                'admin/culling/pdf_template',
                $data,
                true
            );

        /*
        |--------------------------------------------------------------------------
        | PDF
        |--------------------------------------------------------------------------
        */

        $this->load->library(
            'pdf'
        );

        $this->pdf->loadHtml(
            $html
        );

        $this->pdf->setPaper(
            'A4',
            'portrait'
        );

        $this->pdf->render();

        /*
        |--------------------------------------------------------------------------
        | STREAM
        |--------------------------------------------------------------------------
        */

        $this->pdf->stream(

            'CULLING_' .
            $header->idno .
            '.pdf',

            [
                'Attachment' =>
                    false
            ]
        );

        exit;
    }
}