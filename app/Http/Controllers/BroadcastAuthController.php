<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;

class BroadcastAuthController extends Controller
{
    /**
     * Authenticate a private/presence channel subscription against a
     * SPECIFIC broadcast connection, not just the app's default one.
     *
     * Broadcast::routes() (registered via bootstrap/app.php's
     * withBroadcasting()) always signs with config('broadcasting.default').
     * Which connection is actually "on" is a plain kill switch on both ends
     * (BROADCAST_CONNECTION here, EXPO_PUBLIC_BROADCAST_CONNECTION /
     * VITE_BROADCAST_CONNECTION on the clients — see resources/views/mobapp's
     * services/realtime/echo.ts and resources/views/web's app/echo.ts), with
     * no code keeping the two in sync — so if a client is pointed at Reverb
     * while the backend default is still 'pusher' (or vice versa), signing
     * with the wrong one's secret would make Reverb reject the subscription
     * outright. Routing through the connection the CLIENT actually asked for
     * keeps that mismatch from mattering.
     */
    public function authenticate(Request $request, string $connection)
    {
        if (!in_array($connection, ['pusher', 'reverb'], true)) {
            return response()->json(['message' => 'Unknown broadcast connection.'], 400);
        }

        if ($request->hasSession()) {
            $request->session()->reflash();
        }

        return Broadcast::connection($connection)->auth($request);
    }
}
