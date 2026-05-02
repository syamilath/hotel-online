<?php

namespace App\Policies;

use App\Models\RestaurantOrder;
use App\Models\User;

class RestaurantOrderPolicy
{
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RestaurantOrder $restaurantOrder): bool
    {
        return $user->id === $restaurantOrder->user_id;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RestaurantOrder $restaurantOrder): bool
    {
        return $user->id === $restaurantOrder->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RestaurantOrder $restaurantOrder): bool
    {
        return $user->id === $restaurantOrder->user_id;
    }
}
