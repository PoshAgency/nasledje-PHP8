<?php namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;

class MenuModel extends Model
{
    protected $table = 'menu';
	protected $allowedFields = ['title', 'status', 'table', 'sort', 'language'];
    protected $returnType     = 'array';
    // protected $protectFields = false; // to disable allowed fields

    protected $primaryKey = 'id';

    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';
    // protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'title'    => 'required',
        // 'author'     => 'required'
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	//protected $beforeUpdate = ['prepare_data'];

    public function all_menus($lang = ''){
        $language = ($lang != '') ? " AND menu.language = '$lang'" : " AND menu.language = ''";

        $data = $this->query("SELECT * FROM menu WHERE deleted_at IS NULL $language")->getResultArray();
        return $data;
    }

    function categories_for_parent($menu = NULL, $parent = NULL, $status = "0,1,2")
	{
		$result = $this->query("SELECT *,
                                    CASE
                                        WHEN menu_items.status = 0 THEN ''
                                        WHEN menu_items.status = 1 THEN 'warning'
                                        WHEN menu_items.status = 2 THEN 'danger'
                                        ELSE 'No status'
                                    END AS style_status
                                    FROM menu_items
                                    WHERE menu = " . $menu . "
                                    AND parent " . ($parent == NULL ? 'IS NULL' : ' = ' . $parent) . "
                                    AND status IN (" . $status . ")
                                    ORDER BY sort ASC
                                ")->getResultArray();

        if(count($result) > 0)
		{
			foreach ($result as $key => $single) {
				$result[$key]['childern'] = $this->categories_for_parent($menu, $single['id'], $status);
			}
		}

		return $result;
    }

    public function current($id){
        $data = $this->query("SELECT menu.*
                            FROM menu
                            WHERE menu.id = " . $id .  "
                        ")->getRowArray();
        return $data;
    }


	protected function prepare_data(array $data)
	{
		return $data;
	}
}