import JSConfetti from 'js-confetti';
import {
    Chart,
    LinearScale,
    CategoryScale,
    ArcElement,
    BarController,
    DoughnutController,
    BarElement,
    Tooltip,
} from 'chart.js';
import './editor';
import './echo';
import setIntellectualPropertyProtection from './intellectual-property';
import detectFaces from './detect-face';
import preventBackButton from './prevent-back-button';

window.JSConfetti = JSConfetti;
window.Chart = Chart;
window.setIntellectualPropertyProtection = setIntellectualPropertyProtection;
window.detectFaces = detectFaces;
window.preventBackButton = preventBackButton;
Chart.register(DoughnutController, BarController, LinearScale, CategoryScale, ArcElement, BarElement, Tooltip);
