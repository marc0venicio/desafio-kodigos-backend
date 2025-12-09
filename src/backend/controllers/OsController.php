<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\modules\os\models\Os;
use Kint\Kint;
use Symfony\Component\VarDumper\VarDumper;
use Yii;
use yii\rest\Controller;
use backend\components\JwtAuth;
use backend\modules\os\services\OsService;
use backend\modules\os\commands\CreateOsCommand;
use backend\modules\os\commands\UpdateOsCommand;
use backend\modules\os\commands\ToggleChecklistItemCommand;
use backend\modules\os\queries\GetOsByIdQuery;
use backend\modules\os\queries\ListOsQuery;
use backend\modules\os\dto\CreateOsDto;
use backend\modules\os\dto\UpdateOsDto;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

final class OsController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly OsService $service = new OsService(),
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:5173', '*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => false,
                'Access-Control-Max-Age' => 86400,
            ],
        ];

        $behaviors['authenticator'] = [
            'class' => JwtAuth::class,
            'except' => ['options'],
        ];

        return $behaviors;
    }

    public function actions(): array
    {
        return [
            'options' => [
                'class' => \yii\rest\OptionsAction::class,
            ],
        ];
    }


    public function actionIndex(): array
    {
        $userId = Yii::$app->user->id;

        $query = new ListOsQuery(
            userId: $userId,
            status: Yii::$app->request->get('status'),
            search: Yii::$app->request->get('search'),
            page: (int) Yii::$app->request->get('page', 1),
            perPage: (int) Yii::$app->request->get('per_page', 15),
        );

        return $this->service->handleList($query);
    }


    public function actionView(int $id): array
    {
        $query = new GetOsByIdQuery($id);
        $dto   = $this->service->handleGetById($query);

        return $this->asArray($dto);
    }

    public function actionCreate(): array
    {
        $body = (array) Yii::$app->request->post();

        $description = $body['description'] ?? null;
        if ($description === null || $description === '') {
            throw new BadRequestHttpException('Descrição é obrigatória.');
        }

        $checklist = isset($body['checklist']) && is_array($body['checklist'])
            ? $body['checklist']
            : [];

        $dto = new CreateOsDto(
            userId: (int) Yii::$app->user->id,
            description: (string) $description,
            checklistItems: $checklist,
        );

        $command = new CreateOsCommand($dto);
        $osDto   = $this->service->handleCreate($command);

        return $this->asArray($osDto);
    }

    public function actionUpdate(int $id): array
    {
        $body = Yii::$app->request->bodyParams;

        $dto = new UpdateOsDto(
            osId: $id,
            description: $body['description'] ?? null,
            status: $body['status'] ?? null,
            checklist: $body['checklist'] ?? []
        );

        $command = new UpdateOsCommand($dto);
        $osDto   = $this->service->handleUpdate($command);

        return $this->asArray($osDto);
    }


    public function actionToggleChecklist(int $id, int $itemId): array
    {
        $body = (array) Yii::$app->request->bodyParams;

        if (!array_key_exists('done', $body)) {
            throw new BadRequestHttpException('Campo "done" é obrigatório.');
        }

        $command = new ToggleChecklistItemCommand(
            osId: $id,
            itemId: $itemId,
            done: (bool) $body['done'],
        );

        $osDto = $this->service->handleToggleChecklistItem($command);

        return $this->asArray($osDto);
    }

    public function actionUploadPhoto(int $id): array
    {
        $file = UploadedFile::getInstanceByName('photo');
        if ($file === null) {
            throw new BadRequestHttpException('Arquivo "photo" é obrigatório.');
        }

        $osDto = $this->service->attachPhoto($id, $file);

        return $this->asArray($osDto);
    }

    /**
     * @param object $dto
     * @return array<string,mixed>
     */
    private function asArray(object $dto): array
    {
        return json_decode(json_encode($dto, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
    }

    public function actionDelete(int $id): array
    {
        $os = Os::findOne($id);

        if ($os === null) {
            throw new NotFoundHttpException('OS não encontrada.');
        }

        if (!$os->delete()) {
            throw new \RuntimeException('Erro ao excluir OS.');
        }

        return ['message' => 'OS excluída com sucesso'];
    }

}
