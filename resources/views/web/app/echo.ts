import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Pusher-js is the WebSocket adapter used by Reverb
(window as any).Pusher = Pusher;

let echoInstance: Echo | null = null;

export function getEcho(): Echo {
    if (echoInstance) return echoInstance;

    const broadcaster = import.meta.env.VITE_BROADCAST_CONNECTION ?? 'reverb';

    const echoConfig: any = {
        // Attach Bearer token from localStorage for channel authorization
        authorizer: (channel: { name: string }) => ({
            authorize: (socketId: string, callback: (error: boolean, data: any) => void) => {
                const access = (() => {
                    try {
                        const raw = localStorage.getItem('access');
                        if (!raw) return null;
                        // eslint-disable-next-line no-undef
                        return (window as any).__decryptAccess ? (window as any).__decryptAccess(raw) : JSON.parse(atob(raw));
                    } catch { return null; }
                })();

                const token = access?.token ?? null;

                (window as any).http.post('/api/broadcasting/auth', {
                    socket_id: socketId,
                    channel_name: channel.name,
                }, {
                    headers: token ? { Authorization: `Bearer ${token}` } : {},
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
