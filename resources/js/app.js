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
import streamNoClick from './stream-no-click';
import streamWithClick from './stream-with-click';

window.JSConfetti = JSConfetti;
window.Chart = Chart;
window.setIntellectualPropertyProtection = setIntellectualPropertyProtection;
window.detectFaces = detectFaces;
window.preventBackButton = preventBackButton;
window.streamNoClick = streamNoClick;
window.streamWithClick = streamWithClick;

Chart.register(DoughnutController, BarController, LinearScale, CategoryScale, ArcElement, BarElement, Tooltip);
