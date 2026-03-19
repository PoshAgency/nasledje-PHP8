<?php namespace App\Models;

use CodeIgniter\Model;

class ProductsModel extends Model
{
    protected $table = 'products';
	protected $allowedFields = ['category_id', 'title', 'slug', 'original_price', 'price', 'image', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'status'];
	protected $returnType     = 'array';
	
    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
	
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
	
    protected $validationRules    = [
        'title'     => 'required|min_length[2]',
        'slug'        => 'required|alpha_dash|is_unique[products.slug,id,{id}]',
        'content'     => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;
	
	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];
	
	public function add_gallery($product_id = 0, $gallery = array())
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('products_galleries');
		$builder->delete(['product_id' => $product_id]);
		if (count($gallery) > 0)
		{
			$builder->insertBatch($gallery);
		}
		
		/*
		if (count($users) == 1)
		{
			$response['user_id'] = $users[0]['id'];
			$response['success'] = TRUE;
		}
		else
		{
			$response['error'] = 'Bad username or password.';
		}*/
		return $response;
	}
	
	public function get_gallery($product_id = 0)
	{
		$response['success'] = FALSE;
		$db      = \Config\Database::connect();
		$builder = $db->table('products_galleries');
		$response =  $builder->getWhere(['product_id' => $product_id])->getResultArray();
		return $response;
	}
	
	protected function prepare_data(array $data)
	{
		return $data;
	}
	
}