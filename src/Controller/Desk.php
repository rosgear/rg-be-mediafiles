<?php
/**
 * Этот файл является частью расширения модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\MediaFiles\Controller;

use Ge;
use Ge\Panel\Http\Response;
use Ge\Panel\Widget\TabWidget;
use Ge\Panel\Controller\BaseController;
use Rg\Backend\MediaFiles\Widget\Desk as DeskWidget;

/**
 * Контроллер панели менеджера медиафайлов.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Controller
 * @since 1.0
 */
class Desk extends BaseController
{
    /**
     * {@inheritdoc}
     */
    protected string $defaultAction = 'view';

    /**
     * {@inheritdoc}
     */
    public function createWidget(): DeskWidget
    {
        /** @var DeskWidget $desk */
        $desk = new DeskWidget();

        // панель вкладки компонента (Ext.tab.Panel Sencha ExtJS)
        $desk->id = 'tab';  // tab => rg-mediafiles-tab

        /** @var \Ge\Config\Config $settings */
        $settings = $this->module->getSettings();
        // панель дерева папок
        $desk->folderTree->applySettings($settings);
        // панель отображения медиафайлов
        $desk->filePanel->applySettings($settings);
        return $desk;
    }

    /**
     * Действие "view" выводит интерфейс панели.
     * 
     * События:
     * - rg.be.mediafiles:onDeskView
     * 
     * @return Response
     */
    public function viewAction(): Response
    {
        /** @var Response $response */
        $response = $this->getResponse();

        /** @var TabWidget $widget */
        $widget = $this->getWidget();
        // если была ошибка при формировании виджета
        if ($widget === false) {
            return $response;
        }

        // сброс фильтра файлов
        $store = $this->module->getStorage();
        $store->directFilter = null;

        Ge::$app->doEvent($this->makeAppEventName(), [$this, $widget]);

        $response
            ->setContent($widget->run())
            ->meta
                ->addWidget($widget);
        return $response;
    }
}
