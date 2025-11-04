<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Reverb Broadcast</title>
</head>
<body>
    <h1>Testando Reverb Broadcast</h1>
    <div id="output"></div>

    <!-- Inclua o Echo e Pusher -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.1/dist/echo.iife.js"></script>

    <script>
        const echo = new Echo({
            broadcaster: 'pusher',
            key: 'app-key',
            wsHost: '127.0.0.1',
            wsPort: 6001,
            forceTLS: false,
            disableStats: true,
        });

        // Escuta o canal e evento
        echo.channel('contacts')
            .listen('ContactScoreProcessed', (e) => {
                console.log('Evento recebido:', e);
                const output = document.getElementById('output');
                output.innerHTML += `<pre>${JSON.stringify(e, null, 2)}</pre>`;
            });

        console.log('Escutando eventos no canal "contacts"...');
    </script>
</body>
</html>
