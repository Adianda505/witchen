import Alpine from 'alpinejs';
import './bootstrap';
import './search';
import theme from './theme';
window.Alpine = Alpine;

theme(Alpine);

Alpine.start();
