<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%os}}`.
 */
class m251207_152553_create_os_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        // id = chave primária serial (Postgres -> bigserial)
        $this->createTable('{{%os}}', [
            'id' => $this->primaryKey()->unsigned(),

            'user_id'     => $this->integer()->notNull(),
            'description' => $this->text()->notNull(),
            'status'      => $this->string(20)->notNull()->defaultValue('open'),

            'created_at'  => $this->timestamp()->notNull()->defaultExpression('NOW()'),
            'updated_at'  => $this->timestamp()->null()->defaultExpression('NOW()'),
        ]);

        // FK -> user.id (se sua tabela for "user")
        $this->addForeignKey(
            'fk_os_user',
            '{{%os}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Index para performance nas listagens
        $this->createIndex('idx_os_user_id', '{{%os}}', 'user_id');
        $this->createIndex('idx_os_status', '{{%os}}', 'status');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk_os_user', '{{%os}}');
        $this->dropTable('{{%os}}');
    }
}
