<?php

namespace App\Policies;

use App\Models\User;
use App\Models\FAQSantino;
use Illuminate\Auth\Access\HandlesAuthorization;

class FAQSantinoPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_f::a::q::santino');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, FAQSantino $fAQSantino): bool
    {
        return $user->can('view_f::a::q::santino');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_f::a::q::santino');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, FAQSantino $fAQSantino): bool
    {
        return $user->can('update_f::a::q::santino');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, FAQSantino $fAQSantino): bool
    {
        return $user->can('delete_f::a::q::santino');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_f::a::q::santino');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, FAQSantino $fAQSantino): bool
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
    public function restore(User $user, FAQSantino $fAQSantino): bool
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
    public function replicate(User $user, FAQSantino $fAQSantino): bool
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
