<?php namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $allowedFields = ['user_id','title','slug','body','cover_media_url','media_type'];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';

    public function makeSlug(string $title)
    {
        helper('text'); // provides url_title
        $base = url_title(mb_strtolower($title), '-', true);
        $slug = $base;
        $i = 0;
        while ($this->where('slug', $slug)->first()) {
            $i++;
            $slug = $base . '-' . $i;
        }
        return $slug;
    }
}
