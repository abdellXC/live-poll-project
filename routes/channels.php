<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('leaderboard', function () {
    return true; // Public channel — everyone can listen
});
