<?php namespace App\Models;

use CodeIgniter\Model;

class KonkursiAssigneeModel extends Model
{
    protected $table = 'konkursi_assignee';
	protected $allowedFields = ['user_id','konkurs_id','application_doc','additional_doc','note','status'];
	protected $returnType     = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'id'                => 'max_length[19]',
        'user_id'           => 'required',
        'konkurs_id'        => 'required',
        // 'application_doc'   => 'required',
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

	protected $beforeInsert = ['prepare_data'];
	protected $beforeUpdate = ['prepare_data'];

    protected function prepare_data(array $data)
	{
		return $data;
	}

}