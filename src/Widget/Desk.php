<?php
/**
 * Этот файл является частью расширения модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru//framework/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

 namespace Rg\Backend\MediaFiles\Widget;

use Ge;
use Ge\Panel\Widget\TabWidget;

/**
 * Виджет основной панели файлового менеджера.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Widget
 * @since 1.0
 */
class Desk extends TabWidget
{
    /**
     * {@inheritdoc}
     */
    public array $css = [
        '/desk.css',
        '@module::/rg/rg.be.references.media_folders/assets/css/folders.css'
    ];

    /**
     * Виджет панели дерева папок.
     * 
     * @var FolderTree
     */
    public FolderTree $folderTree;

    /**
     * Виджет панели отображения файлов.
     * 
     * @var FilePanel
     */
    public FilePanel $filePanel;

    /**
     * {@inheritdoc}
     */
    public array $requires = [
        'Rg.be.mediafiles.FilePanel',
        'Rg.be.mediafiles.FolderTreeController',
        'Rg.be.mediafiles.FilePanelController'
    ];

    /**
     * {@inheritdoc}
     */
    protected function init(): void
    {
        parent::init();

        $this->initFolderTree();
        $this->initFilePanel();

        // окно компонента (Ext.window.Window Sencha ExtJS)
        $this->layout = 'border';
        $this->title = '#{name}';
        $this->tooltip = [
            'icon'  => $this->imageSrc('/icon.svg'),
            'title' => '#{name}',
            'text'  => '#{description}'
        ];
        $this->icon = $this->imageSrc('/icon_small.svg');
        $this->items = [$this->folderTree, $this->filePanel];

        $this->setNamespaceJS('Rg.be.mediafiles');
    }

    /**
     * Инициализация панели отображения медиафайлов.
     *
     * @return void
     */
    protected function initFilePanel(): void
    {
        // панель отображения медиафайлов (Ext.tree.Panel Sencha ExtJS)
        $this->filePanel = new FilePanel([
            'id'         => 'filepanel', // view => rg-mediafiles-filepanel
            'controller' => 'rg-be-mediafiles-filepanel',
            'baseRoute'  => Ge::alias('@match')
        ]);
        $this->filePanelId = $this->filePanel->makeViewID();

        /** @var \Rg\Backend\References\MediaFolders\Model\MediaFolder|null $mediaFolder */
        $mediaFolder = $this->creator->createMediaFolder();
        // указываем для навигации названия медиапапок
        $this->filePanel->breadcrumbs->folders = $mediaFolder->getBreadcrumbs();
    }

    /**
     * Инициализация панели дерева папок.
     *
     * @return void
     */
    protected function initFolderTree(): void
    {
        // панель дерева папок (Ge.view.tree.Tree GeJS)
        $this->folderTree = new FolderTree([
            'id'        => 'tree', // tree => rg-mediafiles-tree
            'split'     => ['size' => 2],
            'useArrows' => true,
            'router' => [
                'rules' => [
                    'data' => '{route}/data'
                ],
                'route' => Ge::alias('@route', '/folders')
            ],
            'controller' => 'rg-be-mediafiles-foldertree'
        ]);
        $this->folderTreeId = $this->folderTree->makeViewID();
    }
}
