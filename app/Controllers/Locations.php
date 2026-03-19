<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Locations extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('LocationsModel');
        $this->controller = 'locations';
	}

    public function index()
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

        $data['current']['seo_title'] = 'Digitalizovano Nasledje locations';
        $data['current']['seo_description'] = 'Digitalizovano Nasledje locations';
        $data['current']['seo_keywords'] = 'Digitalizovano Nasledje locations';

        $data['all_cases'] = $this->model->all_locations(0, 8);
        $data['all_categories'] = $this->model->all_categories();
        $data['current']['slug'] = 'ALL';

		echo view('front/locations/index_view', $data);
    }

    public function slug($slug = '')
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;

		$data['current']  = $this->model->current($slug);
		$data['prev_next']  = $this->model->prev_next($data['current']['id']);

        // $data['gallery']  = $this->model->get_gallery($data['current']['id']);

        // $categories = $this->model->query("SELECT id, title, slug FROM locations_categories WHERE deleted_at IS NULL")->getResultArray();
        // $current['category_title'] = [];
        // $data['category_slug'] = [];
        // $blog_categories = json_decode($data['current']['category'], TRUE);
        // foreach($categories as $key2 => $single2){
        //     if(is_array($blog_categories)){
        //         if(in_array($single2['id'], $blog_categories)){
        //             $data['category_title'][] = $single2['title'];
        //             $data['category_slug'][] = $single2['slug'];
        //         }
        //     }else{
        //         if($single2['id'] == $single['category']){
        //             $data['category_title'][] = $single2['title'];
        //             $data['category_slug'][] = $single2['slug'];
        //         }
        //     }
        // }

        // $data['all_cats'] = implode(', ', $data['category_title']);

        if($data['current'] != NULL){
            return view('front/case_studies/' . $data['current']['template'] . '_view', $data);
        }else{
            return redirect()->to('/404-page');
        }
    }

    public function search()
    {
        $request = service('request');
        $data = $request->getPost();

        // echo '<pre>';
        // print_r($data);
        // die();
        if(empty($data)){
            return redirect()->to('/404-page');
        }

        $start = isset($data['start']) ? $data['start'] : 0;
        $search = isset($data['search_term']) ? $data['search_term'] : '';
        $slanje = isset($data['slanje_novca']) ? $data['slanje_novca'] : '';
        $platni = isset($data['platni_promet']) ? $data['platni_promet'] : '';
        $intra = isset($data['intra']) ? $data['intra'] : '';

        $html['all_locations'] = $this->model->all_locations(
            $start, 
            12, 
            $search, 
            "locations.title asc", 
            $slanje, 
            $platni,
            $intra,
        );

        $response['count_all'] = count($this->model->findAll());
        $response['show_more'] = count($html['all_locations']);
        $response['count_current'] = $response['show_more'] + $data['start'];
        $response['html'] = view('front/locations/single_ajax_view', $html);

        return $this->respond($response);
    }
}