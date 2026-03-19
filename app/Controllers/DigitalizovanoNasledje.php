<?php namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class DigitalizovanoNasledje extends Frontcontroller
{
	use ResponseTrait;

	public function __construct() {
		$this->model = model('DigitalizovanoNasledjeModel');
        $this->controller = 'DigitalizovanoNasledje';
	}

    public function index()
    {
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
                $TagsModel = model('TagsModel');

        $data['all_categories'] = $this->model->all_digitalizovano_nasledje(0, 6);

        $data['current']['title'] = 'Digitalizovano Nasledje';
        $data['current']['seo_title'] = 'Digitalizovano Nasledje';
        $data['current']['seo_description'] = 'Digitalizovano Nasledje';
        $data['current']['seo_keywords'] = 'Digitalizovano Nasledje';
        $data['current']['slug'] = 'ALL';
        // Get only tags that have items attached
        $data['tags'] = $TagsModel->get_tags_with_items();

		echo view('front/digitalizovano_nasledje/index_view', $data);
    }

    public function kategorija($slug = '', $post_slug = NULL)
    {
        $DigitalizovanoNasledjePostoviModel = model('DigitalizovanoNasledjePostoviModel');
        $data['menu'] = $this->menu;
        $data['footer'] = $this->footer;
		$data['settings'] = $this->settings;
        $data['controller'] = $this->controller;
        

        $data['current']['title'] = 'Digitalizovano Nasledje';
        $data['current']['seo_title'] = $this->settings['site_name'] . ' Digitalizovano nasledje';
        $data['current']['seo_description'] = $this->settings['site_name'] . ' Digitalizovano nasledje';
        $data['current']['seo_keywords'] = $this->settings['site_name'] . ' Digitalizovano nasledje';
        $data['current']['slug'] = $slug;


        if($post_slug != NULL){
            $data['current'] = $this->model->query("SELECT * FROM digitalizovano_nasledje_postovi WHERE deleted_at IS NULL AND slug = '" . $post_slug . "' ORDER BY sort asc")->getRowArray();
            $data['category'] = $this->model->query("SELECT * FROM digitalizovano_nasledje WHERE deleted_at IS NULL AND id = '" . $data['current']['category'] . "' ORDER BY sort asc")->getRowArray();
            $data['gallery'] = $DigitalizovanoNasledjePostoviModel->get_gallery($data['current']['id']);
            // echo '<pre>';
            // print_r($data['gallery']);
            // die();
            
            return view('front/digitalizovano_nasledje/single_view', $data);
        }else if($slug != ''){
            $data['current'] = $this->model->query("SELECT * FROM digitalizovano_nasledje WHERE deleted_at IS NULL AND slug = '" . $slug . "' ORDER BY sort asc")->getRowArray();
            if($data['current'] != NULL){
                $data['posts'] = $this->model->query("SELECT * FROM digitalizovano_nasledje_postovi WHERE deleted_at IS NULL AND category IN ('" . $data['current']['id'] . "') ORDER BY sort asc")->getResultArray();
            }
            return view('front/digitalizovano_nasledje/subgroup_view', $data);
        }else{
            return redirect()->to('/404-page');
        }

    }

    public function load_more($start = 0)
    {
        // $request = service('request');
        // $data = $request->getPost();

        // echo '<pre>';
        // print_r($data);
        // die();

        // if($data['cat_slug'] != 'ALL'){
            // $category = $this->model->query("SELECT * FROM blog_categories WHERE slug = '" . $data['cat_slug'] . "' ORDER BY sort asc")->getRowArray();
            // if($category != NULL){
            //     $html['all_posts'] = $this->model->all_posts_category($data['start'], 6, $category['id']);
            // }else{
            //     $html['all_posts'] = [];
            // }
        // }else{
            $html['all_posts'] = $this->model->all_posts($start, 6);
        // }

        $html['all_categories'] = $this->model->all_categories();
        if(count($html['all_posts']) > 0){
            foreach($html['all_posts'] as $key => $single){
                $html['all_posts'][$key]['category_title'] = [];
                $html['all_posts'][$key]['category_slug'] = [];
                $blog_categories = json_decode($single['category'], TRUE);
                foreach($html['all_categories'] as $key2 => $single2){
                    if(is_array($blog_categories)){
                        if(in_array($single2['id'], $blog_categories)){
                            $html['all_posts'][$key]['category_title'][] = $single2['title'];
                            $html['all_posts'][$key]['category_slug'][] = $single2['slug'];
                        }
                    }else{
                        if($single2['id'] == $single['category']){
                            $html['all_posts'][$key]['category_title'][] = $single2['title'];
                            $html['all_posts'][$key]['category_slug'][] = $single2['slug'];
                        }
                    }
                }
                $html['all_posts'][$key]['all_cats'] = implode(', ', $html['all_posts'][$key]['category_title']);
                $html['all_posts'][$key]['all_slugs'] = implode(' ', $html['all_posts'][$key]['category_slug']);
            }
        }

        $response['count_all'] = $this->model->countAll();
        $response['show_more'] = count($html['all_posts']);
        $response['count_current'] = $response['show_more'] + $start;
        $response['html'] = view('front/digitalizovano_nasledje/single_ajax_view', $html);

        return $this->respond($response);
    }

    /**
     * AJAX: Filter items by tag
     */
    public function filter_by_tag()
    {
        $request = service('request');
        $tag_slug = $request->getPost('tag_slug');
        $start = $request->getPost('start') ?? 0;
        $limit = $request->getPost('limit') ?? 6;

        $TagsModel = model('TagsModel');

        if ($tag_slug && $tag_slug !== 'all') {
            // Get tag by slug
            $tag = $TagsModel->where('slug', $tag_slug)->first();

            if ($tag) {
                // Get items with this tag
                $db = \Config\Database::connect();
                $builder = $db->table('digitalizovano_nasledje');
                $builder->select('digitalizovano_nasledje.*');
                $builder->join('digitalizovano_nasledje_tags',
                              'digitalizovano_nasledje.id = digitalizovano_nasledje_tags.digitalizovano_nasledje_id');
                $builder->where('digitalizovano_nasledje_tags.tag_id', $tag['id']);
                $builder->where('digitalizovano_nasledje.deleted_at IS NULL');
                $builder->orderBy('digitalizovano_nasledje.sort', 'ASC');
                $builder->limit($limit, $start);

                $html['all_categories'] = $builder->get()->getResultArray();

                // Get total count for this tag
                $builder = $db->table('digitalizovano_nasledje');
                $builder->join('digitalizovano_nasledje_tags',
                              'digitalizovano_nasledje.id = digitalizovano_nasledje_tags.digitalizovano_nasledje_id');
                $builder->where('digitalizovano_nasledje_tags.tag_id', $tag['id']);
                $builder->where('digitalizovano_nasledje.deleted_at IS NULL');
                $response['count_all'] = $builder->countAllResults();
            } else {
                $html['all_categories'] = [];
                $response['count_all'] = 0;
            }
        } else {
            // Show all items
            $html['all_categories'] = $this->model->all_digitalizovano_nasledje($start, $limit);
            $response['count_all'] = $this->model->where('deleted_at IS NULL')->countAllResults();
        }

        $response['success'] = true;
        $response['show_more'] = count($html['all_categories']);
        $response['count_current'] = $response['show_more'] + $start;
        $response['html'] = view('front/digitalizovano_nasledje/items_ajax_view', $html);

        return $this->respond($response);
    }
}