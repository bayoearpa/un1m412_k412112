<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        $this->load->model('m_tracer');
        $this->load->helper('url');
        $this->load->library('pagination');
    }

    /**
     * Konfigurasi pagination (markup kompatibel dengan style modern.css).
     */
    private function _pagination($base_url, $total_rows, $per_page)
    {
        $config['base_url']         = $base_url;
        $config['total_rows']       = $total_rows;
        $config['per_page']         = $per_page;
        $config['uri_segment']      = 3;
        $config['num_links']        = 2;
        $config['first_link']       = '&laquo;';
        $config['last_link']        = '&raquo;';
        $config['next_link']        = 'Next';
        $config['prev_link']        = 'Prev';
        $config['full_tag_open']    = '<div class="pagging"><nav><ul class="pagination">';
        $config['full_tag_close']   = '</ul></nav></div>';
        $config['num_tag_open']     = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']    = '</span></li>';
        $config['cur_tag_open']     = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']    = '</span></li>';
        $config['next_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close']   = '</span></li>';
        $config['prev_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close']   = '</span></li>';
        $config['first_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close']  = '</span></li>';
        $config['last_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close']   = '</span></li>';
        $this->pagination->initialize($config);
    }

    public function index()
    {
        $this->db->order_by('id_job', 'DESC'); // terbaru dulu
        $data['last'] = $this->m_tracer->get_data_last('tbl_jobinfo','1')->result();
        $this->load->view('home_modern', $data);
    }

    public function tentang()
    {
        $this->load->view('km_tentang');
    }

    public function lowongan()
    {
        $per_page = 6;
        $this->_pagination(site_url('welcome/lowongan'), $this->db->count_all('tbl_jobinfo'), $per_page);
        $data['page']       = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $this->db->order_by('id_job', 'DESC'); // terbaru dulu
        $data['data']       = $this->m_tracer->get_data_list('tbl_jobinfo', $per_page, $data['page']);
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('km_lowongan', $data);
    }

    public function berita()
    {
        $per_page = 6;
        $this->_pagination(site_url('welcome/berita'), $this->db->count_all('tbl_berita'), $per_page);
        $data['page']       = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $this->db->order_by('id_berita', 'DESC'); // terbaru dulu
        $data['data']       = $this->m_tracer->get_data_list('tbl_berita', $per_page, $data['page']);
        $data['pagination'] = $this->pagination->create_links();
        $this->load->view('km_berita', $data);
    }

    public function kontak()
    {
        $this->load->view('km_kontak');
    }

    public function detailberita($id)
    {
        $where = array('id_berita' => $id);
        $data['berita'] = $this->m_tracer->get_data($where, 'tbl_berita')->result();
        $this->load->view('km_bdetail', $data);
    }

}
