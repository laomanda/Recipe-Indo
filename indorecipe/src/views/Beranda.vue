<template>
  <div class="min-h-screen bg-white">
    
    <!-- Hero Section -->
    <section class="bg-primary-50 py-20 px-4">
      <div class="max-w-7xl mx-auto">
        <div class="max-w-3xl mx-auto text-center">
          <span class="inline-block px-4 py-1.5 bg-white rounded-full text-primary-600 font-sans font-semibold text-sm mb-6 shadow-sm">
            🇮🇩 Authentic Indonesian Recipes
          </span>
          
          <h1 class="font-sans font-bold text-5xl md:text-6xl text-gray-900 mb-6 leading-tight">
            Discover Indonesia's
            <span class="text-primary-500">Culinary Heritage</span>
          </h1>
          
          <p class="font-body text-xl text-gray-600 mb-8 leading-relaxed">
            Explore thousands of recipes or find your favorite chef.
          </p>

          <!-- Search Tabs -->
          <div class="flex justify-center mb-6 gap-4">
              <button 
                @click="searchMode = 'recipes'"
                class="px-6 py-2 rounded-full text-sm font-bold transition-all"
                :class="searchMode === 'recipes' ? 'bg-primary-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'"
              >
                Find Recipes
              </button>
              <button 
                @click="searchMode = 'users'"
                class="px-6 py-2 rounded-full text-sm font-bold transition-all"
                :class="searchMode === 'users' ? 'bg-primary-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-100'"
              >
                Find Chefs
              </button>
          </div>

          <!-- Search Bar with Category Dropdown -->
          <div class="max-w-2xl mx-auto relative">
            <div class="flex items-center bg-white rounded-xl shadow-md border border-gray-200 p-2 focus-within:ring-2 focus-within:ring-primary-500 focus-within:border-transparent transition-all">
              <svg class="w-5 h-5 text-gray-400 ml-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input 
                v-model="searchQuery"
                type="text" 
                class="flex-1 px-4 py-3 font-body text-gray-900 bg-transparent border-0 focus:ring-0 placeholder:text-gray-400" 
                :placeholder="searchMode === 'recipes' ? 'Search recipes (e.g. Rendang)...' : 'Search chefs by name...'"
                @keyup.enter="handleSearch"
                @focus="handleFocus"
                @blur="hideCategoryDropdown"
              />
              <button 
                @click="handleSearch"
                class="px-6 py-3 bg-primary-500 hover:bg-primary-600 text-white font-sans font-semibold rounded-lg transition-colors"
              >
                Search
              </button>
            </div>

            <!-- Category Dropdown (Only for Recipes) -->
            <div 
              v-if="showCategoryDropdown && searchMode === 'recipes'"
              class="absolute top-full left-0 right-0 mt-2 bg-white rounded-xl shadow-xl border border-gray-200 p-6 z-50"
              @mousedown.prevent
            >
              <h3 class="font-sans font-bold text-sm text-gray-700 mb-4">Browse by Category</h3>
              <div class="grid grid-cols-3 gap-3">
                <button 
                  v-for="cat in categories" 
                  :key="cat.id" 
                  @click="selectCategory(cat.id)"
                  class="group p-3 rounded-lg border transition-all text-center"
                  :class="selectedCategory === cat.id 
                    ? 'border-primary-500 bg-primary-50' 
                    : 'border-gray-200 hover:border-primary-200 hover:bg-primary-50'"
                >
                  <span class="text-2xl block mb-1">{{ cat.icon }}</span>
                  <span 
                    class="font-sans font-medium text-xs block"
                    :class="selectedCategory === cat.id ? 'text-primary-600' : 'text-gray-600'"
                  >
                    {{ cat.name }}
                  </span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Results Section -->
    <section class="max-w-7xl mx-auto px-4 pt-24 pb-24">
      
      <!-- Section Header -->
      <div class="mb-10">
        <h2 class="font-sans font-bold text-3xl text-gray-900 mb-2">
           <span v-if="searchMode === 'recipes'">
                {{ searchQuery ? `Results for "${searchQuery}"` : (selectedCategory ? 'Category Results' : 'Latest Recipes') }}
           </span>
           <span v-else>
                {{ searchQuery ? `Chefs matching "${searchQuery}"` : 'Popular Chefs' }}
           </span>
        </h2>
        <p class="font-body text-gray-600">
           <span v-if="searchMode === 'recipes'">
                {{ searchQuery || selectedCategory ? 'Found some delicious matches for you' : 'Fresh from our community kitchen' }}
           </span>
           <span v-else>
                Connect with the best cooks in the community
           </span>
        </p>
      </div>

      <!-- Loading Skeleton -->
      <div v-if="loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div v-for="n in 8" :key="n" class="bg-gray-100 rounded-xl h-96 animate-pulse"></div>
      </div>

      <!-- RECIPES GRID -->
      <div v-else-if="searchMode === 'recipes'">
          <div v-if="recipes.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <RecipeCard 
              v-for="recipe in recipes" 
              :key="recipe.id" 
              :recipe="recipe" 
            />
          </div>
          <div v-else class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-200">
             <div class="text-6xl mb-4">🍳</div>
             <h3 class="font-sans font-bold text-xl text-gray-900 mb-2">No recipes found</h3>
             <p class="font-body text-gray-600">Try a different keyword.</p>
          </div>
      </div>

      <!-- USERS GRID -->
      <div v-else-if="searchMode === 'users'">
          <div v-if="users.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <div v-for="user in users" :key="user.id" class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all p-6 text-center group">
                <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full mb-4 overflow-hidden border-4 border-white shadow-sm group-hover:scale-105 transition-transform">
                     <img src="../assets/profile-default.jpg" class="w-full h-full object-cover" />
                </div>
                <h3 class="font-serif font-bold text-lg text-gray-900 mb-1">{{ user.name }}</h3>
                <p class="text-sm text-gray-500 mb-4">@{{ user.username }}</p>
                <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-600 px-3 py-1 rounded-full text-xs font-bold mb-6">
                    <span>🍳 {{ user.recipe_count }} Recipes</span>
                </div>
                <router-link :to="'/user/' + user.id" class="block w-full py-2.5 bg-gray-900 text-white rounded-xl font-bold text-sm hover:bg-primary-600 transition-colors">
                    View Profile
                </router-link>
            </div>
          </div>
           <div v-else class="text-center py-20 bg-gray-50 rounded-2xl border border-gray-200">
             <div class="text-6xl mb-4">👨‍🍳</div>
             <h3 class="font-sans font-bold text-xl text-gray-900 mb-2">No chefs found</h3>
             <p class="font-body text-gray-600">Try searching for a different name.</p>
          </div>
      </div>

    </section>

  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import RecipeCard from '../components/RecipeCard.vue';

