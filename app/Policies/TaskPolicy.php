<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Dijalankan sebelum method lain. Kembalikan true untuk memberi akses
     * penuh (mis. admin kelak), null untuk melanjutkan ke pengecekan biasa.
     */
    public function before(User $user, string $ability): ?bool
    {
        // Contoh untuk masa depan: if ($user->is_admin) { return true; }
        return null;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
