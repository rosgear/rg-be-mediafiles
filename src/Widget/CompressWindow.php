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
 * Виджет для формирования интерфейса окна архивирования файлов / папок.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Widget
 * @since 1.0
 */
class CompressWindow extends \Ge\Panel\Widget\EditWindow
{
    /**
     * Форматы архивов.
     * 
     * @var array<int, mixed>
     */
    protected array $archiveFormats = [];

    /**
     * Имя архива в текством поле.
     * 
     * @var string
     */
    protected string $archiveName = '';

    /**
     * Идентификатор пути (папка).
     * 
     * @var string|null
     */
    protected ?string $pathId = null;

    /**
     * {@inheritdoc}
     */
    public array $passParams = [
        'archiveFormats', 'archiveName', 'pathId'
    ];

    /**
     * {@inheritdoc}
     */
    protected function init(): void
    {
        parent::init();

        // окно компонента (Ext.window.Window Sencha ExtJS)
        $this->width = 400;
        $this->autoHeight = true;
        $this->resizable = false;
        $this->title = $this->creator->t('{compress.title}');
        $this->titleTpl = $this->title;
        $this->iconCls  = 'g-icon-svg rg-mediafiles__icon-compress';

        // панель формы (Ge.view.form.Panel GeJS)
        $this->form->bodyPadding = 10;
        $this->form->defaults = [
            'labelWidth' => 110,
            'labelAlign' => 'right',
            'width'      => '100%',
            'allowBlank' => false
        ];
        $this->form->router->setAll([
            'route' => Ge::alias('@match', '/compress'),
            'state' => Form::STATE_CUSTOM,
            'rules' => [
                'perfom' => '{route}/perfom'
            ]
        ]);
        $this->form->setStateButtons(
            Form::STATE_CUSTOM,
            ExtForm::buttons([
                'help' => ['subject' => 'compress'], 
                'submit' => [
                    'text'        => '#Compress', 
                    'iconCls'     => 'g-icon-svg g-icon_size_14 rg-mediafiles__icon-compress', 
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
            ExtCombo::local(
                '#Archive type', 
                'format', 
                [
                    'fields' => ['id', 'name'],
                    'data'   => $this->archiveFormats
                ],
                [
                    'allowBlank' => false
                ]
            ),
            [
                'xtype'      => 'textfield',
                'fieldLabel' => '#Archive name',
                'name'       => 'name',
                'value'      => $this->archiveName,
                'maxLength'  => 50
            ]
        ];
    }
}