const recipes = ref([]);
const users = ref([]);
const categories = ref([]);
const loading = ref(false);
const searchQuery = ref("");
const selectedCategory = ref(null);
const showCategoryDropdown = ref(false);
const searchMode = ref('recipes'); // 'recipes' or 'users'

const fetchCategories = async () => {
    try {
        const response = await axios.get("http://127.0.0.1:8000/api/categories");
        categories.value = response.data;
    } catch (error) {
        console.error("Error fetching categories:", error);
    }
};

const handleFocus = () => {
    if (searchMode.value === 'recipes') {
        showCategoryDropdown.value = true;
    }
};

const hideCategoryDropdown = () => {
    setTimeout(() => {
        showCategoryDropdown.value = false;
    }, 200);
};

const handleSearch = () => {
    selectedCategory.value = null;
    performSearch();
};

const selectCategory = (id) => {
    searchQuery.value = "";
    selectedCategory.value = selectedCategory.value === id ? null : id;
    showCategoryDropdown.value = false;
    performSearch();
};

const performSearch = async () => {
    loading.value = true;
    try {
        if (searchMode.value === 'recipes') {
            const params = {};
            if (searchQuery.value) params.search = searchQuery.value;
            if (selectedCategory.value) params.category = selectedCategory.value;
            const response = await axios.get("http://127.0.0.1:8000/api/recipes", { params });
            recipes.value = response.data.data || [];
        } else {
             const response = await axios.get(`http://127.0.0.1:8000/api/users/search?query=${searchQuery.value}`);
             users.value = response.data || [];
        }

    } catch (error) {
        console.error("Error searching:", error);
        recipes.value = [];
        users.value = [];
    } finally {
        setTimeout(() => loading.value = false, 300);
    }
};

// Initial Fetch
onMounted(() => {
    fetchCategories();
    performSearch(); // Loads initial recipes
});

// Watch mode change to clear results/reload
watch(searchMode, () => {
    searchQuery.value = "";
    performSearch();
});
</script>