import { TextControl } from '@wordpress/components';
import { useBlockProps } from '@wordpress/block-editor';
import '../editor.css';

const Edit = ({ attributes, setAttributes }) => {
    const { content } = attributes;
// **** useBlockProps() **** agula de
//akne block.json aer data-title:"PHP To JS Data Block" dewa kaaran
//akne block.json aer data-type:"create-block/php-to-js-data"
// aria-label: "Block: PHP To JS Data Block"
// className:"block-editor-block-list__block wp-block is-selected wp-block-create-block-php-to-js-data"
// data-block:"ad5736df-41d2-45de-956d-350ad9d55227"
// draggable:true
// id:"block-b137dee8-718a-4c25-9224-00efdad85c4a"

//!main php file thake JS data recevied  korar methood 1
// console.log(myBlockData.name); // Tomor
// console.log(myBlockData.age); //25

//!REST API ব্যবহার করে main php file  thake edit.js JS a data recevied korar methood 2
// fetch('/wp-json/myplugin/v1/data')
//     .then(response => response.json())
//     .then(data => {
//         console.log(data.name); // Tomor
//         console.log(data.age);  // 25
//     })
//     .catch(err => console.error(err));

//!3️️ Inline Script (modern alternative) ব্যবহার করে main php file  thake edit.js JS a data recevied korar methood 3
// console.log(blockData.name); // Tomor
// console.log(blockData.age); // 25
// console.log(blockData.colors); // ['red', 'green', 'blue']
    return (
        <div {...useBlockProps({ className: 'my-dynamic-block-editor-class' })}>
           <h2 className='my-dynamic-block' >{content}</h2>
        </div>
    );
};

export default Edit;
