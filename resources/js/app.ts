import 'vite/modulepreload-polyfill';

import '../css/style.css';

// Htmx setup
import htmx from 'htmx.org';

// Expose htmx on window
// @ts-ignore-next-line
window.htmx = htmx;

// Webcomponents
import 'app/webcomponents/drop-down.ts';
