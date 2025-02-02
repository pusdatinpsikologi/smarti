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

window.JSConfetti = JSConfetti;
window.Chart = Chart;
Chart.register(DoughnutController, BarController, LinearScale, CategoryScale, ArcElement, BarElement, Tooltip);
