<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin.orders', function ($user) {
    return $user !== null;
});

Broadcast::channel('order.{id}', function () {
    return true;
});
