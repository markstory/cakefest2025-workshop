import 'vite/modulepreload-polyfill';

import '../css/style.css';

// Htmx setup
import htmx from 'htmx.org';

// Expose htmx on window
// @ts-ignore-next-line
window.htmx = htmx;

// Webcomponents
import './components/drop-down.ts';
import './components/issue-stream.ts';
import './components/modal-window.ts';
