<?php
/**
 * Этот файл является частью модуля веб-приложения RosGear.
 * 
 * Файл конфигурации установки модуля.
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

return [
    'use'         => BACKEND,
    'id'          => 'rg.be.mediafiles',
    'name'        => 'Media Files',
    'description' => 'Managing website media files',
    'namespace'   => 'Rg\Backend\MediaFiles',
    'path'        => '/rg/rg.be.mediafiles',
    'route'       => 'mediafiles',
    'routes'      => [
        [
            'type'    => 'crudSegments',
            'options' => [
                'module'      => 'rg.be.mediafiles',
                'route'       => 'mediafiles',
                'prefix'      => BACKEND,
                'constraints' => ['id'],
                'defaults'    => [
                    'controller' => 'desk'
                ]
            ]
        ]
    ],
    'locales'     => ['ru_RU', 'en_GB'],
    'permissions' => ['any', 'view', 'read', 'info', 'settings'],
    'events'      => [],
    'required'    => [
        ['php', 'version' => '8.2'],
        ['app', 'code' => 'RG Workspace'],
        ['app', 'code' => 'RG CMS'],
        ['app', 'code' => 'RG CRM'],
        ['extension', 'id' => 'rg.be.references.media_folders'],
        ['extension', 'id' => 'rg.be.references.folder_profiles'],
        ['extension', 'id' => 'rg.be.references.media_dialogs']
    ]
];
