<?php
/**
 * Plugin Name: PHP To Js Data Push
 * Description: A simple dynamic Gutenberg block
 * Version: 1.0.0
 * Author: Tomor
 */

if (!defined('ABSPATH')) exit;




// !1️⃣ wp_localize_script() ব্যবহার করে php file thake edit.js JS  a data pass korar methood 1
//এইটা সবচেয়ে common। ছোট data এর জন্য best।
// function my_block_assets() {

//     wp_register_script(
//         'my-editor-script',
//         plugins_url('edit.js', __FILE__),
//         plugins_url('build/index.js', __FILE__), // build folder থেকে load akne src/component/edit.js file ti a holo index.js
//         ['wp-blocks','wp-element'],
//         null,
//         true
//     );

//     $data = [
//         'name' => 'Tomor',
//         'age'  => 25
//     ];

//     wp_localize_script(
//         'my-editor-script', // script handle
//         'myBlockData',      // JS object name ta diye amra editor.js aer moddhe console.log kore pabo
//         $data               // PHP data
//     );
//     wp_enqueue_script("my-editor-script"); // enqueue করতে হবে

// }
//               //hook name👇               //function name👇
add_action('wp_enqueue_scripts', 'inline_block_assets'); //only FrontEnd a load
// add_action('enqueue_block_editor_assets', 'inline_block_assets'); //only Editor a load
// add_action('admin_enqueue_scripts', 'inline_block_assets'); //only Admin/Editor a load
// add_action('enqueue_block_assets', 'inline_block_assets'); //only Editor/FrontEnd a load

//!2️⃣ REST API ব্যবহার করে php file thake edit.js JS  a data pass korar methood 2
//যদি data dynamic হয় বা অনেক data থাকে।
// add_action('rest_api_init', function () {
//     register_rest_route('myplugin/v1', '/data', [
//         'methods' => 'GET',
//         'callback' => function() {
//             // PHP data
//             return [
//                 'name' => 'Tomor',
//                 'age' => 25
//             ];
//         },
//         'permission_callback' => '__return_true', // কোনো permission ছাড়া access possible
//     ]);
// });
//Explanation:

//'myplugin/v1' → namespace (unique করে দিতে হবে)

//'/data' → endpoint URL

//methods: GET → JS fetch request এই URL থেকে GET request পাঠাবে

//callback → এই function response return করবে JSON হিসেবে

//permission_callback: __return_true → এটা demo/test জন্য ঠিক আছে, production এ proper permission লাগবে

//!3️⃣️ Inline Script (modern alternative)  php file thake edit.js JS  a data pass korar methood 3
//এইটা সবচেয়ে common। ছোট data এর জন্য best।
function inline_block_assets() {

    // Register editor script
    wp_register_script(
        'inline-block-editor',
        // plugins_url('edit.js', __FILE__),
          plugins_url('build/index.js', __FILE__), // build folder থেকে load akne src/component/edit.js file ti a holo index.js
        ['wp-blocks','wp-element'],
        null,
        true
    );


    // PHP data
    $data = [
        'name' => 'Tomor',
        'age'  => 25,
        'colors' => ['red', 'green', 'blue']
    ];

    // Pass PHP data to JS using inline script
    wp_add_inline_script(
        'inline-block-editor',         // script handle
        'const blockData = ' . json_encode($data) . ';',
        'before'                       // load before editor.js
    );

    // Enqueue scripts/styles
    wp_enqueue_script('inline-block-editor');
}

add_action('wp_enqueue_scripts', 'inline_block_assets'); //only FrontEnd a load
// add_action('enqueue_block_editor_assets', 'inline_block_assets'); //only Editor a load
// add_action('admin_enqueue_scripts', 'inline_block_assets'); //only Admin/Editor a load
// add_action('enqueue_block_assets', 'inline_block_assets'); //only Editor/FrontEnd a load



// Register block from block.json
function mdb_register_block() {
    register_block_type( __DIR__ . '/build/block.json' );
}
add_action('init', 'mdb_register_block');

