<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

class Pdf extends TCPDF {

    public $reportTitle  = 'Laporan';
    public $reportPeriod = '';
    public $generatedBy  = '';

    const C_HEADER_BG  = [26, 26, 26];
    const C_WHITE      = [255, 255, 255];
    const C_TEXT       = [17, 24, 39];
    const C_MUTED      = [100, 116, 139];
    const C_BORDER     = [203, 213, 225];
    const C_STRIPE     = [248, 250, 252];
    const C_TOTAL_BG   = [241, 245, 249];

    const BADGE = [
        'harian'     => [[219, 234, 254], [29,  78, 216]],
        'mbaru'      => [[220, 252, 231], [22, 101,  52]],
        'perpanjang' => [[255, 237, 213], [154,  52,  18]],
        'produk'     => [[254, 249, 195], [133,  77,  14]],
        'aktif'      => [[220, 252, 231], [22, 101,  52]],
        'nonaktif'   => [[254, 226, 226], [153,  27,  27]],
    ];

    private $tblHeaders = [];
    private $tblWidths  = [];
    private $tblAligns  = [];

    /* ── HEADER ── */
    public function Header() {
        // Nama usaha
        $this->SetFont('helvetica', 'B', 13);
        $this->SetTextColorArray(self::C_HEADER_BG);
        $this->SetXY(15, 9);
        $this->Cell(95, 6, 'NAZRIELL.A FITNESS', 0, 0, 'L');

        // Judul laporan (kanan atas)
        $this->SetFont('helvetica', 'B', 11);
        $this->SetTextColorArray(self::C_TEXT);
        $this->SetXY(110, 9);
        $this->Cell(85, 6, $this->reportTitle, 0, 1, 'R');

        // "Dicetak oleh..." di bawah nama usaha (gantikan sub judul)
        $this->SetFont('helvetica', '', 7.5);
        $this->SetTextColorArray(self::C_MUTED);
        $this->SetXY(15, 16);
        $this->Cell(95, 4, $this->generatedBy, 0, 0, 'L');

        // Periode di kanan
        $this->SetXY(110, 16);
        $this->Cell(85, 4, $this->reportPeriod, 0, 1, 'R');

        // Garis hitam bawah header
        $this->SetDrawColorArray(self::C_HEADER_BG);
        $this->SetLineWidth(0.7);
        $this->Line(15, 22.5, 195, 22.5);
        $this->SetLineWidth(0.2);
        $this->SetY(26);
    }

    /* ── FOOTER (kosong, info sudah di header) ── */
    public function Footer() {
        $this->SetY(-14);
        $this->SetDrawColorArray(self::C_BORDER);
        $this->SetLineWidth(0.2);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->SetY(-11);
        $this->SetFont('helvetica', '', 7);
        $this->SetTextColorArray(self::C_MUTED);
        $this->Cell(180, 5, 'Halaman ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, 0, 'R');
    }

    /* ── TABLE SETUP ── */
    public function startTable($headers, $widths, $aligns) {
        $this->tblHeaders = $headers;
        $this->tblWidths  = $widths;
        $this->tblAligns  = $aligns;
        $this->_drawHeader();
    }

    private function _drawHeader() {
        $this->SetFont('helvetica', 'B', 7.5);
        $this->SetFillColorArray(self::C_HEADER_BG);
        $this->SetTextColorArray(self::C_WHITE);
        $this->SetDrawColorArray(self::C_HEADER_BG);
        $this->SetLineWidth(0.1);
        $h = 6.5;
        $this->SetX(15);
        foreach ($this->tblHeaders as $i => $label) {
            $this->Cell($this->tblWidths[$i], $h, $label, 1, 0, 'C', true);
        }
        $this->Ln($h);
        $this->SetLineWidth(0.2);
    }

    /* ── TABLE ROW ── */
    public function tableRow($cells, $opts = []) {
        $h      = $opts['h']      ?? 5.8;
        $stripe = $opts['stripe'] ?? false;
        $bold   = $opts['bold']   ?? false;

        if ($this->checkPageBreak($h + 2)) {
            $this->_drawHeader();
        }

        $this->SetDrawColorArray(self::C_BORDER);
        $this->SetLineWidth(0.15);
        $this->SetX(15);

        foreach ($cells as $i => $c) {
            $isArr = is_array($c);
            $text  = $isArr ? ($c['text']  ?? '') : (string) $c;
            $align = $isArr ? ($c['align'] ?? ($this->tblAligns[$i] ?? 'L')) : ($this->tblAligns[$i] ?? 'L');
            $color = $isArr && isset($c['color']) ? $c['color'] : self::C_TEXT;
            $fill  = $isArr && isset($c['fill'])  ? $c['fill']  : ($stripe ? self::C_STRIPE : null);
            $cBold = $isArr ? ($c['bold'] ?? $bold) : $bold;

            $this->SetFont('helvetica', $cBold ? 'B' : '', 7.5);
            $this->SetTextColorArray($color);

            if ($fill !== null) {
                $this->SetFillColorArray($fill);
                $this->Cell($this->tblWidths[$i], $h, $text, 1, 0, $align, true);
            } else {
                $this->Cell($this->tblWidths[$i], $h, $text, 1, 0, $align, false);
            }
        }
        $this->Ln($h);
        $this->SetLineWidth(0.2);
    }

    /* ── TOTAL ROW ── */
    public function tableTotalRow($label, $value, $labelWidth, $valueWidth, $align = 'C') {
        $h = 7;
        if ($this->checkPageBreak($h + 2)) {
            $this->_drawHeader();
        }
        $this->SetFont('helvetica', 'B', 8);
        $this->SetFillColorArray(self::C_TOTAL_BG);
        $this->SetTextColorArray(self::C_TEXT);
        $this->SetDrawColorArray([180, 190, 210]);
        $this->SetLineWidth(0.3);
        $this->SetX(15);
        $this->Cell($labelWidth, $h, $label, 1, 0, 'R', true);
        $this->Cell($valueWidth, $h, $value, 1, 0, $align, true);
        $this->Ln($h);
        $this->SetLineWidth(0.2);
    }

    /* ── HELPER: potong teks ── */
    public function fitText($text, $width, $padding = 2) {
        $text = (string) $text;
        $maxW = $width - $padding;
        if ($this->GetStringWidth($text) <= $maxW) return $text;
        while (strlen($text) > 1 && $this->GetStringWidth($text . '…') > $maxW) {
            $text = substr($text, 0, -1);
        }
        return rtrim($text) . '…';
    }

    public function badgeColor($key) {
        return self::BADGE[$key] ?? [[243, 244, 246], [55, 65, 81]];
    }
}