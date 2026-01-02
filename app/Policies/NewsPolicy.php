<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NewsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(?User $user): bool
    {
        // Anyone can view published news
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(?User $user, News $news): bool
    {
        // Anyone can view published news
        if ($news->is_published) {
            return true;
        }

        // Only authenticated users with view-unpublished-news permission can view unpublished news
        return $user && $user->can('view-unpublished-news');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only users with create-news permission can create news
        return $user->can('create-news');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, News $news): bool
    {
        // Users can update their own news or if they have update-any-news permission
        return $user->id === $news->user_id || $user->can('update-any-news');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, News $news): bool
    {
        // Users can delete their own news or if they have delete-any-news permission
        return $user->id === $news->user_id || $user->can('delete-any-news');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, News $news): bool
    {
        // Only users with restore-news permission can restore news
        return $user->can('restore-news');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, News $news): bool
    {
        // Only users with force-delete-news permission can force delete news
        return $user->can('force-delete-news');
    }
    
    /**
     * Determine whether the user can publish the model.
     */
    public function publish(User $user, News $news): bool
    {
        // Users can publish their own news or if they have publish-any-news permission
        return $user->id === $news->user_id || $user->can('publish-any-news');
    }
}
