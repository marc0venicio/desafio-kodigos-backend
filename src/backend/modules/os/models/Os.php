<?php

declare(strict_types=1);

namespace backend\modules\os\models;

use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * @property int         $id
 * @property int         $user_id
 * @property string      $description
 * @property string      $status
 * @property string      $created_at
 * @property string|null $updated_at
 *
 * @property ChecklistItem[] $checklistItems
 * @property OsPhoto[]       $photos
 */
final class Os extends ActiveRecord
{
    public const STATUS_OPEN   = 'open';
    public const STATUS_CLOSED = 'closed';

    public static function tableName(): string
    {
        return '{{%os}}';
    }

    public function getChecklistItems(): ActiveQuery
    {
        return $this->hasMany(ChecklistItem::class, ['os_id' => 'id']);
    }

    public function getPhotos(): ActiveQuery
    {
        return $this->hasMany(OsPhoto::class, ['os_id' => 'id']);
    }
}
