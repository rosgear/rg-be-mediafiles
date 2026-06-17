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
use Ge\View\Widget;

/**
 * Виджет предварительного просмотра текста файла.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Widget
 * @since 1.0
 */
class ScriptPreviewWindow extends PreviewWindow
{
    /**
     * Расширение файла.
     * 
     * @see ScriptPreview::setExtension()
     * 
     * @var string
     */
    protected string $extension = '';

    /**
     * {@inheritdoc}
     */
    protected function init(): void
    {
        parent::init();

        $this->tools = [];
    }

    /**
     * {@inheritdoc}
     */
    public function getViewer(): ?Widget
    {
        if (!isset($this->viewer)) {
            $this->viewer = Ge::$services->getAs('widgets')->get('rg.wd.codemirror', [
                'fileExtension' => $this->extension
            ]);
        }
        return $this->viewer;
    }

    /**
     * Устанавливает расширение файла.
     * 
     * @param string $value Расширение файла, например: 'php', 'html'.
     * 
     * @return $this
     */
    public function setExtension(string $value): static
    {
        $this->extension = $value;
        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function setContent(string $content): static
    {
        /** @var null|object|\Ge\Stdlib\BaseObject $viewer */
        $viewer = $this->getViewer();
        if ($viewer)
            $editor = $viewer->run();
        else
            $editor = ['xtype' => 'textarea'];
        $editor['value'] = $content;

        $this->items = $editor;
        return $this;
    }
}
