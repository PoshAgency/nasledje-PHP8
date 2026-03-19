<?php namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class Products extends Admincontroller
{
	use ResponseTrait;

	public function __construct() {
		parent::__construct();
		$this->model = model('ProductsModel');
	}

    public function index()
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['title'] = 'List of productss';
		echo view('admin/products/index_view', $data);
    }

    public function datatable()
    {
		$post = $this->request->getPost();
		$draw = $post['draw'];
		$row = $post['start'];

		$rowperpage = $post['length']; // Rows display per page
		$columnIndex = $post['order'][0]['column']; // Column index
		$columnName = $post['columns'][$columnIndex]['data']; // Column name
		$columnSortOrder = $post['order'][0]['dir']; // asc or desc
		$searchValue = $post['search']['value']; // Search value


		$db      = \Config\Database::connect();
		$sql = "SELECT
			products.*,
			IF(products.deleted_at IS NULL, 0, 1) as deleted
			FROM products
			WHERE 1 ";
		$query = $db->query($sql);
		$data = $query->getResult();
		$totalRecords = count($data);

		if (session()->has('filter_table'))
		{
			$filter = session()->filter_table;
			if(isset($filter['vreme']) AND $filter['vreme'] <> ''){
				$sql .= " AND users.created_at > '" . $filter['vreme'] . "'";
			}
			if(isset($filter['vrsta_potvrde']) AND $filter['vrsta_potvrde'] <> ''){
				$sql .= " AND users.vrsta_potvrde = '" . $filter['vrsta_potvrde'] . "'";
			}
		}
		if($searchValue != ''){
			$sql .= " AND (
				pages.id LIKE '%" . $searchValue . "%'
				OR pages.title LIKE '%" . $searchValue . "%'
				) ";
		}
		$query = $db->query($sql);
		$data = $query->getResult();
		$totalRecordwithFilter = count($data);
		$sql .= " ORDER BY " . $columnName . " " . $columnSortOrder;
		$sql .= " LIMIT " . $row . "," . $rowperpage;
		$query = $db->query($sql);
		$data_final = $query->getResult();
		$response = array(
		  "mrnj" => $sql,
		  "draw" => intval($draw),
		  "iTotalRecords" => $totalRecords,
		  "iTotalDisplayRecords" => $totalRecordwithFilter,
		  "aaData" => $data_final
		);
		echo json_encode($response, JSON_PRETTY_PRINT);
    }

    public function edit($edit_id = 0)
    {
		$data['logged_user'] = $this->admin;
		$data['settings'] = $this->settings;
		$data['title'] = 'Single product';
		$data['current'] = $this->model
					->asArray()
					->where(['id' => $edit_id])
					->first();
		$data['gallery'] = $this->model->get_gallery($edit_id);;
		/*
		echo '<pre>';
		var_dump($data);
		die();
		*/
		return view('admin/products/edit_view', $data);
    }

    public function save()
    {
		$validation =  \Config\Services::validation();
		$rules = $this->model->validationRules;
		$data = $this->request->getPost();

		$validation->reset();
		$validation->setRules($rules);
		if (!$validation->run($data))
		{
			// handle validation errors
			//$prepared['validation_list'] = $validation->listErrors();
			//$response['message'] = implode('</br>', $this->model->errors());
			$response['message'] = implode('</br>', $validation->getErrors());
            $response['json'] = $validation->getErrors();
		}
		else
		{
			$response['message'] = 'Data successfully saved';
			$files = $this->request->getFiles();
			$response['files'] = $files;
			if (isset($files['image']) AND $files['image']->isValid())
			{
				$file = $files['image'];
				$response['ClientExtension'] = $file->getClientExtension();
				$response['guessExtension'] = $file->guessExtension();
				$response['getClientMimeType'] = $file->getClientMimeType();
				$response['getMimeType'] = $file->getMimeType();
				$name = $file->getRandomName();
				$file->move(ROOTPATH . 'public/uploads/products', $name);
				\Config\Services::image()
					->withFile(ROOTPATH . 'public/uploads/products/' . $name)
					// ->resize(1000, 562, true, 'width')
					->save(ROOTPATH . 'public/uploads/products/' . $name);
				$data['image'] = 'uploads/products/' . $name;
			}
			            if($data['id'] == 0){
                $response['success'] = $this->model->insert($data);
            }else{
                $response['success'] = $this->model->update($data['id'], $data);
            }

			$response['inserted_id'] = $data['id'] > 0 ? $data['id'] : $this->model->getInsertID();
			//Insert gallery
			if (isset($data['image_title']) AND count($data['image_title']) > 0)
			{
				$data['gallery'] = array();
				foreach ($data['image_title'] as $key => $title) {
					$image = $files['image_file'][$key];
					if ($image->isValid())
					{
						$file = $image;
						$response['ClientExtension'] = $file->getClientExtension();
						$response['guessExtension'] = $file->guessExtension();
						$response['getClientMimeType'] = $file->getClientMimeType();
						$response['getMimeType'] = $file->getMimeType();
						$name = 'gal_' . $file->getRandomName();
						$file->move(ROOTPATH . 'public/uploads/products', $name);
						\Config\Services::image()
							->withFile(ROOTPATH . 'public/uploads/products/' . $name)
							// ->resize(1000, 562, true, 'width')
							->save(ROOTPATH . 'public/uploads/products/' . $name);
						$data['gallery'][] = array(
							'product_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : $file->getClientName(),
							'url' => 'uploads/products/' . $name,
						);
					}
					else if (isset($data['image_url'][$key]) AND $data['image_url'][$key] <> '')
					{
						$data['gallery'][] = array(
							'product_id' => $response['inserted_id'],
							'title' => ($title <> '') ? $title : 'OLD NAME',
							'url' => $data['image_url'][$key],
						);
					}
				}
				$response['ins_gal'] = $this->model->add_gallery($response['inserted_id'], $data['gallery']);
			}
		}
		$response['data'] = $data;
		//echo json_encode($response);
		return $this->respond($response);
    }

    public function delete_record($record_id = 0, $ajax = FALSE)
    {
		if ($record_id > 0)
		{
			$response['success'] = $this->model->delete($record_id);
		}
		return redirect()->to(site_url('admin/products'));
    }
}