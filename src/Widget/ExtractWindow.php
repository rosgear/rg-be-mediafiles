<?php
/**
 * Этот файл является частью расширения модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\MediaFiles\Widget;

use Ge;
use Ge\Panel\Widget\Form;
use Ge\Panel\Helper\ExtForm;
use Ge\Panel\Helper\ExtCombo;

/**
 * Виджет для формирования интерфейса окна разархивирования файлов / папок.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Widget
 * @since 1.0
 */
class ExtractWindow extends \Ge\Panel\Widget\EditWindow
{
    /**
     * Идентификатор пути (папка).
     * 
     * @var string|null
     */
    protected ?string $pathId = null;

    /**
     * Идентификатор выбранного файла архива.
     * 
     * @var string
     */
    protected string $fileId = '';

    /**
     * {@inheritdoc}
     */
    public array $passParams = ['pathId', 'fileId'];

    /**
     * {@inheritdoc}
     */
    protected function init(): void
    {
        parent::init();

        // окно компонента (Ext.window.Window Sencha ExtJS)
        $this->width = 450;
        $this->autoHeight = true;
        $this->resizable = false;
        $this->title = $this->creator->t('{extract.title}', [basename($this->fileId)]);
        $this->titleTpl = $this->title;
        $this->iconCls  = 'g-icon-svg rg-mediafiles__icon-extract';

        // панель формы (Ge.view.form.Panel GeJS)
        $this->form->makeViewID(); // для того, чтобы сразу использовать `$window->form->id`
        $this->form->controller = 'rg-be-mediafiles-extract';
        $this->form->router->setAll([
            'route' => Ge::alias('@match', '/extract'),
            'state' => Form::STATE_CUSTOM,
            'rules' => [
                'perfom' => '{route}/perfom'
            ]
        ]);
        $this->form->bodyPadding = 10;
        $this->form->defaults = [
            'labelWidth' => 90,
            'labelAlign' => 'right',
            'width'      => '100%'
        ];
        $this->form->setStateButtons(
            Form::STATE_CUSTOM,
            ExtForm::buttons([
                'help' => ['subject' => 'extract'], 
                'submit' => [
                    'text'        => '#Extract', 
                    'iconCls'     => 'g-icon-svg g-icon_size_14 rg-mediafiles__icon-extract', 
                    'handler'     => 'onFormSubmit',
                    'handlerArgs' => [
                        'routeRule' => 'perfom'
                    ]
                ],
                'cancel'
            ])
        );
        $this->form->items = [
            [
                'xtype' => 'hidden',
                'name'  => 'path',
                'value' => $this->pathId
            ],
            [
                'xtype' => 'hidden',
                'name'  => 'file',
                'value' => $this->fileId
            ],
            ExtCombo::local(
                '#Where', 
                'where', 
                [
                    'fields' => ['id', 'name'],
                    'data'   => [
                        ['separate', '#To a separate folder'],
                        ['current', '#To current folder']
                    ]
                ],
                [
                    'value'      => 'separate',
                    'allowBlank' => false,
                    'listeners'  => [
                        'select' => 'onSelectWhere'
                    ]
                ]
            ),
            [
                'id'         => $this->form->id . '__folder',
                'xtype'      => 'textfield',
                'fieldLabel' => '#Folder name',
                'name'       => 'folderName',
                'value'      => pathinfo($this->fileId, PATHINFO_FILENAME),
                'maxLength'  => 50,
                'allowBlank' => true
            ],
            [
                'ui'         => 'switch',
                'xtype'      => 'checkbox',
                'inputValue' => 1,
                'padding'    => '0 0 0 95px',
                'name'       => 'deleteAfter',
                'boxLabel'   => '#Delete archive after extraction',
            ]
        ];
        $this
            ->setNamespaceJS('Rg.be.mediafiles')
            ->addRequire('Rg.be.mediafiles.ExtractController' . (GE_DEBUG ? '-debug' : ''));
    }
}
