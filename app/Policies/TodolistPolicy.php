<?php

namespace App\Policies;

use App\Models\Todolist;
use App\Models\User;

class TodolistPolicy
{
    /**
     * Détermine si l'utilisateur peut voir toutes les tâches
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Détermine si l'utilisateur peut voir une tâche spécifique
     */
    public function view(User $user, Todolist $todolist): bool
    {
        return $user->id === $todolist->user_id;
    }

    /**
     * Détermine si l'utilisateur peut créer une tâche
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Détermine si l'utilisateur peut mettre à jour une tâche
     */
    public function update(User $user, Todolist $todolist): bool
    {
        return $user->id === $todolist->user_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer une tâche
     */
    public function delete(User $user, Todolist $todolist): bool
    {
        return $user->id === $todolist->user_id;
    }

    /**
     * Détermine si l'utilisateur peut restaurer une tâche supprimée
     */
    public function restore(User $user, Todolist $todolist): bool
    {
        return $user->id === $todolist->user_id;
    }

    /**
     * Détermine si l'utilisateur peut supprimer définitivement une tâche
     */
    public function forceDelete(User $user, Todolist $todolist): bool
    {
        return $user->id === $todolist->user_id;
    }
}
