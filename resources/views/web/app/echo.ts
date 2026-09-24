import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Pusher-js is the WebSocket adapter used by Reverb
(window as any).Pusher = Pusher;

/**
 * Kill switch, not auto-detection: set VITE_BROADCAST_CONNECTION to 'pusher'
 * or 'reverb' to pick exactly one. There is no runtime fallback or recovery
 * between them — the backend has the same single-connection switch
 * (BROADCAST_CONNECTION), and the two need to be set to match by hand; see
 * BroadcastAuthController for what happens if they don't.
 */
const TARGET: 'pusher' | 'reverb' = import.meta.env.VITE_BROADCAST_CONNECTION === 'reverb' ? 'reverb' : 'pusher';

let echoInstance: Echo<'pusher'> | null = null;

export function getEcho(): Echo<'pusher'> {
    if (echoInstance) return echoInstance;

    const echoConfig: any = {
        // Channel authorization rides on the httpOnly session cookie —
        // window.http already sends credentials, so no manual auth header
        // needed. Routed through the connection-specific endpoint so a
        // Reverb subscription is signed with Reverb's own secret, not
        // Pusher's — see BroadcastAuthController.
        authorizer: (channel: { name: string }) => ({
            authorize: (socketId: string, callback: (error: boolean, data: any) => void) => {
                (window as any).http.post(`/api/broadcasting/auth/${TARGET}`, {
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

    if (TARGET === 'pusher') {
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

    echoInstance = new Echo<'pusher'>(echoConfig);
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
