
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

require_once FCPATH . 'vendor/autoload.php';

class ReportClosingSalesPl extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Sesuaikan permission key jika nama permission di project berbeda.
        // $this->check_permission('report_closing_sales_pl');

        $this->load->model('ReportClosingSalesPl_model', 'report_model');
    }

    public function index()
    {
        $data['title'] = 'Report Closing Sales P/L';
        $data['material_list'] = $this->report_model->get_material_list();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/report_closing_sales_pl/index', $data);
        $this->load->view('templates/footer');
    }

    private function get_filters()
    {
        $period_from = $this->input->get('period_from', TRUE);
        $period_to   = $this->input->get('period_to', TRUE);
        $item        = $this->input->get('item', TRUE);
        $search      = $this->input->get('search', TRUE);

        $period_from = preg_replace('/[^0-9]/', '', (string) $period_from);
        $period_to   = preg_replace('/[^0-9]/', '', (string) $period_to);

        if (strlen($period_from) !== 6) {
            $period_from = '';
        }

        if (strlen($period_to) !== 6) {
            $period_to = '';
        }

        return [
            'period_from' => $period_from,
            'period_to'   => $period_to,
            'item'        => trim((string) $item),
            'search'      => trim((string) $search)
        ];
    }

    public function load_data()
    {
        $filters = $this->get_filters();

        $page = (int) $this->input->get('page');
        $limit = (int) $this->input->get('limit');

        $page = max(1, $page);
        $limit = ($limit > 0 && $limit <= 200) ? $limit : 20;

        $total = $this->report_model->count_report($filters);
        $pages = max(1, (int) ceil($total / $limit));

        if ($page > $pages) {
            $page = $pages;
        }

        $offset = ($page - 1) * $limit;

        $rows = $this->report_model->get_report($filters, $limit, $offset);

        $response = [
            'status' => true,
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'limit' => $limit
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function export_excel()
    {
        $filters = $this->get_filters();

        // Ambil semua data sesuai filter tanpa pagination.
        $rows = $this->report_model->get_report($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Sales P&L Closing');

        $lastColumn = 'S';

        // Title
        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->setCellValue('A1', 'SALES P/L CLOSING REPORT');

        $sheet->mergeCells("A2:{$lastColumn}2");
        $sheet->setCellValue(
            'A2',
            'Period: ' .
            ($filters['period_from'] ?: 'All') .
            ' - ' .
            ($filters['period_to'] ?: 'All')
        );

        // Sales Reversal note
        $sheet->mergeCells("A3:{$lastColumn}3");
        $sheet->setCellValue(
            'A3',
            'Note: Ending includes Sales Reversal IN. Sales Reversal is excluded from Receive and Sales Cost.'
        );

        // Group headers
        $sheet->mergeCells('A5:A6');
        $sheet->mergeCells('B5:B6');
        $sheet->mergeCells('C5:C6');
        $sheet->mergeCells('D5:D6');

        $sheet->mergeCells('E5:G5');
        $sheet->mergeCells('H5:J5');
        $sheet->mergeCells('K5:M5');
        $sheet->mergeCells('N5:P5');
        $sheet->mergeCells('Q5:S5');

        $sheet->setCellValue('A5', 'Plant');
        $sheet->setCellValue('B5', 'Period');
        $sheet->setCellValue('C5', 'Item');
        $sheet->setCellValue('D5', 'Item Name');

        $sheet->setCellValue('E5', 'Beginning');
        $sheet->setCellValue('H5', 'Receive');
        $sheet->setCellValue('K5', 'Sales Cost');
        $sheet->setCellValue('N5', 'Ending');
        $sheet->setCellValue('Q5', 'Sales Performance');

        $subHeaders = [
            'E6' => 'Qty',
            'F6' => 'BW',
            'G6' => 'Amount',

            'H6' => 'Qty',
            'I6' => 'BW',
            'J6' => 'Amount',

            'K6' => 'Qty',
            'L6' => 'BW',
            'M6' => 'Amount',

            'N6' => 'Qty',
            'O6' => 'BW',
            'P6' => 'Amount',

            'Q6' => 'Sales Net Amount',
            'R6' => 'Culling Amount',
            'S6' => 'Sales Profit'
        ];

        foreach ($subHeaders as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Data
        $rowNumber = 7;

        foreach ($rows as $row) {
            $sheet->setCellValue('A' . $rowNumber, $row->PLANT);
            $sheet->setCellValue('B' . $rowNumber, $row->YMD);
            $sheet->setCellValue('C' . $rowNumber, $row->ITEM);
            $sheet->setCellValue('D' . $rowNumber, $row->ITEM_NAME);

            $sheet->setCellValue('E' . $rowNumber, (float) $row->BG_QTY);
            $sheet->setCellValue('F' . $rowNumber, (float) $row->BG_BW);
            $sheet->setCellValue('G' . $rowNumber, (float) $row->BG_AMOUNT);

            $sheet->setCellValue('H' . $rowNumber, (float) $row->PR_QTY);
            $sheet->setCellValue('I' . $rowNumber, (float) $row->PR_BW);
            $sheet->setCellValue('J' . $rowNumber, (float) $row->PR_AMOUNT);

            $sheet->setCellValue('K' . $rowNumber, (float) $row->SL_COST_QTY);
            $sheet->setCellValue('L' . $rowNumber, (float) $row->SL_COST_BW);
            $sheet->setCellValue('M' . $rowNumber, (float) $row->SL_COST_AMOUNT);

            $sheet->setCellValue('N' . $rowNumber, (float) $row->END_QTY);
            $sheet->setCellValue('O' . $rowNumber, (float) $row->END_BW);
            $sheet->setCellValue('P' . $rowNumber, (float) $row->END_AMOUNT);

            $sheet->setCellValue('Q' . $rowNumber, (float) $row->SL_NET_AMOUNT);
            $sheet->setCellValue('R' . $rowNumber, (float) $row->CULLING_AMOUNT);
            $sheet->setCellValue('S' . $rowNumber, (float) $row->SL_PROFIT);

            $rowNumber++;
        }

        $lastRow = max(6, $rowNumber - 1);

        // Title styling
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '17365D']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);

        $sheet->getStyle("A2:{$lastColumn}2")->applyFromArray([
            'font' => [
                'italic' => true,
                'color' => ['rgb' => '666666']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        $sheet->getStyle("A3:{$lastColumn}3")->applyFromArray([
            'font' => [
                'italic' => true,
                'size' => 9,
                'color' => ['rgb' => '9C6500']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFF2CC']
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ]
        ]);

        // Header styling
        $sheet->getStyle("A5:{$lastColumn}6")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D9E2F3']
                ]
            ]
        ]);

        // Data styling
        if ($lastRow >= 7) {
            $sheet->getStyle("A7:{$lastColumn}{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'E5E7EB']
                    ]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ]);

            $sheet->getStyle("E7:S{$lastRow}")
                ->getNumberFormat()
                ->setFormatCode('#,##0.00;[Red](#,##0.00);-');

            $sheet->getStyle("A7:C{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle("E7:S{$lastRow}")
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            // Alternating row colors
            for ($r = 7; $r <= $lastRow; $r++) {
                if ($r % 2 === 0) {
                    $sheet->getStyle("A{$r}:S{$r}")
                        ->getFill()
                        ->setFillType(Fill::FILL_SOLID);

                    $sheet->getStyle("A{$r}:S{$r}")
                        ->getFill()
                        ->getStartColor()
                        ->setRGB('F4F7FB');
                }
            }
        }

        // Column widths
        $widths = [
            'A' => 12, 'B' => 12, 'C' => 14, 'D' => 24,
            'E' => 14, 'F' => 14, 'G' => 18,
            'H' => 14, 'I' => 14, 'J' => 18,
            'K' => 14, 'L' => 14, 'M' => 18,
            'N' => 14, 'O' => 14, 'P' => 18,
            'Q' => 20, 'R' => 18, 'S' => 18
        ];

        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(3)->setRowHeight(30);
        $sheet->getRowDimension(5)->setRowHeight(24);
        $sheet->getRowDimension(6)->setRowHeight(30);

        // Filter only on the actual column header row.
        if ($lastRow >= 7) {
            $sheet->setAutoFilter("A6:S{$lastRow}");
        }

        $sheet->freezePane('E7');

        // Page setup
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3);

        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageSetup()->setFitToPage(true);

        $filename = 'Report_Closing_Sales_PL_' . date('Ymd_His') . '.xlsx';

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
