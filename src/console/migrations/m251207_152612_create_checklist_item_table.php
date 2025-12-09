<?php

declare(strict_types=1);

use yii\db\Migration;

class m251207_152612_create_checklist_item_table extends Migration {

    public function safeUp(): void
    {
        $this->createTable('{{%checklist_item}}', [
            'id'      => $this->primaryKey()->unsigned(),
            'os_id'   => $this->integer()->notNull(),
            'label'   => $this->string(255)->notNull(),
            'is_done' => $this->boolean()->notNull()->defaultValue(false),
        ]);

        // FK -> os.id
        $this->addForeignKey(
            'fk_checklist_os',
            '{{%checklist_item}}',
            'os_id',
            '{{%os}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->createIndex('idx_checklist_os', '{{%checklist_item}}', 'os_id');
        $this->createIndex('idx_checklist_done', '{{%checklist_item}}', 'is_done');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_checklist_os', '{{%checklist_item}}');
        $this->dropTable('{{%checklist_item}}');
    }
}
