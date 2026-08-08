import './delete-modal';
import './category-modal';
import './user-role-modal';
import './login-required-modal';
import './flash-toast';
import './save-job';
import './form-select';
import './change-password';
import './sidebar';
import './notification-drawer';

import tinymce from 'tinymce/tinymce';

import 'tinymce/icons/default/icons';
import 'tinymce/themes/silver/theme';
import 'tinymce/models/dom/model';

import 'tinymce/plugins/lists';
import 'tinymce/plugins/link';
import 'tinymce/plugins/table';
import 'tinymce/plugins/code';

import 'tinymce/skins/ui/oxide/skin.css';
import tinymceContentCss from '../css/tinymce-content.css?url';

document.addEventListener('DOMContentLoaded', () => {
    tinymce.init({
        selector: 'textarea.rich-text-editor',
        height: 260,
        menubar: true,

        license_key: 'gpl',
        skin: false,
        content_css: tinymceContentCss,

        plugins: 'lists link table code',

        toolbar:
            'undo redo | bold italic underline | bullist numlist | link table | code',

        branding: false,
        promotion: false,
    });
});