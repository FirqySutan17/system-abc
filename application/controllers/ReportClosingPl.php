<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

require_once FCPATH . 'vendor/autoload.php';

class ReportClosingPl extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('ReportClosingPl_model', 'report_model');
    }

    public function index()
    {
        $data['title'] = 'Report Closing P/L';
        $data['account_list'] = $this->report_model->get_account_list();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/report_closing_pl/index', $data);
        $this->load->view('templates/footer');
    }

    private function get_filters()
    {
        $period_from = preg_replace('/[^0-9]/', '', (string) $this->input->get('period_from', TRUE));
        $period_to   = preg_replace('/[^0-9]/', '', (string) $this->input->get('period_to', TRUE));

        if (strlen($period_from) !== 6) $period_from = '';
        if (strlen($period_to) !== 6) $period_to = '';

        return [
            'period_from' => $period_from,
            'period_to'   => $period_to,
            'account'     => trim((string) $this->input->get('account', TRUE)),
            'search'      => trim((string) $this->input->get('search', TRUE))
        ];
    }

    public function load_data()
    {
        $filters = $this->get_filters();

        $page  = max(1, (int) $this->input->get('page'));
        $limit = (int) $this->input->get('limit');
        $limit = ($limit > 0 && $limit <= 200) ? $limit : 20;

        $total = (int) $this->report_model->count_report($filters);
        $pages = max(1, (int) ceil($total / $limit));
        $page = min($page, $pages);
        $offset = ($page - 1) * $limit;

        $response = [
            'status'      => true,
            'rows'        => $this->report_model->get_report($filters, $limit, $offset),
            'total'       => $total,
            'page'        => $page,
            'pages'       => $pages,
            'limit'       => $limit,
            'grand_total' => (float) $this->report_model->get_grand_total($filters)
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function export_excel()
    {
        $filters = $this->get_filters();
        $rows = $this->report_model->get_report($filters);
        $grand_total = (float) $this->report_model->get_grand_total($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('P&L Closing');

        $lastColumn = 'G';
        $sheet->mergeCells("A1:{$lastColumn}1");
        $sheet->setCellValue('A1', 'PROFIT & LOSS CLOSING REPORT');
        $sheet->mergeCells("A2:{$lastColumn}2");
        $sheet->setCellValue('A2', 'Period: ' . ($filters['period_from'] ?: 'All') . ' - ' . ($filters['period_to'] ?: 'All'));

        $headers = ['Plant', 'Period', 'Account Code', 'Account Name', 'Item Code', 'Item Name', 'Amount'];
        foreach ($headers as $index => $header) {
            $sheet->setCellValueByColumnAndRow($index + 1, 4, $header);
        }

        $rowNumber = 5;
        foreach ($rows as $row) {
            $sheet->setCellValue('A' . $rowNumber, $row->plant);
            $sheet->setCellValue('B' . $rowNumber, $row->ymd);
            $sheet->setCellValue('C' . $rowNumber, $row->account_cd);
            $sheet->setCellValue('D' . $rowNumber, $row->account_name);
            $sheet->setCellValue('E' . $rowNumber, $row->item);
            $sheet->setCellValue('F' . $rowNumber, $row->item_name);
            $sheet->setCellValue('G' . $rowNumber, (float) $row->amount);
            $rowNumber++;
        }

        $lastDataRow = max(4, $rowNumber - 1);
        $totalRow = $rowNumber;
        $sheet->mergeCells("A{$totalRow}:F{$totalRow}");
        $sheet->setCellValue("A{$totalRow}", 'GRAND TOTAL');
        $sheet->setCellValue("G{$totalRow}", $grand_total);

        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '17365D']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]
        ]);
        $sheet->getStyle('A2:G2')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '666666']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ]);
        $sheet->getStyle('A4:G4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]]
        ]);

        if ($lastDataRow >= 5) {
            $sheet->getStyle("A5:G{$lastDataRow}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
            ]);
            $sheet->getStyle("G5:G{$lastDataRow}")->getNumberFormat()->setFormatCode('#,##0.00;[Red](#,##0.00);-');
            for ($r = 5; $r <= $lastDataRow; $r++) {
                if ($r % 2 === 0) {
                    $sheet->getStyle("A{$r}:G{$r}")->getFill()->setFillType(Fill::FILL_SOLID);
                    $sheet->getStyle("A{$r}:G{$r}")->getFill()->getStartColor()->setRGB('F4F7FB');
                }
            }
        }

        $sheet->getStyle("A{$totalRow}:G{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '17365D']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCEAF7']],
            'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '4472C4']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER]
        ]);
        $sheet->getStyle("G{$totalRow}")->getNumberFormat()->setFormatCode('#,##0.00;[Red](#,##0.00);-');
        $sheet->getStyle("G5:G{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $widths = ['A' => 12, 'B' => 14, 'C' => 18, 'D' => 32, 'E' => 14, 'F' => 32, 'G' => 22];
        foreach ($widths as $column => $width) $sheet->getColumnDimension($column)->setWidth($width);

        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(4)->setRowHeight(25);
        $sheet->setAutoFilter("A4:G{$lastDataRow}");
        $sheet->freezePane('C5');
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
        $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(0);
        $sheet->getPageSetup()->setFitToPage(true);

        $filename = 'Report_Closing_PL_' . date('Ymd_His') . '.xlsx';
        if (ob_get_length()) ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }
}
