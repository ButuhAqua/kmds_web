<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TipsInner2;
use Illuminate\Auth\Access\HandlesAuthorization;

class TipsInner2Policy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_tips::inner2');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TipsInner2 $tipsInner2): bool
    {
        return $user->can('view_tips::inner2');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_tips::inner2');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TipsInner2 $tipsInner2): bool
    {
        return $user->can('update_tips::inner2');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TipsInner2 $tipsInner2): bool
    {
        return $user->can('delete_tips::inner2');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_tips::inner2');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, TipsInner2 $tipsInner2): bool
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
    public function restore(User $user, TipsInner2 $tipsInner2): bool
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
    public function replicate(User $user, TipsInner2 $tipsInner2): bool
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
