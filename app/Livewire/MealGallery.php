<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Meal;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class MealGallery extends Component
{
    use WithPagination;

    public $viewMode = 'grid'; // grid or list
    public $showFeatured = false;
    public $refreshInterval = 30000; // 30 seconds for demo
    public $lastUpdated;

    protected $listeners = [
        'refreshGallery' => 'refreshMeals',
    ];

    public function mount()
    {
        $this->lastUpdated = now()->format('H:i:s');
    }

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'grid' ? 'list' : 'grid';
    }

    public function toggleFeatured()
    {
        $this->showFeatured = !$this->showFeatured;
        $this->resetPage();
    }

    public function refreshMeals()
    {
        $this->lastUpdated = now()->format('H:i:s');
        $this->dispatch('show-success', 'Gallery refreshed at ' . $this->lastUpdated);
    }

    #[On('meal-updated')]
    public function mealUpdated()
    {
        $this->refreshMeals();
    }

    public function getMealsProperty()
    {
        $query = Meal::query();

        if ($this->showFeatured) {
            // You could add a featured flag to meals
            $query->where('price', '<', 20); // Demo: treat cheaper meals as featured
        }

        return $query->orderBy('created_at', 'desc')->paginate(12);
    }

    public function render()
    {
        return view('livewire.meal-gallery', [
            'meals' => $this->meals
        ]);
    }
}
