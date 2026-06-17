<?php
/**
 * Этот файл является частью расширения модуля веб-приложения RosGear.
 * 
 * @link https://rosgear.ru//framework/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Backend\MediaFiles\Widget;

use Ge\Helper\Html;

/**
 * Виджет предварительного просмотра изображения.
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Backend\MediaFiles\Widget
 * @since 1.0
 */
class ImagePreviewWindow extends PreviewWindow
{
    /**
     * {@inheritdoc}
     */
    public function setContent(string $content): static
    {
        ;
        $this->items = [
            'html' => Html::tag(
                'div', 
                '', 
                [
                    'class' => 'rg-mediafiles-form__preview',
                    'style' => 'background-image: url(' . Html::encodeImgData($content) . ')'
                ]
            )
        ];
        return $this;
    }
}
