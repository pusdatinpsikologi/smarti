export default async function streamNoClick() {
    const videoPreview = document.getElementById('videoPreview');
    let stream = null;
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
        videoPreview.srcObject = stream;
    } catch (error) {
        window.alert('Error starting recording:', error);
    }

    document.addEventListener('livewire:navigating', function () {
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
        }
    });
}
