
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportStockOpname extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model(
            'ReportStockOpname_model',
            'report_model'
        );

        require_once FCPATH . 'vendor/autoload.php';
    }

    public function index()
    {
        $data['plant_list'] = $this->report_model->get_plant_list();
        $data['material_list'] = $this->report_model->get_material_list();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view(
            'admin/report_stock_opname/index',
            $data
        );
        $this->load->view('templates/footer');
    }

    private function is_valid_date($date)
    {
        if (
            empty($date) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
        ) {
            return false;
        }

        $parts = explode('-', $date);

        return checkdate(
            (int) $parts[1],
            (int) $parts[2],
            (int) $parts[0]
        );
    }

    private function get_filters()
    {
        $date_from = $this->input->get('date_from', true);
        $date_to   = $this->input->get('date_to', true);

        if (!$this->is_valid_date($date_from)) {
            $date_from = date('Y-m-01');
        }

        if (!$this->is_valid_date($date_to)) {
            $date_to = date('Y-m-d');
        }

        return [
            'date_from' => $date_from,
            'date_to'   => $date_to,
            'plant'     => $this->input->get('plant', true),
            'material'  => $this->input->get('material', true),
            'search'    => $this->input->get('search', true)
        ];
    }

    private function validate_period($filters)
    {
        if ($filters['date_from'] > $filters['date_to']) {
            return false;
        }

        return true;
    }

    public function load_data()
    {
        $filters = $this->get_filters();

        if (!$this->validate_period($filters)) {
            return $this->json_response([
                'status'  => false,
                'message' => 'Date From cannot be greater than Date To.'
            ]);
        }

        $page = max(1, (int) $this->input->get('page'));
        $limit = (int) $this->input->get('limit');

        if ($limit <= 0) {
            $limit = 20;
        }

        $limit = min($limit, 200);

        $total = $this->report_model->count_report($filters);

        $pages = max(1, (int) ceil($total / $limit));

        if ($page > $pages) {
            $page = $pages;
        }

        $offset = ($page - 1) * $limit;

        $rows = $this->report_model->get_report(
            $filters,
            $limit,
            $offset
        );

        $summary = $this->report_model->get_summary($filters);

        return $this->json_response([
            'status'     => true,
            'rows'       => $rows,
            'total'      => $total,
            'page'       => $page,
            'pages'      => $pages,
            'limit'      => $limit,
            'summary'    => $summary,
            'date_from'  => $filters['date_from'],
            'date_to'    => $filters['date_to']
        ]);
    }

    private function json_response($data)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function export_excel()
    {
        $filters = $this->get_filters();

        if (!$this->validate_period($filters)) {
            show_error(
                'Date From cannot be greater than Date To.',
                400
            );
            return;
        }

        // Ambil seluruh data tanpa pagination.
        $rows = $this->report_model->get_report(
            $filters,
            null,
            0
        );

        $summary = $this->report_model->get_summary($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Stock Opname');

        // Title
        $sheet->mergeCells('A1:L1');
        $sheet->setCellValue('A1', 'STOCK OPNAME REPORT');

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue(
            'A2',
            'Period: ' .
            date('d-m-Y', strtotime($filters['date_from'])) .
            ' to ' .
            date('d-m-Y', strtotime($filters['date_to']))
        );

        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        $sheet->getStyle('A2:L2')->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 10
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Header
        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:C5');
        $sheet->mergeCells('D4:D5');

        $sheet->mergeCells('E4:H4');
        $sheet->mergeCells('I4:L4');

        $sheet->setCellValue('A4', 'No.');
        $sheet->setCellValue('B4', 'Plant');
        $sheet->setCellValue('C4', 'Material Code');
        $sheet->setCellValue('D4', 'Material Name');

        $sheet->setCellValue('E4', 'QUANTITY');
        $sheet->setCellValue('I4', 'BW');

        $headers = [
            'E5' => 'Begin',
            'F5' => 'In',
            'G5' => 'Out',
            'H5' => 'End',
            'I5' => 'Begin',
            'J5' => 'In',
            'K5' => 'Out',
            'L5' => 'End'
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        $sheet->getStyle('A4:L5')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ]
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '24476B'
                ]
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => [
                        'rgb' => 'D9E2F3'
                    ]
                ]
            ]
        ]);

        // Data
        $rowNumber = 6;
        $no = 1;

        foreach ($rows as $row) {
            $values = [
                $no++,
                $row['plant'],
                $row['material'],
                $row['material_name'],
                (float) $row['begin_qty'],
                (float) $row['in_qty'],
                (float) $row['out_qty'],
                (float) $row['end_qty'],
                (float) $row['begin_bw'],
                (float) $row['in_bw'],
                (float) $row['out_bw'],
                (float) $row['end_bw']
            ];

            $sheet->fromArray(
                $values,
                null,
                'A' . $rowNumber
            );

            $rowNumber++;
        }

        // Total row
        $totalRow = $rowNumber;

        $sheet->mergeCells("A{$totalRow}:D{$totalRow}");
        $sheet->setCellValue(
            "A{$totalRow}",
            'GRAND TOTAL'
        );

        $totalFields = [
            'E' => 'begin_qty',
            'F' => 'in_qty',
            'G' => 'out_qty',
            'H' => 'end_qty',
            'I' => 'begin_bw',
            'J' => 'in_bw',
            'K' => 'out_bw',
            'L' => 'end_bw'
        ];

        foreach ($totalFields as $column => $field) {
            $sheet->setCellValue(
                $column . $totalRow,
                (float) ($summary[$field] ?? 0)
            );
        }

        $sheet->getStyle("A{$totalRow}:L{$totalRow}")
            ->applyFromArray([
                'font' => [
                    'bold' => true
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'DCE6F1'
                    ]
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ]
            ]);

        // Number format
        if ($totalRow > 6) {
            $sheet->getStyle("E6:L{$totalRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0.00;[Red](#,##0.00);-');
        }

        // Borders
        $sheet->getStyle("A6:L{$totalRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Alignment
        $sheet->getStyle("E6:L{$totalRow}")
            ->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Auto filter
        if (!empty($rows)) {
            $sheet->setAutoFilter('A5:L' . ($totalRow - 1));
        }

        // Column widths
        $widths = [
            'A' => 8,
            'B' => 15,
            'C' => 20,
            'D' => 35,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
            'I' => 15,
            'J' => 15,
            'K' => 15,
            'L' => 15
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)
                ->setWidth($width);
        }

        $sheet->freezePane('E6');

        $filename = 'Report_Stock_Opname_' .
            $filters['date_from'] . '_' .
            $filters['date_to'] . '.xlsx';

        if (ob_get_length()) {
            ob_end_clean();
        }

        header(
            'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );

        header(
            'Content-Disposition: attachment;filename="' .
            $filename . '"'
        );

        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');

        $spreadsheet->disconnectWorksheets();
        exit;
    }
}
