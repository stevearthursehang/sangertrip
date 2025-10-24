<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Boat;
use Illuminate\Auth\Access\HandlesAuthorization;

class BoatPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Boat');
    }

    public function view(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('View:Boat');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Boat');
    }

    public function update(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('Update:Boat');
    }

    public function delete(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('Delete:Boat');
    }

    public function restore(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('Restore:Boat');
    }

    public function forceDelete(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('ForceDelete:Boat');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Boat');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Boat');
    }

    public function replicate(AuthUser $authUser, Boat $boat): bool
    {
        return $authUser->can('Replicate:Boat');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Boat');
    }

}