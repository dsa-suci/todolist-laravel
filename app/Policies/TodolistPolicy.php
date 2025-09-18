<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Todolist;
use Illuminate\Auth\Access\Response;

class TodolistPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Todolist $todolist): bool
    {
        return false;
    }

    public function update(User $user, Todolist $todolist): bool
    {
        return false;
    }

    public function delete(User $user, Todolist $todolist): bool
    {
        return false;
    }

    public function restore(User $user, Todolist $todolist): bool
    {
        return false;
    }

    public function forceDelete(User $user, Todolist $todolist): bool
    {
        return false;
    }
}
