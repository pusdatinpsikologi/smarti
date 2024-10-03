import 'preline';
import flatpickr from 'flatpickr';
import JSConfetti from 'js-confetti';
import SlimSelect from 'slim-select';
import Quill from 'quill';

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});

window.Quill = Quill;
window.SlimSelect = SlimSelect;
window.JSConfetti = JSConfetti;
