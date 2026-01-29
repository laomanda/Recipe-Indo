<template>
  <router-link 
    :to="'/recipe/' + recipe.id" 
    class="group bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all duration-300 flex flex-col h-full"
  >
    <!-- Image -->
    <div class="relative aspect-[4/3] overflow-hidden bg-gray-100">
      <img 
        :src="recipe.thumbnail_url || recipe.thumbnail || 'https://via.placeholder.com/400x300'" 
        :alt="recipe.title" 
        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
      />
      
      <!-- Category Badge -->
      <span 
        v-if="recipe.category" 
        class="absolute top-3 left-3 px-3 py-1 bg-white rounded-full text-xs font-sans font-bold text-primary-600 shadow-sm"
      >
        {{ recipe.category.name }}
      </span>

      <!-- Rating Badge -->
      <div class="absolute top-3 right-3 flex items-center gap-1 px-2 py-1 bg-white rounded-lg shadow-sm">
        <svg class="w-3.5 h-3.5 text-secondary-500 fill-current" viewBox="0 0 20 20">
          <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        <span class="text-xs font-sans font-bold text-gray-800">
          {{ Number(recipe.average_rating || 0).toFixed(1) }}
        </span>
      </div>
    </div>

    <!-- Content -->
    <div class="p-5 flex flex-col flex-grow">
      <h3 class="font-sans font-bold text-lg text-gray-900 mb-2 line-clamp-2 leading-tight group-hover:text-primary-500 transition-colors">
        {{ recipe.title }}
      </h3>
      
      <p class="font-body text-sm text-gray-600 line-clamp-2 mb-4 flex-grow">
        {{ recipe.description || 'A delicious Indonesian recipe waiting to be discovered.' }}
      </p>

      <!-- Meta -->
      <div class="flex items-center justify-between pt-4 border-t border-gray-100">
        <div class="flex items-center gap-2">
          <div class="w-7 h-7 rounded-full bg-primary-100 flex items-center justify-center">
            <span class="text-xs font-sans font-bold text-primary-600">
              {{ (recipe.user?.name || recipe.user?.username || 'U').charAt(0).toUpperCase() }}
            </span>
          </div>
          <span class="font-body text-xs text-gray-600 font-medium truncate max-w-[100px]">
            {{ recipe.user?.name || recipe.user?.username || 'Chef' }}
          </span>
        </div>
      </div>
    </div>
  </router-link>
</template>

<script setup>
defineProps({
  recipe: {
    type: Object,
    required: true
  }
});
</script>
