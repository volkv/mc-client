<?php

return [
    // Mission Control hub. All three empty → every Mc:: call is a silent no-op.
    'url' => env('MC_URL'),
    'token' => env('MC_TOKEN'),
    'slug' => env('MC_SLUG'),

    // Counters/pushes only run in production by default (same convention as loggio).
    'production_only' => true,

    // Day boundary for counters.
    'timezone' => 'Europe/Moscow',

    // Daily push re-sends this many trailing days (re-push is harmless: the hub
    // dedupes on read by latest snapshot). First ever push sends full history.
    'push_tail_days' => 3,

    // After a hub outage the push reaches back to the last complete one, but no
    // further than this: a chunk the hub rejects for good must not grow every
    // later push forever.
    'push_max_catchup_days' => 30,

    // Whole request, connecting included.
    'http_timeout' => 3,

    // Connecting alone: with the hub down an error report holds the user's 5xx response for
    // this long, not for the whole http_timeout. Two seconds outlive one lost SYN (resent
    // after 1 s).
    'connect_timeout' => 2,

    // Pause before a heartbeat is sent a second time. Not shorter: on 15 Oct 2026 two beats
    // five seconds apart both ran into the same connect timeout.
    'beat_retry_delay_seconds' => 10,

    // Min seconds between reports of the same error fingerprint.
    'error_throttle_seconds' => 60,
];
