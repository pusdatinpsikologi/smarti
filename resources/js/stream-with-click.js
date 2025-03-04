export default async function streamWithClick() {
    const videoPreview = document.getElementById('videoPreview');
    const startRecordingButton = document.getElementById('camera_check');

    let stream;
    startRecordingButton.addEventListener('change', async () => {
        if (startRecordingButton.checked) {
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: true,
                    audio: false,
                });

                videoPreview.srcObject = stream;
            } catch (error) {
                window.alert('Error starting recording:', error);
            }
        } else {
            if (stream) {
                const tracks = stream.getTracks();
                tracks.forEach((track) => track.stop());
            }
        }
    });

    document.addEventListener('livewire:navigating', function () {
        if (stream) {
            stream.getTracks().forEach((track) => track.stop());
        }
    });
}
