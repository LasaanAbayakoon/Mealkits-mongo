<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Meal;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalMeals = Meal::count();
        $totalOrders = Order::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'totalMeals', 'totalOrders', 'recentOrders'));
    }

    // Users Management
    public function users()
    {
        $users = User::orderBy('user_id', 'desc')->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Don't allow deleting admin users
        if ($user->is_admin) {
            return redirect()->back()->with('error', 'Cannot delete admin users.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    // Meals Management
    public function meals()
    {
        $meals = Meal::orderBy('meal_id', 'desc')->paginate(15);
        return view('admin.meals', compact('meals'));
    }

    public function createMeal()
    {
        return view('admin.create-meal');
    }

    public function storeMeal(Request $request)
    {
        $request->validate([
            'meal_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image_url' => 'required|string',
        ]);

        Meal::create([
            'meal_name' => $request->meal_name,
            'description' => $request->description,
            'price' => $request->price,
            'image_url' => $request->image_url,
        ]);

        return redirect()->route('admin.meals')->with('success', 'Meal created successfully.');
    }

    public function editMeal($id)
    {
        $meal = Meal::findOrFail($id);
        return view('admin.edit-meal', compact('meal'));
    }

    public function updateMeal(Request $request, $id)
    {
        $meal = Meal::findOrFail($id);
        
        $request->validate([
            'meal_name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image_url' => 'nullable|string',
        ]);

        $meal->update([
            'meal_name' => $request->meal_name,
            'description' => $request->description,
            'price' => $request->price,
            'image_url' => $request->image_url ?: $meal->image_url,
        ]);

        return redirect()->route('admin.meals')->with('success', 'Meal updated successfully.');
    }

    public function deleteMeal($id)
    {
        $meal = Meal::findOrFail($id);
        
        $meal->delete();
        return redirect()->back()->with('success', 'Meal deleted successfully.');
    }

    // Orders Management
    public function orders()
    {
        $orders = Order::with(['user', 'orderItems.meal'])
                      ->orderBy('order_id', 'desc')
                      ->paginate(15);
        return view('admin.orders', compact('orders'));
    }

    public function viewOrder($id)
    {
        $order = Order::with(['user', 'orderItems.meal'])->findOrFail($id);
        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }
}
