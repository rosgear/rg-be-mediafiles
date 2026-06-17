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
use Ge\Helper\Json;
use Ge\Panel\Http\Response;
use Ge\Mvc\Module\BaseModule;
use Ge\Panel\Controller\GridController;

/**
 * Контроллер сетки / списка файлов.
 * 
 * Маршруты контроллера:
 * - 'files/paste', вставляет из буфера обмена файлы / папки.;
 * - 'files/delete', удаляет выбранные файлы / папки;
 * - 'files/data', создаёт список файлов / папок.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Controller
 * @since 1.0
 */
class Files extends GridController
{
    /**
     * {@inheritdoc}
     */
    public bool $useAppEvents = true;

    /**
     * {@inheritdoc}
     * 
     * @var BaseModule|\Rg\Backend\MediaFiles\Module
     */
    public BaseModule $module;

    /**
     * {@inheritdoc}
     */
    protected string $defaultModel = 'Files';

    /**
     * Действие "paste" вставляет из буфера обмена файлы / папки.
     *
     * @return Response
     */
    public function pasteAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();
        /** @var \Ge\Http\Request $request */
        $request = Ge::$app->request;

        /** @var string|null $pathId Идентификатор папки в которую выполнятся вставка */
        $pathId = $request->getPost('path');
        if (empty($pathId)) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['path']));
            return $response;
        }

        /** @var string $path Папка (путь) в которую выполнятся вставка */
        $path = $this->module->getSafePath($pathId);
        if (!file_exists($path)) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['path']));
            return $response;
        }

        /** @var string|null $action Действие на файлами: 'cut', 'copy' */
        $action = $request->getPost('action');
        if (empty($action)) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['action']));
            return $response;
        }

        /** @var string|null $files Идентификаторы файлов / папок в JSON-формате */
        $files = $request->getPost('files');
        if (empty($files)) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['files']));
            return $response;
        }

        /** @var array|false $files  */
        $files = Json::tryDecode($files);
        if ($error = Json::error()) {
            $response
                ->meta->error($error);
            return $response;
        }

        /** @var \Rg\Backend\MediaFiles\Model\Clipboard $clipboard */
        $clipboard = $this->getModel('Clipboard', ['action' => $action, 'path' => $path]);
        if ($clipboard === null) {
            $response
                ->meta->error(Ge::t('app', 'Could not defined data model "{0}"', ['Clipboard']));
            return $response;
        }

        if (!$clipboard->hasAction()) {
            $response
                ->meta->error(Ge::t('app', 'Parameter "{0}" not specified', ['action']));
            return $response;
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName(), [$this, $clipboard, $files]);
        }

        // копирование / вырезка файлов
        if (!$clipboard->paste($files)) {
            $response
                ->meta->error($clipboard->getError());
        } else {
            // copy
            if ($clipboard->isCopy())
                $message = $this->module->t('Successfully copied "{0}" files / folders', [$clipboard->getCount()]);
            // cut
            else
                $message = $this->module->t('Successfully cut "{0}" files / folders', [$clipboard->getCount()]);
            $response
                ->meta->success($message);
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName('After'), [$this, $clipboard, $files]);
        }
        return $response;
    }

    /**
     * Действие "delete" удаляет выбранные файлы и папки.
     *
     * @return Response
     */
    public function deleteAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();

        /** @var \Rg\Backend\MediaFiles\Model\Files $model */
        $model = $this->getModel($this->defaultModel);
        if ($model === null) {
            $response
                ->meta->error(Ge::t('app', 'Could not defined data model "{0}"', [$this->defaultModel]));
            return $response;
        }

        // проверка идентификаторов в запросе
        if (empty($model->rowsId)) {
            $response
                ->meta->error($this->module->t('You must select a file or folder'));
            return $response;
        }

        // достаточно проверить папку одного выбранного файла (папки), имеет ли она права 
        // доступа на удаление
        if (!$this->module->mediaFolderCan('delete', dirname($model->rowsId[0]))) {
            $response
                ->meta->error(
                    $this->t('No media folder permission to perform this action'), 
                    '', null, 'g-icon-svg g-icon_dlg-forbidden'
            );
            return $response;
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName(), [$this, $model, $model->rowsId]);
        }

        // удаление файлов / папок
        if ($model->delete() === false) {
            // если не было сообщения об ошибке ранее
            if (!$response->meta->isError()) {
                $response
                    ->meta->error($this->module->t('Cannot delete selected files or folders'));
                return $response;
            }
        }

        if ($this->useAppEvents) {
            Ge::$app->doEvent($this->makeAppEventName('After'), [$this, $model, $model->rowsId]);
        }
        return $response;
    }
}
