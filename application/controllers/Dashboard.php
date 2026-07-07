<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        if (!$this->session->userdata('logged_in')) {
            redirect(base_url('index.php/Auth'));
        }
    }

    public function index() {
        $hari_ini = date('Y-m-d');

        $data['username']        = $this->session->userdata('username');
        $data['level']           = $this->session->userdata('level');
        $data['active_menu']     = 'dashboard';
        $data['page_title']      = 'Dashboard';
        $data['page_breadcrumb'] = 'Panel Manajemen';
        // TRUE hanya pada load pertama setelah proses login sukses
        $data['just_logged_in']  = $this->session->flashdata('just_logged_in') ? true : false;

        // Statistik member
        $data['total_member_aktif']    = $this->db->where('status','aktif')->count_all_results('data_member');
        $data['total_member_nonaktif'] = $this->db->where('status','nonaktif')->count_all_results('data_member');

        // ── Transaksi layanan hari ini ──────────────────────────────────────────────
        // Dihitung dari detail_transaksi.jenis = 'layanan' yang tgl_transaksinya hari ini
        // (per transaksi unik, bukan per baris detail)
        $data['total_transaksi_layanan'] = $this->db
            ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
            ->from('detail_transaksi dt')
            ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
            ->where('tp.tgl_transaksi', $hari_ini)
            ->where('dt.jenis', 'layanan')
            ->get()
            ->row()
            ->jumlah ?? 0;

        // ── Transaksi produk hari ini ───────────────────────────────────────────────
        // Dihitung dari detail_transaksi.jenis = 'produk' yang tgl_transaksinya hari ini
        $data['total_transaksi_produk'] = $this->db
            ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
            ->from('detail_transaksi dt')
            ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
            ->where('tp.tgl_transaksi', $hari_ini)
            ->where('dt.jenis', 'produk')
            ->get()
            ->row()
            ->jumlah ?? 0;

        // Kas hari ini
        $kas = $this->db->select_sum('total')->where('tgl_transaksi',$hari_ini)->get('transaksi_penjualan')->row();
        $data['kas_hari_ini'] = $kas->total ?? 0;

        // Grafik default: 7 hari terakhir per hari
        $label_grafik = [];
        $data_layanan = [];
        $data_produk  = [];

        for ($i = 6; $i >= 0; $i--) {
            $tgl            = date('Y-m-d', strtotime("-$i days"));
            $label_grafik[] = date('d M', strtotime($tgl));

            // Layanan: dari detail_transaksi.jenis = 'layanan'
            $data_layanan[] = $this->db
                ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                ->from('detail_transaksi dt')
                ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                ->where('tp.tgl_transaksi', $tgl)
                ->where('dt.jenis', 'layanan')
                ->get()->row()->jumlah ?? 0;

            // Produk: dari detail_transaksi.jenis = 'produk'
            $data_produk[] = $this->db
                ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                ->from('detail_transaksi dt')
                ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                ->where('tp.tgl_transaksi', $tgl)
                ->where('dt.jenis', 'produk')
                ->get()->row()->jumlah ?? 0;
        }

        $data['label_grafik'] = $label_grafik;
        $data['data_layanan'] = $data_layanan;
        $data['data_produk']  = $data_produk;

        $this->load->view('dashboard/index', $data);
    }

    // AJAX endpoint filter grafik
    public function grafik_data() {
        $filter = $this->input->get('filter') ?? 'minggu';

        $labels  = [];
        $layanan = [];
        $produk  = [];

        if ($filter === 'minggu') {
            for ($i = 6; $i >= 0; $i--) {
                $tgl      = date('Y-m-d', strtotime("-$i days"));
                $labels[] = date('d M', strtotime($tgl));

                $layanan[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->where('tp.tgl_transaksi', $tgl)
                    ->where('dt.jenis', 'layanan')
                    ->get()->row()->jumlah ?? 0;

                $produk[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->where('tp.tgl_transaksi', $tgl)
                    ->where('dt.jenis', 'produk')
                    ->get()->row()->jumlah ?? 0;
            }

        } elseif ($filter === 'bulan') {
            for ($i = 29; $i >= 0; $i--) {
                $tgl      = date('Y-m-d', strtotime("-$i days"));
                $labels[] = date('d M', strtotime($tgl));

                $layanan[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->where('tp.tgl_transaksi', $tgl)
                    ->where('dt.jenis', 'layanan')
                    ->get()->row()->jumlah ?? 0;

                $produk[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->where('tp.tgl_transaksi', $tgl)
                    ->where('dt.jenis', 'produk')
                    ->get()->row()->jumlah ?? 0;
            }

        } elseif ($filter === 'tahun') {
            for ($i = 11; $i >= 0; $i--) {
                $bulan    = date('Y-m', strtotime("-$i months"));
                $labels[] = date('M Y', strtotime($bulan . '-01'));

                $layanan[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->like('tp.tgl_transaksi', $bulan, 'after')
                    ->where('dt.jenis', 'layanan')
                    ->get()->row()->jumlah ?? 0;

                $produk[] = $this->db
                    ->select('COUNT(DISTINCT dt.id_transaksi) as jumlah', FALSE)
                    ->from('detail_transaksi dt')
                    ->join('transaksi_penjualan tp', 'dt.id_transaksi = tp.id_transaksi')
                    ->like('tp.tgl_transaksi', $bulan, 'after')
                    ->where('dt.jenis', 'produk')
                    ->get()->row()->jumlah ?? 0;
            }
        }

        echo json_encode(['labels' => $labels, 'layanan' => $layanan, 'produk' => $produk]);
    }
}