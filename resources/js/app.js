import 'preline';
import JSConfetti from 'js-confetti';
import { Chart, LinearScale, CategoryScale, ArcElement, BarController, DoughnutController, BarElement } from 'chart.js';
import './editor';

window.JSConfetti = JSConfetti;
window.Chart = Chart;
Chart.register(DoughnutController, BarController, LinearScale, CategoryScale, ArcElement, BarElement);

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});
