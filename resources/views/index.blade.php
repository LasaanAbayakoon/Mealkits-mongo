@extends('layouts.app')

@section('content')
<div class="bg-green-50 min-h-screen">
<!-- Header Section -->
<div class="bg-gradient-to-r from-green-100 to-green-200 py-16">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold text-green-700 mb-4">Welcome to MealKits</h1>
        <p class="text-xl text-gray-600">Delicious meals delivered to your door</p>
        <p class="text-sm text-gray-500 mt-2">A student project for CS 2025 - Web Development Course</p>
    </div>
</div>

<!-- Navigation Bar -->
<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <a href="{{ url('/home') }}" class="text-2xl font-bold text-green-600">MealKits</a>
        <div class="space-x-6">
            <a href="#about" class="text-lg text-gray-700 hover:text-green-600 transition">About Us</a>
            <a href="#meals" class="text-lg text-gray-700 hover:text-green-600 transition">Meals</a>
            <a href="#recipes" class="text-lg text-gray-700 hover:text-green-600 transition">Recipes</a>
            <a href="{{ url('/cart') }}" class="text-lg text-gray-700 hover:text-green-600 transition">Cart</a>
            @if(auth()->check() && auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" class="text-lg text-blue-600 hover:text-blue-800 transition font-semibold">Admin</a>
            @endif
            @if(auth()->check())
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-lg text-red-600 hover:text-red-800 transition">Logout</a>
            @else
                <a href="{{ route('login') }}" class="text-lg text-green-600 hover:text-green-800 transition">Login</a>
                <a href="{{ route('register') }}" class="text-lg text-green-600 hover:text-green-800 transition">Register</a>
            @endif
        </div>
    </div>
</nav>

<!-- About Us Section -->
<section id="about" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold text-green-600 mb-6">About MealKits</h2>
        <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed mb-8">
            Welcome to MealKits! We're passionate about bringing delicious, fresh meals directly to your doorstep. 
            Our service lets you browse a variety of carefully curated meals, add them to your cart, and place orders 
            with ease. We've designed every aspect of our platform to make meal planning simple and enjoyable for you.
        </p>
        <div class="mt-8">
            <a href="{{ url('/about') }}" class="bg-white text-black border-2 border-green-600 py-3 px-8 rounded-lg hover:bg-green-50 transition text-lg font-semibold">
                Learn More About Us
            </a>
        </div>
    </div>
</section>

<!-- Meals Section -->
<section id="meals" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-green-600 mb-4">Our Meals</h2>
            <p class="text-lg text-gray-700">Choose from a variety of meal plans tailored to your dietary preferences and lifestyle.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Meal Card 1 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-green-400 to-green-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Healthy & Hearty</h4>
                        <p class="text-sm mt-2">Nutritious meals for active lifestyles</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Balanced Nutrition</h3>
                    <p class="text-gray-600">Fresh vegetables, lean proteins, and whole grains perfectly portioned for your health goals.</p>
                    <div class="mt-4">
                        <a href="{{ url('/meals') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Explore Meals</a>
                    </div>
                </div>
            </div>

            <!-- Meal Card 2 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-blue-400 to-blue-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Vegan Delights</h4>
                        <p class="text-sm mt-2">Plant-based goodness</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Plant-Based Options</h3>
                    <p class="text-gray-600">Delicious vegan meals packed with flavor and nutrients from nature's best ingredients.</p>
                    <div class="mt-4">
                        <a href="{{ url('/meals') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Explore Meals</a>
                    </div>
                </div>
            </div>

            <!-- Meal Card 3 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-purple-400 to-purple-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Gluten-Free</h4>
                        <p class="text-sm mt-2">Safe & delicious alternatives</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Gluten-Free Choices</h3>
                    <p class="text-gray-600">Carefully crafted meals that are safe and delicious for those with gluten sensitivities.</p>
                    <div class="mt-4">
                        <a href="{{ url('/meals') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Explore Meals</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ url('/meals') }}" class="bg-white text-black border-2 border-green-600 py-3 px-8 rounded-lg hover:bg-green-50 transition text-lg font-semibold">
                View All Meals
            </a>
        </div>
    </div>
</section>

<!-- Recipes Section -->
<section id="recipes" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-green-600 mb-4">Featured Recipes</h2>
            <p class="text-lg text-gray-700">Explore a collection of delicious recipes to inspire your next meal.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Recipe Card 1 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-orange-400 to-orange-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Quick & Easy</h4>
                        <p class="text-sm mt-2">30-minute meals</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Fast Family Favorites</h3>
                    <p class="text-gray-600">Quick recipes perfect for busy weeknights when you need something delicious fast.</p>
                    <div class="mt-4">
                        <a href="{{ url('/recipes') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Try Recipe</a>
                    </div>
                </div>
            </div>

            <!-- Recipe Card 2 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-red-400 to-red-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Gourmet Specials</h4>
                        <p class="text-sm mt-2">Restaurant-quality</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Chef's Selections</h3>
                    <p class="text-gray-600">Elevated recipes with premium ingredients for special occasions and date nights.</p>
                    <div class="mt-4">
                        <a href="{{ url('/recipes') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Try Recipe</a>
                    </div>
                </div>
            </div>

            <!-- Recipe Card 3 -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-yellow-400 to-yellow-600 flex items-center justify-center">
                    <div class="text-white text-center">
                        <h4 class="text-xl font-semibold">Comfort Classics</h4>
                        <p class="text-sm mt-2">Home-style cooking</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Timeless Comfort Food</h3>
                    <p class="text-gray-600">Traditional recipes with a modern twist that bring warmth and nostalgia to your table.</p>
                    <div class="mt-4">
                        <a href="{{ url('/recipes') }}" class="bg-white text-black border-2 border-green-600 px-4 py-2 rounded hover:bg-green-50 transition font-medium">Try Recipe</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ url('/recipes') }}" class="bg-white text-black border-2 border-green-600 py-3 px-8 rounded-lg hover:bg-green-50 transition text-lg font-semibold">
                Browse All Recipes
            </a>
        </div>
    </div>
</section>

<!-- Footer CTA -->
<section class="py-16 bg-green-600">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Start Your MealKits Journey?</h2>
        <p class="text-lg text-green-100 mb-6">Join thousands of satisfied customers who have transformed their cooking experience with our meal kits.</p>
        <a href="{{ url('/meals') }}" class="bg-white text-green-600 py-3 px-8 rounded-lg hover:bg-gray-100 transition text-lg font-semibold">Get Started Today</a>
    </div>
</section>

</div>

<!-- Logout Form (Hidden) -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

@endsection
