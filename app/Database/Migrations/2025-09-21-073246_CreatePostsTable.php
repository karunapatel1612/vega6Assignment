<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePostsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'user_id'     => ['type'=>'INT','unsigned'=>true],
            'title'       => ['type'=>'VARCHAR','constraint'=>255],
            'slug'        => ['type'=>'VARCHAR','constraint'=>255,'unique'=>true],
            'body'        => ['type'=>'TEXT'],
            'cover_media_url' => ['type'=>'TEXT','null'=>true],
            'media_type'  => ['type'=>'VARCHAR','constraint'=>20,'null'=>true], // image|video
            'created_at'  => ['type'=>'DATETIME','null'=>true],
            'updated_at'  => ['type'=>'DATETIME','null'=>true],
            'deleted_at'  => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id','users','id','CASCADE','CASCADE');
        $this->forge->createTable('posts');
    }

    public function down()
    {
        $this->forge->dropTable('posts');
    }
}
