<?php namespace App\Models;

use CodeIgniter\Model;

class TagsModel extends Model
{
    protected $table = 'tags';
    protected $allowedFields = ['title', 'slug', 'sort'];
    protected $returnType = 'array';

    protected $primaryKey = 'id';

    protected $useSoftDeletes = true;
    protected $useTimestamps = true;

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'title' => 'required|min_length[2]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;

    protected $beforeInsert = ['prepare_data'];
    protected $beforeUpdate = ['prepare_data'];

    protected function prepare_data(array $data)
    {
        // Auto-generate slug from title if not provided
        if (isset($data['data']['title']) && !isset($data['data']['slug'])) {
            $data['data']['slug'] = $this->generateSlug($data['data']['title']);
        }
        return $data;
    }

    /**
     * Convert Cyrillic and special characters to Latin for slug generation
     */
    private function generateSlug($text)
    {
        $charList = [
            'ž'=>'z', 'đ'=>'dj', 'š'=>'s', 'ć'=>'c', 'č'=>'c',
            'Ž'=>'Z', 'Đ'=>'DJ', 'Š'=>'S', 'Ć'=>'C', 'Č'=>'C',
            'А'=>'A', 'Б'=>'B', 'В'=>'V', 'Г'=>'G', 'Д'=>'D', 'Ђ'=>'DJ', 'Е'=>'E', 'Ж'=>'Z', 'З'=>'Z', 'И'=>'I', 'Ј'=>'J', 'К'=>'K', 'Л'=>'L', 'Љ'=>'LJ', 'М'=>'M', 'Н'=>'N', 'Њ'=>'NJ', 'О'=>'O', 'П'=>'P', 'Р'=>'R', 'С'=>'S', 'Т'=>'T', 'Ћ'=>'C', 'У'=>'U', 'Ф'=>'F', 'Х'=>'H', 'Ц'=>'C', 'Ч'=>'C', 'Џ'=>'DZ', 'S'=>'S',
            'а'=>'a', 'б'=>'b', 'в'=>'v', 'г'=>'g', 'д'=>'d', 'ђ'=>'dj', 'е'=>'e', 'ж'=>'z', 'з'=>'z', 'и'=>'i', 'ј'=>'j', 'к'=>'k', 'л'=>'l', 'љ'=>'lj', 'м'=>'m', 'н'=>'n', 'њ'=>'nj', 'о'=>'o', 'п'=>'p', 'р'=>'r', 'с'=>'s', 'т'=>'t', 'ћ'=>'c', 'у'=>'u', 'ф'=>'f', 'х'=>'h', 'ц'=>'c', 'ч'=>'c', 'џ'=>'dz', 's'=>'s',
            'ť'=>'t', 'ř'=>'r', 'é'=>'e', 'ě'=>'e', 'ý'=>'y', 'ů'=>'u', 'í'=>'i', 'á'=>'a', 'ú'=>'u'
        ];

        // Convert Cyrillic and special characters to Latin
        $latinText = strtr($text, $charList);

        // Generate URL-friendly slug
        return url_title($latinText, '-', true);
    }

    /**
     * Get all tags with usage count
     */
    public function all_tags_with_count()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tags');
        $builder->select('tags.*, COUNT(digitalizovano_nasledje_tags.id) as usage_count');
        $builder->join('digitalizovano_nasledje_tags', 'digitalizovano_nasledje_tags.tag_id = tags.id', 'left');
        $builder->where('tags.deleted_at IS NULL');
        $builder->groupBy('tags.id');
        $builder->orderBy('tags.title', 'ASC');
        return $builder->get()->getResultArray();
    }

    /**
     * Get tags for a specific digitalizovano nasledje item
     */
    public function get_tags_for_item($item_id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tags');
        $builder->select('tags.*');
        $builder->join('digitalizovano_nasledje_tags', 'digitalizovano_nasledje_tags.tag_id = tags.id');
        $builder->where('digitalizovano_nasledje_tags.digitalizovano_nasledje_id', $item_id);
        $builder->where('tags.deleted_at IS NULL');
        $builder->orderBy('tags.title', 'ASC');
        return $builder->get()->getResultArray();
    }

    /**
     * Add tags to a digitalizovano nasledje item
     */
    public function add_tags_to_item($item_id, $tags = [])
    {
        $db = \Config\Database::connect();
        $builder = $db->table('digitalizovano_nasledje_tags');
        
        // First, remove all existing tags for this item
        $builder->delete(['digitalizovano_nasledje_id' => $item_id]);
        
        if (count($tags) > 0) {
            $batch_data = [];
            foreach ($tags as $tag_title) {
                $tag_title = trim($tag_title);
                if (empty($tag_title)) continue;
                
                // Check if tag exists
                $existing_tag = $this->where('title', $tag_title)->first();
                
                

                if (!$existing_tag) {
                    // Create new tag with Cyrillic to Latin conversion
                    $tag_id = $this->insert([
                        'title' => $tag_title,
                        'slug' => $this->generateSlug($tag_title)
                    ]);
                } else {
                    $tag_id = $existing_tag['id'];
                }
                
                $batch_data[] = [
                    'digitalizovano_nasledje_id' => $item_id,
                    'tag_id' => $tag_id
                ];
            }
            
            if (count($batch_data) > 0) {
                $builder->insertBatch($batch_data);
            }
        }
        
        return true;
    }

    /**
     * Remove a tag from a digitalizovano nasledje item
     */
    public function remove_tag_from_item($item_id, $tag_title)
    {
        $db = \Config\Database::connect();
        
        // Find the tag
        $tag = $this->where('title', $tag_title)->first();
        
        if ($tag) {
            $builder = $db->table('digitalizovano_nasledje_tags');
            $builder->delete([
                'digitalizovano_nasledje_id' => $item_id,
                'tag_id' => $tag['id']
            ]);
            return true;
        }
        
        return false;
    }

    /**
     * Get all unique tags (for dropdown/autocomplete)
     */
    public function get_all_unique_tags()
    {
        return $this->where('deleted_at IS NULL')
                    ->orderBy('title', 'ASC')
                    ->findAll();
    }

    /**
     * Get only tags that have at least one item attached
     */
    public function get_tags_with_items()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tags');
        $builder->select('tags.*, COUNT(digitalizovano_nasledje_tags.id) as usage_count');
        $builder->join('digitalizovano_nasledje_tags', 'digitalizovano_nasledje_tags.tag_id = tags.id', 'inner');
        $builder->join('digitalizovano_nasledje', 'digitalizovano_nasledje.id = digitalizovano_nasledje_tags.digitalizovano_nasledje_id', 'inner');
        $builder->where('tags.deleted_at IS NULL');
        $builder->where('digitalizovano_nasledje.deleted_at IS NULL');
        $builder->groupBy('tags.id');
        $builder->having('usage_count >', 0);
        $builder->orderBy('tags.title', 'ASC');
        return $builder->get()->getResultArray();
    }
}

