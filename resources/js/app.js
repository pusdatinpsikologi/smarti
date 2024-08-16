import 'preline';
import flatpickr from 'flatpickr';
import JSConfetti from 'js-confetti';
import SlimSelect from 'slim-select';
import Quill from 'quill';

import './../../vendor/power-components/livewire-powergrid/dist/powergrid';
import './../../vendor/power-components/livewire-powergrid/dist/tailwind.css';

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});

window.Quill = Quill;
window.SlimSelect = SlimSelect;
window.JSConfetti = JSConfetti;
