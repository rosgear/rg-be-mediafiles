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
use Ge\Panel\Controller\TreeController;

/**
 * Контроллер узлов дерева папок.
 * 
 * Маршруты контроллера:
 * - 'folders/data', выводит список папок пренадлежащик указанной папке.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\Workspace\Controller
 * @since 1.0
 */
class FoldersTree extends TreeController
{
    /**
     * {@inheritdoc}
     * 
     * Заменит 'index' на 'data', но в маршрутизаторе будет действие 'index'.
     */
    protected string $defaultAction = 'data';

    /**
     * {@inheritdoc}
     */
    protected string $defaultModel = 'Folders';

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
                    '' => ['GET', 'ajax' => 'GJAX'] // только для index
                ]
            ],
            'audit' => [
                'class'    => '\Ge\Panel\Behavior\AuditBehavior',
                'autoInit' => true,
                'allowed'  => '*'
            ]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function translateAction($params, string $default = null): ?string
    {
        switch ($this->actionName) {
            // вывод записи по указанному идентификатору
            case 'data':
                if ($params->queryId) {
                    if ($params->queryId === '["root"]')
                        return $this->t('view all tree nodes');
                    else
                        return Ge::t(BACKEND, '{data tree action}', [$params->queryId]);
                };

            default:
                return parent::translateAction(
                    $params,
                    $default ?: Ge::t(BACKEND, '{' . $this->actionName . ' tree action}')
                );
        }
    }
}
