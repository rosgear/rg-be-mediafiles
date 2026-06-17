/*!
 * Контроллер представления виджета формы извлечения файлов.
 * Модуль "Медиафайлы".
 * Copyright 2015 RosGear. Anton Tivonenko <anton.tivonenko@gmail.com>
 * https://rosgear.ru/license/
 */

Ext.define('Rg.be.mediafiles.ExtractController', {
    extend: 'Ge.view.form.PanelController',
    alias: 'controller.rg-be-mediafiles-extract',

    /**
     * Событие выбора папки.
     * @param {Ext.form.field.ComboBox} me
     * @param {Ext.data.Model/Ext.data.Model[]} record
     * @param {Object} eOpts
     */
    onSelectWhere: function (me, record, eOpts) {
        let folder = Ext.getCmp(this.view.id + '__folder');
        if (record.id === 'current')
            folder.hide();
        else
            folder.show();
    }
});