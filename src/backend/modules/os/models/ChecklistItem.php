<?php

declare(strict_types=1);

namespace backend\modules\os\models;

use yii\db\ActiveRecord;

/**
 * @property int    $id
 * @property int    $os_id
 * @property string $label
 * @property bool   $is_done
 */
final class ChecklistItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%checklist_item}}';
    }
}
