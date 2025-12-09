<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%os_photos}}`.
 */
class m251207_152631_create_os_photos_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%os_photo}}', [
            'id'         => $this->primaryKey()->unsigned(),
            'os_id'      => $this->integer()->notNull(),
            'path'       => $this->string(255)->notNull(),
            'created_at' => $this->timestamp()->notNull()->defaultExpression('NOW()'),
        ]);

        $this->addForeignKey(
            'fk_photo_os',
            '{{%os_photo}}',
            'os_id',
            '{{%os}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx_photo_os_id', '{{%os_photo}}', 'os_id');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_photo_os', '{{%os_photo}}');
        $this->dropTable('{{%os_photo}}');
    }
}
