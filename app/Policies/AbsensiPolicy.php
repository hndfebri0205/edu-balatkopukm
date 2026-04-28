<?php

namespace App\Policies;

use App\Models\Absensi;
use App\Models\User;

class AbsensiPolicy
{
    /**
     * Determine if user can view any attendance sessions
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'mentor' || $user->role === 'admin';
    }

    /**
     * Determine if user can view the attendance session
     */
    public function view(User $user, Absensi $absensi): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'mentor') {
            return $absensi->kelas->mentor_id === $user->id;
        }

        return false;
    }

    /**
     * Determine if user can create attendance sessions
     */
    public function create(User $user): bool
    {
        return $user->role === 'mentor' || $user->role === 'admin';
    }

    /**
     * Determine if user can update the attendance session
     */
    public function update(User $user, Absensi $absensi): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'mentor') {
            return $absensi->kelas->mentor_id === $user->id;
        }

        return false;
    }

    /**
     * Determine if user can delete the attendance session
     */
    public function delete(User $user, Absensi $absensi): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'mentor') {
            return $absensi->kelas->mentor_id === $user->id && $absensi->status === 'draft';
        }

        return false;
    }
}
