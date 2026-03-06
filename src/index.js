import { registerBlockType } from '@wordpress/blocks';
import './view.css';
import Edit from './components/Edit';

registerBlockType('create-block/php-to-js-data-v2', {
    edit: Edit,
    icon: 'chart-line',
    save: () => null // dynamic block
});
