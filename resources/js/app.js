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
import * as faceapi from 'face-api.js';

window.JSConfetti = JSConfetti;
window.Chart = Chart;
window.faceapi = faceapi;
Chart.register(DoughnutController, BarController, LinearScale, CategoryScale, ArcElement, BarElement, Tooltip);
