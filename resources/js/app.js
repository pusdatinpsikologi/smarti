import 'preline';
import flatpickr from 'flatpickr';
import JSConfetti from 'js-confetti';
import SlimSelect from 'slim-select';
import './../../vendor/power-components/livewire-powergrid/dist/powergrid';
import './../../vendor/power-components/livewire-powergrid/dist/tailwind.css';

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});

window.SlimSelect = SlimSelect;
window.JSConfetti = JSConfetti;
