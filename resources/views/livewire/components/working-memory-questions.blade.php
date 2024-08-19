<div>
    working memory questions
    <span id="workingMemoryText"></span>
</div>

@script
    <script>
        const listOfString = ['a', 'b', 'c', 'd']; // sample
        const displayTime = 2500; // 2,5 detik.
        const fadeTime = 1000;

        let currentIndex = 0;
        const displayText = document.getElementById('workingMemoryText');

        function showNextCharacter() {
            displayText.classList.remove('opacity-100');
            displayText.classList.add('opacity-0');

            setTimeout(() => {
                displayText.innerText = listOfString[currentIndex];
                displayText.classList.remove('opacity-0');
                displayText.classList.add('opacity-100');

                currentIndex = (currentIndex + 1) % listOfString.length;
            }, fadeTime);
        }

        setInterval(showNextCharacter, displayTime + fadeTime);

        showNextCharacter();
    </script>
@endscript
