<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CSRInformation;
use Illuminate\Auth\Access\HandlesAuthorization;

class CSRInformationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_c::s::r::information');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('view_c::s::r::information');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_c::s::r::information');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('update_c::s::r::information');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('delete_c::s::r::information');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_c::s::r::information');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('{{ ForceDelete }}');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('{{ ForceDeleteAny }}');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('{{ Restore }}');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('{{ RestoreAny }}');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, CSRInformation $cSRInformation): bool
    {
        return $user->can('{{ Replicate }}');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('{{ Reorder }}');
    }
}
