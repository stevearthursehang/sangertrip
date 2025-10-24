<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Porter;
use Illuminate\Auth\Access\HandlesAuthorization;

class PorterPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Porter');
    }

    public function view(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('View:Porter');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Porter');
    }

    public function update(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('Update:Porter');
    }

    public function delete(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('Delete:Porter');
    }

    public function restore(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('Restore:Porter');
    }

    public function forceDelete(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('ForceDelete:Porter');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Porter');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Porter');
    }

    public function replicate(AuthUser $authUser, Porter $porter): bool
    {
        return $authUser->can('Replicate:Porter');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Porter');
    }

}