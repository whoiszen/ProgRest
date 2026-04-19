import './bootstrap';
import sessionFlow from './session-flow.js';
import Alpine from 'alpinejs';
import sort from '@alpinejs/sort';

window.sessionFlow = (config) => sessionFlow(config);

Alpine.plugin(sort);
window.Alpine = Alpine;
Alpine.start();
