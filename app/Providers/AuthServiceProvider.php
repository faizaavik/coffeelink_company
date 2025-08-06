<?php

use Illuminate\Support\Facades\Gate;

public function boot()
{
    $this->registerPolicies();

    Gate::define('admin-access', function ($user) {
        return $user->is_admin;
    });
}