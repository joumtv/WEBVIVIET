<!DOCTYPE html>
<html>
<body>
    <button onclick="start()">🎤 Bấm để nói</button>
    <p id="output"></p>

    <script>
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = new SpeechRecognition();
    recognition.lang = 'vi-VN';
    recognition.onresult = (event) => {
        document.getElementById('output').innerText = event.results[0][0].transcript;
    };
    function start() {
        recognition.start();
    }
    </script>
</body>
</html>
