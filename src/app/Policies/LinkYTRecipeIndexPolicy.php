<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LinkYTRecipeIndex;
use Illuminate\Auth\Access\HandlesAuthorization;

class LinkYTRecipeIndexPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
    {
        return $user->can('view_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
    {
        return $user->can('update_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
    {
        return $user->can('delete_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_link::y::t::recipe::index');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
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
    public function restore(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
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
    public function replicate(User $user, LinkYTRecipeIndex $linkYTRecipeIndex): bool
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
