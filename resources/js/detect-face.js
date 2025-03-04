import { detectAllFaces, TinyFaceDetectorOptions, nets } from 'face-api.js';

export default function detectFaces(measuringInstrument, isGuest) {
    const videoPreview = document.getElementById('videoPreview');

    let hasDetectedFace = false;
    let blinkInterval = null;
    let stopDetection = false;
    let blinkCount = 0;

    async function detectFaces() {
        if (stopDetection) {
            if (blinkInterval) {
                clearInterval(blinkInterval);
                blinkInterval = null;
            }
            return;
        }

        const detections = await detectAllFaces(videoPreview, new TinyFaceDetectorOptions());
        const dangerOverlay = document.getElementById('danger-overlayer');

        if (detections.length > 0) {
            hasDetectedFace = true;
            if (dangerOverlay) {
                dangerOverlay?.classList.add('hidden');
            }

            if (blinkInterval) {
                clearInterval(blinkInterval);
                blinkInterval = null;
            }
        }

        if (hasDetectedFace) {
            if (!blinkInterval) {
                blinkInterval = setInterval(() => {
                    if (stopDetection) {
                        clearInterval(blinkInterval);
                        blinkInterval = null;
                        dangerOverlay?.classList.add('hidden');
                        return;
                    }

                    dangerOverlay.classList.toggle('hidden');

                    if (dangerOverlay.classList.contains('hidden')) {
                        blinkCount++;

                        if (blinkCount === 4) {
                            stopDetection = true;
                            switch (measuringInstrument) {
                                case 'Reading Comprehension':
                                    Livewire.dispatch('Interruption on Reading Comprehension');
                                    break;
                                case 'Working Memory':
                                    Livewire.dispatch('Interruption on Working Memory');
                                    break;
                                case 'Quantitative':
                                    Livewire.dispatch('Interruption on Quantitative');
                                    break;
                                case 'Induction':
                                    Livewire.dispatch('Interruption on Induction');
                                    break;
                                case 'Visualization':
                                    Livewire.dispatch('Interruption on Visualization');
                                    break;
                                case 'Perceptual Speed':
                                    Livewire.dispatch('Interruption on Perceptual Speed');
                                    break;
                                case 'Most-Like Ipsative-Activity preferences':
                                    Livewire.dispatch('Interruption on Most-Like');
                                    break;
                                case 'Most-Like Ipsative-Occupation preferences':
                                    Livewire.dispatch('Interruption on Most-Like');
                                    break;
                                case 'Likert Scale Normative-Activity Preferences & Perceived Competence':
                                    Livewire.dispatch(
                                        'Interruption on Likert Scale Normative-Activity Preferences & Perceived Competence',
                                    );
                                    break;
                                case 'Likert Scale Normative-Occupation Preferences':
                                    Livewire.dispatch('Interruption on Likert Scale Normative-Occupation Preferences');
                                    break;
                            }
                        }
                    }
                }, 600);
            }
        }

        if (!stopDetection) {
            requestAnimationFrame(detectFaces);
        }
    }

    let navigationTimeout = null;

    async function loadModalTinyFaceDetector() {
        await nets.tinyFaceDetector.loadFromUri('/models');

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            videoPreview.srcObject = stream;

            videoPreview.onloadedmetadata = () => {
                detectFaces();
            };

            Livewire.on('stream ended', () => {
                stream.getTracks().forEach((track) => track.stop());
                Livewire.dispatch('go to test results');
            });

            Livewire.on('stream ended because interruption', () => {
                stream.getTracks().forEach((track) => track.stop());
                navigationTimeout = setTimeout(() => {
                    if (isGuest) {
                        window.close();
                        return;
                    }

                    Livewire.dispatch('back to previous page');
                }, 2000);
            });
        } catch (error) {
            console.error(error);
            window.alert('Error starting recording:', error);
        }
    }

    function cleanupFaceDetection() {
        hasDetectedFace = false;
        stopDetection = true;
        blinkCount = 0;

        if (blinkInterval) {
            clearInterval(blinkInterval);
            blinkInterval = null;
        }
    }

    function cleanupTimeout() {
        if (navigationTimeout) {
            clearTimeout(navigationTimeout);
            navigationTimeout = null;
        }
    }

    document.addEventListener('livewire:navigating', function () {
        cleanupFaceDetection();
        cleanupTimeout();
    });

    loadModalTinyFaceDetector();
}
