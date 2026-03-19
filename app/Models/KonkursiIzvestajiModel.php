<?php namespace App\Models;

use CodeIgniter\Model;

class KonkursiIzvestajiModel extends Model
{
    protected $table = 'konkursi_izvestaji';
	protected $allowedFields = ['konkurs_id', 'title', 'date_to'];
	protected $returnType     = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules    = [
        'id'         => 'max_length[19]|is_natural',
        'title'      => 'required',
        'konkurs_id' => 'required',
        'date_to'    => 'required',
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