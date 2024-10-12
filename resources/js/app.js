import 'preline';
import JSConfetti from 'js-confetti';
import SlimSelect from 'slim-select';
import './editor';

window.SlimSelect = SlimSelect;
window.JSConfetti = JSConfetti;

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});
