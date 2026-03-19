<?php namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class ResourcesModel extends Model
{
    protected $table = 'resources';
	protected $allowedFields = ['title', '', 'image'];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'id'        => 'max_length[19]',
        'title'     => [
            'label'  => 'Title',
            'rules'  => 'required|min_length[2]',
            'errors' => [
                'required' => 'Field File name is mandatory',
            ],
        ],
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	//protected $beforeUpdate = ['prepare_data'];

    public function all_resources($start = 0, $limit = 10, $search_term = NULL, $order = "resources.created_at DESC"){
        $limit_size =  ($limit != 0) ? " LIMIT $start, $limit" : "";
        if($search_term != NULL){
            $words = explode(" ", $search_term);
            $string = array_map(function(&$word){
                return "+" . $word . "*";
            }, $words);

            $term = implode(" ",$string);
            $search =  "(
                MATCH(firstname) AGAINST('+{$term}*' IN BOOLEAN MODE)
                OR
                MATCH(lastname) AGAINST('+{$term}*' IN BOOLEAN MODE)
                OR
                MATCH(email) AGAINST('+{$term}*' IN BOOLEAN MODE)
            )";

        }else{
            $search = "";
        }
        $data = $this->query("SELECT *
                            FROM resources
                            WHERE resources.deleted_at IS NULL
                            " . $search . "
                            ORDER BY " . $order . "
                            " . $limit_size . "
                        ")->getResultArray();
        return $data;
    }


	protected function prepare_data(array $data)
	{
		return $data;
	}
}