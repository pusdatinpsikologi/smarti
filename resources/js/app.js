import 'preline';
import JSConfetti from 'js-confetti';
import SlimSelect from 'slim-select';
import { Chart, LinearScale, CategoryScale, registerables ,ArcElement, BarController ,DoughnutController , BarElement} from 'chart.js';
import './editor';

window.SlimSelect = SlimSelect;
window.JSConfetti = JSConfetti;
window.Chart = Chart;
Chart.register(DoughnutController, BarController, LinearScale, CategoryScale , ArcElement , BarElement);

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});
