<?php

use Illuminate\Http\Request;
use Illuminate\Supports\Facades\Gate;

Broadcast::channel('admin-orders', function ($user) {
    // Pastikan hanya admin yang dapat mengakses channel ini
    return $user->hasRole('Admin', 'SuperAdmin');
});
