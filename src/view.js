import { createRoot } from 'react-dom/client';
import './view.css';
document.addEventListener('DOMContentLoaded', () => {
  const blockNameEls = document.querySelectorAll('.wp-block-create-block-php-to-js-data-v2');
  	blockNameEls.forEach(blockNameEl => {
		const attributes = JSON.parse(blockNameEl.dataset.attributes);
   // PHP থেকে আসা data
    const name = blockNameEl.dataset.name || '';
    const age = blockNameEl.dataset.age || '';
    const colors = JSON.parse(blockNameEl.dataset.colors || '[]');

	createRoot(blockNameEl).render(<>
   <h2 className='my-dynamic-view-css-block' >{attributes?.content}</h2>

   {/* //!3️️ Inline Script (modern alternative) ব্যবহার করে main php file  thake view.js a  JS  data recevied korar methood 3 */}
   <div>  Hello ${blockData.name}! You are ${blockData.age} years old.</div>

   {/* //  *! render.php file thake  Frontend JS  Data view.js recevied  kora  data*/}
   <h2>Hello ${name}! You are ${age} years old.</h2>
   <div>Colors: ${colors.join(', ')}</div>
  </>
    )})
})

//!document.addEventListener('DOMContentLoaded', () => { ... }) কি?
// 1️⃣ কাজের উদ্দেশ্য
// HTML DOM তৈরি হওয়ার আগে যদি আপনি কোনো element access করার চেষ্টা করেন, তখন error আসতে পারে।
// DOMContentLoaded এর মাধ্যমে নিশ্চিত করা যায় যে DOM tree পুরো তৈরি হয়েছে, তাই আপনি safely element access করতে পারবেন।
// document.addEventListener('DOMContentLoaded', () => {
//   const heading = document.querySelector('h1');
//   heading.textContent = 'হ্যালো, DOM loaded!';
// });
// এখানে, <h1> element তখনই access করা হবে যখন HTML পুরো load হয়ে গেছে।

//!createRoot কি?
// createRoot হলো React 18+ এর একটি নতুন function, যা React component কে DOM element এর সঙ্গে যুক্ত (mount) করে।

// !console.log(blockNameEl,"fghghfghfhgh"); korle render aer <div></div> moddhe aer data gula pass korteci segula akne pabo
{/* <div class="wp-block-create-block-php-to-js-data" id="unique-id-ripon-2" data-attributes="{&quot;content&quot;:&quot;Hello from dynamic block&quot;}"></div> */}

//!const attributes = JSON.parse(blockNameEl.dataset.attributes);  log korle (block.json aer attributes aer moddhe sob data gula pabo akne
// {content: 'Hello from dynamic block'}