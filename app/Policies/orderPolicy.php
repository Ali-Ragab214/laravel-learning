<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class orderPolicy
{

    //route Model Binding is a feature in Laravel that allows you to automatically inject model instances into your routes based on the route parameters. For example, if you have a route like this:
// Route::get('/orders/{order}', [OrderController::class, 'show']);
// Laravel will automatically inject the Order model instance that corresponds to the {order} parameter in the
//route. This is done by using the route model binding feature in Laravel, which allows you to define a binding for the Order model in the RouteServiceProvider. You can define the binding like this:
// public function boot()
// {
//     parent::boot();
//     Route::model('order', Order::class);
// }
//This will tell Laravel to automatically inject the Order model instance whenever it encounters the {order}
//parameter in the route. This makes it easier to work with models in your controllers and reduces the amount of code you need to write to retrieve model instances based on route parameters.


    public function order(User $user,Order $order): bool
    {

        return $user->id === $order->user_id;
         //this means that the user can only access the order if he is the owner of the order and this is a common practice in many applications to prevent unauthorized access to orders and to allow only the owner of the order to access it.
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
