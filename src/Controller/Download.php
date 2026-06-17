<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\MediaFiles\Controller;

use Ge;
use Ge\Exception;
use Ge\Helper\Json;
use Ge\Panel\Http\Response;
use Ge\Panel\Controller\BaseController;
use Ge\Mvc\Module\BaseModule;

/**
 * Контроллер скачивания файла.
 * 
 * Маршруты контроллера:
 * - 'download', скачивает файл;
 * - 'download/prepare', подготавливает файл для скачивания.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Controller
 * @since 1.0
 */
class Download extends BaseController
{
    /**
     * Вызывать события приложения при обращении к действиям контроллера.
     *
     * @var bool
     */
    public bool $useAppEvents = false;

    /**
     * {@inheritdoc}
     * 
     * @var BaseModule|\Rg\Backend\MediaFiles\Module
     */
    public BaseModule $module;

    /**
     * {@inheritdoc}
     */
    public bool $enableCsrfValidation = true;
    /**
     * {@inheritdoc}
     */
    protected string $defaultAction = 'index';

    /**
     * {@inheritdoc}
     */
    protected string $defaultModel = 'Download';

    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'verb' => [
                'class'    => '\Ge\Filter\VerbFilter',
                'autoInit' => true,
                'actions'  => [
                    '*'    => ['POST', 'ajax' => 'GJAX'],
                    'file' => ['GET']
                ]
            ],
            'audit' => [
                'class'    => '\Ge\Panel\Behavior\AuditBehavior',
                'autoInit' => true,
                'allowed'  => '*',
                'enabled'  => $this->enableAudit
            ]
        ];
    }

    /**
     * Действие "index" подготовавливает указанные файлы к скачиванию.
     *
     * @return Response
     */
    public function indexAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();
        /** @var \Ge\Http\Request $request */
        $request = Ge::$app->request;


        /** @var string|null $files */
        $files = $request->getPost('files');
        if (empty($files)) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['files']));
            return $response;
        }

        /** @var \Rg\Backend\MediaFiles\Model\Download|null $model */
        $model = $this->getModel($this->defaultModel);
        if ($model === null) {
            $response
                ->meta->error(Ge::t('app', 'Could not defined data model "{0}"',[$this->defaultModel]));
            return $response;
        }

        /** @var array|false $files  */
        $files = Json::tryDecode($files);
        if ($error = Json::error()) {
            $response
                ->meta->error($error);
            return $response;
        }
        if (empty($files) || empty($files[0])) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['files']));
            return $response;
        }

        // достаточно проверить папку одного выбранного файла, имеет ли она права 
        // доступа на скачивание
        if (!$this->module->mediaFolderCan('download', dirname($files[0]))) {
            $response
                ->meta->error(
                    $this->t('No media folder permission to perform this action'), 
                    '', null, 'g-icon-svg g-icon_dlg-forbidden'
            );
            return $response;
        }

        // подготовка файлов
        if (!$model->prepare($files)) {
            $response
                ->meta->error($model->getError());
            return $response;
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName(), [$this, $model, $files]);
        }

        return $response->setContent($model->getFileId(false));
    }
 
    /**
     * Действие "file" выводит содержимое файла по указанному идентфикатору.
     * 
     * @return Response
     * 
     * @throws Exception\PageNotFoundException Если ошибки определения файла.
     */
    public function fileAction(): Response
    {
        /** @var string|null Идентификатор подготовленного файла */
        $fileId = Ge::$app->router->get('id');

        if (empty($fileId)) {
            Ge::debug('Error', ['error' => 'File ID is empty.']);
            throw new Exception\PageNotFoundException();
        }

        /** @var \Rg\Backend\MediaFiles\Model\Download|null $model */
        $model = $this->getModel($this->defaultModel);
        if ($model === null) {
            Ge::debug('Error', ['error' => 'Model "Download" not found.']);
            throw new Exception\PageNotFoundException();
        }

        /** @var string|null Название файла */
        $filename = $model->getFilename($fileId);
        if ($filename === null) {
            Ge::debug('Error', ['error' => 'File not found by ID "' . $fileId . '".']);
            throw new Exception\PageNotFoundException();
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName(), [$this, $filename]);
        }

        /** @var Response $response */
        $response = $this->getResponse(Response::FORMAT_RAW);
        $response->sendFile($filename);

        // сбрасываем параметры для скачивания и удаляем временный файл
        $model->reset();
        return $response;
    }
}
