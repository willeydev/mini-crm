import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

const echo = new Echo({
    broadcaster: 'reverb',
    key: 'app-key',
    host: 'http://localhost:8080',
    wsHost: 'localhost',
    wsPort: 8080,
    forceTLS: false,
    disableStats: true,
});

echo.channel('contacts')
    .listen('ContactScoreProcessed', (e) => {
        console.log('Evento recebido:', e);
    });
