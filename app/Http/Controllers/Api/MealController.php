<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class MealController extends Controller
{
    /**
     * Display a listing of meals from MongoDB.
     */
    public function index(): JsonResponse
    {
        try {
            $meals = Meal::all();
            
            return response()->json([
                'success' => true,
                'data' => $meals,
                'message' => 'Meals retrieved successfully from MongoDB'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve meals',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created meal in MongoDB.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'image' => 'nullable|string'
            ]);

            $meal = Meal::create($validatedData);

            return response()->json([
                'success' => true,
                'data' => $meal,
                'message' => 'Meal created successfully in MongoDB'
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create meal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified meal from MongoDB.
     */
    public function show(string $id): JsonResponse
    {
        try {
            $meal = Meal::find($id);
            
            if (!$meal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Meal not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $meal,
                'message' => 'Meal retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve meal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified meal in MongoDB.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $meal = Meal::find($id);
            
            if (!$meal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Meal not found'
                ], 404);
            }

            $validatedData = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'description' => 'sometimes|required|string',
                'price' => 'sometimes|required|numeric|min:0',
                'quantity' => 'sometimes|required|integer|min:0',
                'image' => 'nullable|string'
            ]);

            $meal->update($validatedData);

            return response()->json([
                'success' => true,
                'data' => $meal,
                'message' => 'Meal updated successfully'
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update meal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified meal from MongoDB.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $meal = Meal::find($id);
            
            if (!$meal) {
                return response()->json([
                    'success' => false,
                    'message' => 'Meal not found'
                ], 404);
            }

            $meal->delete();

            return response()->json([
                'success' => true,
                'message' => 'Meal deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete meal',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search meals by name or description in MongoDB.
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q', '');
            
            if (empty($query)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Search query is required'
                ], 400);
            }

            $meals = Meal::where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%")
                        ->get();

            return response()->json([
                'success' => true,
                'data' => $meals,
                'message' => "Search results for: {$query}",
                'total' => $meals->count()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Search failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
