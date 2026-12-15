import Echo from 'laravel-echo';
import Pusher from 'pusher-js';
import { ref } from 'vue';
import api from './api/axios';

window.Pusher = Pusher;

export const echoConnected = ref(false);

const reverbKey = import.meta.env.VITE_REVERB_APP_KEY;
let echoInstance = null;

export function getEcho() {
    if (!reverbKey) {
        return null;
    }

    if (echoInstance) {
        return echoInstance;
    }

    const scheme = import.meta.env.VITE_REVERB_SCHEME ?? 'http';
    const port = Number(import.meta.env.VITE_REVERB_PORT ?? (scheme === 'https' ? 443 : 8080));

    echoInstance = new Echo({
        broadcaster: 'reverb',
        key: reverbKey,
        wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
        authorizer: (channel) => ({
            authorize: (socketId, callback) => {
                api.post('/broadcasting/auth', {
                    socket_id: socketId,
                    channel_name: channel.name,
                })
                    .then((response) => callback(false, response.data))
                    .catch((error) => callback(true, error));
            },
        }),
    });

    const connection = echoInstance.connector?.pusher?.connection;
    if (connection) {
        connection.bind('connected', () => {
            echoConnected.value = true;
        });
        connection.bind('disconnected', () => {
            echoConnected.value = false;
        });
        connection.bind('error', () => {
            echoConnected.value = false;
        });
    }

    window.Echo = echoInstance;
    return echoInstance;
}

export default getEcho();
