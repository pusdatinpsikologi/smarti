import 'preline';

document.addEventListener('livewire:navigating', () => {
    HSStaticMethods.autoInit();
});

document.addEventListener('livewire:navigated', () => {
    HSStaticMethods.autoInit();
});

import JSConfetti from 'js-confetti';
window.JSConfetti = JSConfetti;
