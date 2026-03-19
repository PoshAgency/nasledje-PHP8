<?php namespace App\Models;

use CodeIgniter\Model;

class KonkursiIzvestajiSubmitedModel extends Model
{
    protected $table = 'konkursi_izvestaji_submited';
	protected $allowedFields = ['url', 'izvestaj_id', 'konkurs_id', 'user_id', 'note', 'status'];
	protected $returnType     = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'id'          => 'max_length[19]',
        'url'         => 'required',
        'izvestaj_id' => 'required',
        'konkurs_id'  => 'required',
        'user_id'     => 'required',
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