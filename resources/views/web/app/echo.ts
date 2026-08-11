import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Pusher-js is the WebSocket adapter used by Reverb
(window as any).Pusher = Pusher;

let echoInstance: Echo | null = null;

export function getEcho(): Echo {
    if (echoInstance) return echoInstance;

    const broadcaster = import.meta.env.VITE_BROADCAST_CONNECTION ?? 'reverb';

    const echoConfig: any = {
        // Channel authorization rides on the httpOnly session cookie —
        // window.http already sends credentials, so no manual auth header needed.
        authorizer: (channel: { name: string }) => ({
            authorize: (socketId: string, callback: (error: boolean, data: any) => void) => {
                (window as any).http.post('/api/broadcasting/auth', {
                    socket_id: socketId,
                    channel_name: channel.name,
                }).then((res: any) => {
                    callback(false, res.data);
                }).catch((err: any) => {
                    callback(true, err);
                });
            }
        }),
    };

    if (broadcaster === 'pusher') {
        Object.assign(echoConfig, {
            broadcaster: 'pusher',
            key: import.meta.env.VITE_PUSHER_APP_KEY,
            cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER ?? 'mt1',
            forceTLS: true,
        });
    } else {
        Object.assign(echoConfig, {
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST ?? 'localhost',
            wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
            wssPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
            enabledTransports: ['ws', 'wss'],
        });
    }

    echoInstance = new Echo(echoConfig);
    return echoInstance;
}

/**
 * Call this during logout to cleanly disconnect WebSocket.
 */
export function destroyEcho(): void {
    if (echoInstance) {
        echoInstance.disconnect();
        echoInstance = null;
    }
}
