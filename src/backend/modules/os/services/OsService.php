<?php

declare(strict_types=1);

namespace backend\modules\os\services;

use backend\modules\os\commands\CreateOsCommand;
use backend\modules\os\commands\UpdateOsCommand;
use backend\modules\os\commands\ToggleChecklistItemCommand;
use backend\modules\os\queries\GetOsByIdQuery;
use backend\modules\os\queries\ListOsQuery;
use backend\modules\os\dto\OsViewDto;
use backend\modules\os\models\Os;
use backend\modules\os\models\ChecklistItem;
use backend\modules\os\models\OsPhoto;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use Yii;

final class OsService
{
    public function handleCreate(CreateOsCommand $command): OsViewDto
    {
        $dto = $command->dto;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $os = new Os();
            $os->user_id     = $dto->userId;
            $os->description = $dto->description;
            $os->status      = Os::STATUS_OPEN;
            $os->created_at  = date('c');
            $os->updated_at  = date('c');

            if (!$os->save()) {
                throw new \RuntimeException('Erro ao salvar OS: ' . json_encode($os->errors));
            }

            foreach ($dto->checklistItems as $label) {
                $item = new ChecklistItem();
                $item->os_id   = $os->id;
                $item->label   = $label;
                $item->is_done = false;

                if (!$item->save()) {
                    throw new \RuntimeException('Erro ao salvar item de checklist.');
                }
            }

            $transaction->commit();

            return $this->mapToViewDto($os);
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function handleUpdate(UpdateOsCommand $command): OsViewDto
{
    $dto = $command->dto;

    /** @var Os|null $os */
    $os = Os::findOne($dto->osId);
    if ($os === null) {
        throw new NotFoundHttpException('OS não encontrada.');
    }

    // Atualiza atributos básicos
    if ($dto->description !== null) {
        $os->description = $dto->description;
    }

    if ($dto->status !== null) {
        $os->status = $dto->status;
    }

    $os->updated_at = date('c');

    if (!$os->save()) {
        throw new \RuntimeException('Erro ao atualizar OS.');
    }

    // ------------------------------------------------------------
    // 1) Lista de IDs enviados no payload
    // ------------------------------------------------------------
    $sentIds = [];
    foreach ($dto->checklist as $itemData) {
        if (isset($itemData['id'])) {
            $sentIds[] = (int) $itemData['id'];
        }
    }

    // ------------------------------------------------------------
    // 2) Remover itens que não estão mais no payload
    // ------------------------------------------------------------
    $existingItems = ChecklistItem::find()
        ->where(['os_id' => $os->id])
        ->all();

    foreach ($existingItems as $existing) {
        if (!in_array((int)$existing->id, $sentIds, true)) {
            // Item não enviado → excluir
            $existing->delete();
        }
    }

    // ------------------------------------------------------------
    // 3) Atualizar ou criar itens
    // ------------------------------------------------------------
    foreach ($dto->checklist as $itemData) {

        // EDITAR
        if (isset($itemData['id'])) {
            $item = ChecklistItem::findOne([
                'id' => (int) $itemData['id'],
                'os_id' => $os->id,
            ]);

            if ($item === null) {
                continue;
            }

            if (isset($itemData['label'])) {
                $item->label = (string) $itemData['label'];
            }

            if (isset($itemData['is_done'])) {
                $item->is_done = (bool) $itemData['is_done'];
            }

            if (!$item->save()) {
                throw new \RuntimeException('Erro ao atualizar item do checklist.');
            }

            continue;
        }

        // CRIAR
        if (isset($itemData['label'])) {
            $new = new ChecklistItem();
            $new->os_id = $os->id;
            $new->label = (string) $itemData['label'];
            $new->is_done = (bool) ($itemData['is_done'] ?? false);

            if (!$new->save()) {
                throw new \RuntimeException('Erro ao criar item do checklist.');
            }
        }
    }

    return $this->mapToViewDto($os);
}



    public function handleToggleChecklistItem(ToggleChecklistItemCommand $command): OsViewDto
    {
        /** @var ChecklistItem|null $item */
        $item = ChecklistItem::findOne([
            'id'    => $command->itemId,
            'os_id' => $command->osId,
        ]);

        if ($item === null) {
            throw new NotFoundHttpException('Item de checklist não encontrado.');
        }

        $item->is_done = $command->done;

        if (!$item->save()) {
            throw new \RuntimeException('Erro ao atualizar item de checklist.');
        }

        /** @var Os|null $os */
        $os = Os::findOne($command->osId);
        if ($os === null) {
            throw new NotFoundHttpException('OS não encontrada.');
        }

        return $this->mapToViewDto($os);
    }

    public function handleGetById(GetOsByIdQuery $query): OsViewDto
    {
        /** @var Os|null $os */
        $os = Os::findOne($query->id);
        if ($os === null) {
            throw new NotFoundHttpException('OS não encontrada.');
        }

        return $this->mapToViewDto($os);
    }

    /**
     * @return array{
     *   data: OsViewDto[],
     *   meta: array{page:int,per_page:int,total:int}
     * }
     */
    public function handleList(ListOsQuery $query): array
    {
        $q = Os::find()->where(['user_id' => $query->userId]);

        if ($query->status !== null) {
            $q->andWhere(['status' => $query->status]);
        }

        if ($query->search !== null && $query->search !== '') {
            $term = '%' . $query->search . '%';
            $q->andWhere(condition: ['ILIKE', 'description', $query->search]);
        }


        $total = $q->count();

        $page = max(1, $query->page);
        $perPage = max(1, $query->perPage);
        $offset = ($page - 1) * $perPage;

        /** @var Os[] $rows */
        $rows = $q->orderBy(['created_at' => SORT_DESC])
            ->offset($offset)
            ->limit($perPage)
            ->all();

        $data = array_map(
            fn(Os $os) => $this->mapToViewDto($os),
            $rows
        );

        return [
            'data' => $data,
            'meta' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => (int) $total,
                'total_pages' => ceil($total / $perPage),
            ],
        ];
    }


