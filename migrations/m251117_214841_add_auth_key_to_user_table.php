<?php

use yii\db\Migration;

class m251117_214841_add_auth_key_to_user_table extends \yii\db\Migration
{
    public function safeUp()
    {
        $this->addColumn('{{%user}}', 'auth_key', $this->string(32)->notNull()->defaultValue(''));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%user}}', 'auth_key');
    }
}

