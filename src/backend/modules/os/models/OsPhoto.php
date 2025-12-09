<?php

declare(strict_types=1);

namespace backend\modules\os\models;

use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $os_id
 * @property string $path
 * @property string $created_at
 */
final class OsPhoto extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%os_photo}}';
    }
}
