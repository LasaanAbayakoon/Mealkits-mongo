<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Meal;
use Livewire\Attributes\On;

class MealSearch extends Component
{
    public $search = '';
    public $minPrice = '';
    public $maxPrice = '';
    public $sortBy = 'name';
    public $sortDirection = 'asc';
    public $resultsCount = 0;

    public function updatedSearch()
    {
        // Automatically search when search term changes
        $this->resetPage();
    }

    public function updatedMinPrice()
    {
        $this->resetPage();
    }

    public function updatedMaxPrice()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->minPrice = '';
        $this->maxPrice = '';
        $this->sortBy = 'name';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    public function resetPage()
    {
        // This would be used with pagination
        $this->dispatch('filters-updated');
    }

    public function getMeals()
    {
        $query = Meal::query();

        // Search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Price filters
        if (!empty($this->minPrice)) {
            $query->where('price', '>=', (float) $this->minPrice);
        }

        if (!empty($this->maxPrice)) {
            $query->where('price', '<=', (float) $this->maxPrice);
        }

        // Sorting
        $query->orderBy($this->sortBy, $this->sortDirection);

        $meals = $query->get();
        $this->resultsCount = $meals->count();

        return $meals;
    }

    public function render()
    {
        $meals = $this->getMeals();
        
        return view('livewire.meal-search', [
            'meals' => $meals
        ]);
    }
}