    public function attachPhoto(int $osId, UploadedFile $file): OsViewDto
    {
        /** @var Os|null $os */
        $os = Os::findOne($osId);
        if ($os === null) {
            throw new NotFoundHttpException('OS não encontrada.');
        }

        $dir = Yii::getAlias('@app/../uploads/os');
        if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
            throw new \RuntimeException(sprintf('Diretório "%s" não pôde ser criado.', $dir));
        }

        $filename = sprintf('%d_%s.%s', $os->id, uniqid('', true), $file->extension);
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        if (!$file->saveAs($fullPath)) {
            throw new \RuntimeException('Erro ao salvar arquivo.');
        }

        $photo = new OsPhoto();
        $photo->os_id      = $os->id;
        $photo->path       = '/uploads/os/' . $filename;
        $photo->created_at = date('c');

        if (!$photo->save()) {
            throw new \RuntimeException('Erro ao salvar registro de foto.');
        }

        return $this->mapToViewDto($os);
    }

    private function mapToViewDto(Os $os): OsViewDto
    {
        $checklist = array_map(
            static fn(ChecklistItem $item): array => [
                'id'      => (int) $item->id,
                'label'   => (string) $item->label,
                'is_done' => (bool) $item->is_done,
            ],
            $os->checklistItems
        );

        $photos = array_map(
            static fn(OsPhoto $photo): array => [
                'id'   => (int) $photo->id,
                'path' => (string) $photo->path,
            ],
            $os->photos
        );

        return new OsViewDto(
            id:        (int) $os->id,
            userId:    (int) $os->user_id,
            description: (string) $os->description,
            status:      (string) $os->status,
            createdAt:   (string) $os->created_at,
            checklist:   $checklist,
            photos:      $photos,
        );
    }
}
