<template>
  <div class="min-h-screen bg-white">
    
    <!-- Loading State -->
    <div v-if="loading" class="h-screen flex items-center justify-center bg-white z-50 relative">
      <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-primary-500"></div>
    </div>
    
    <div v-else class="pb-20">
      
      <!-- Split Hero Section -->
      <div class="grid grid-cols-1 md:grid-cols-2 min-h-[60vh] md:h-[85vh]">
          
          <!-- Left: Image -->
          <div class="relative h-64 md:h-full w-full bg-gray-100 overflow-hidden group">
               <img 
                  :src="getImageUrl(recipe.thumbnail)" 
                  class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105" 
                  alt="Recipe Image" 
                />
               <div class="absolute inset-0 bg-black/10"></div>
               
               <!-- Category Pill (Over Image) -->
                <span 
                  v-if="recipe.category" 
                  class="absolute top-6 left-6 px-4 py-1.5 bg-white/90 backdrop-blur-sm text-gray-900 text-xs font-sans font-bold uppercase tracking-wider rounded-full shadow-lg"
                >
                  {{ recipe.category.name }}
                </span>
          </div>

          <!-- Right: Details Header -->
          <div class="flex flex-col justify-center p-8 md:p-16 lg:p-20 bg-white">
              <div class="max-w-xl">
                  
                  <!-- Author & Rating -->
                  <div class="flex items-center gap-6 mb-8 border-b border-gray-100 pb-6">
                      <router-link 
                        :to="'/user/' + (recipe.user?.id || 0)"
                        class="flex items-center gap-3 group/author hover:opacity-80 transition-opacity"
                      >
                          <div class="w-12 h-12 rounded-full bg-primary-50 border border-primary-100 flex items-center justify-center group-hover/author:bg-primary-100 transition-colors">
                              <span class="font-serif font-bold text-primary-600 text-lg">
                                  {{ (recipe.user?.name || recipe.user?.username || 'U').charAt(0).toUpperCase() }}
                              </span>
                          </div>
                          <div>
                              <p class="text-xs text-gray-400 font-sans uppercase tracking-widest font-semibold mb-0.5">Created by</p>
                              <p class="font-sans font-bold text-gray-900 group-hover/author:text-primary-600 transition-colors">
                                {{ recipe.user?.name || recipe.user?.username || 'Chef' }}
                              </p>
                          </div>
                      </router-link>

                      <div class="flex items-center gap-3 pl-6 border-l border-gray-100">
                          <div class="text-center">
                              <div class="flex items-center gap-1 text-secondary-500">
                                  <Star class="w-5 h-5 fill-current" />
                                  <span class="font-bold font-sans text-lg text-gray-900">{{ Number(recipe.average_rating || 0).toFixed(1) }}</span>
                              </div>
                              <p class="text-xs text-gray-400 font-sans uppercase tracking-widest font-semibold">{{ recipe.rating_count || 0 }} Reviews</p>
                          </div>
                      </div>
                  </div>

                  <!-- Title -->
                  <h1 class="font-serif font-bold text-4xl md:text-5xl lg:text-6xl text-gray-900 mb-6 leading-tighest">
                    {{ recipe.title }}
                  </h1>
                  
                  <!-- Description -->
                  <p v-if="recipe.description" class="font-body text-lg text-gray-600 leading-relaxed mb-8 border-l-4 border-primary-500 pl-6 italic">
                    {{ recipe.description }}
                  </p>

                  <!-- Nutrition Quick Stats -->
                  <div v-if="recipe.energy || recipe.carbohydrate || recipe.protein" class="grid grid-cols-3 gap-4">
                      <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center hover:bg-white hover:shadow-md transition-all">
                          <Activity class="w-5 h-5 mx-auto mb-2 text-primary-500" />
                          <span class="block font-serif font-bold text-xl text-gray-900">{{ recipe.energy || 0 }}</span>
                          <span class="text-xs text-gray-500 uppercase font-semibold">kcal</span>
                      </div>
                       <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center hover:bg-white hover:shadow-md transition-all">
                          <span class="block font-serif font-bold text-xl text-gray-900">{{ recipe.protein || 0 }}g</span>
                          <span class="text-xs text-gray-500 uppercase font-semibold">Protein</span>
                      </div>
                       <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center hover:bg-white hover:shadow-md transition-all">
                          <span class="block font-serif font-bold text-xl text-gray-900">{{ recipe.carbohydrate || 0 }}g</span>
                          <span class="text-xs text-gray-500 uppercase font-semibold">Carbs</span>
                      </div>
                  </div>

              </div>
          </div>
      </div>

      <!-- Main Body Content -->
      <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20">
            
            <!-- Left Layout: Ingredients (Sidebar style) -->
            <div class="lg:col-span-4">
                <div class="bg-secondary-50/50 rounded-3xl p-8 border border-secondary-100/50 sticky top-24">
                     <h3 class="font-serif font-bold text-2xl text-gray-900 mb-8 flex items-center gap-3 pb-4 border-b border-secondary-200">
                        <span class="w-8 h-8 rounded-full bg-secondary-200 text-secondary-800 flex items-center justify-center text-sm font-sans font-bold">1</span>
                        Ingredients
                    </h3>
                    
                     <ul class="space-y-4">
                        <li 
                            v-for="(item, index) in formattedIngredients" 
                            :key="index" 
                            class="group flex items-start gap-4 transition-all duration-300"
                        >
                            <div class="relative flex items-center mt-0.5">
                                <input 
                                    type="checkbox" 
                                    :id="'ingredient-' + index"
                                    class="peer h-5 w-5 cursor-pointer appearance-none rounded border-2 border-secondary-300 transition-all checked:border-secondary-600 checked:bg-secondary-600 hover:border-secondary-500 focus:ring-0 focus:ring-offset-0"
                                />
                                <Check class="pointer-events-none absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-3.5 h-3.5 text-white opacity-0 peer-checked:opacity-100 transition-opacity" />
                            </div>
                            <label 
                                :for="'ingredient-' + index"
                                class="font-body text-gray-800 cursor-pointer select-none peer-checked:text-gray-400 peer-checked:line-through transition-colors leading-snug"
                            >
                                {{ item }}
                            </label>
                        </li>
                    </ul>
                </div>

                <!-- Chef Tip Box -->
                 <div v-if="recipe.tips" class="mt-8 bg-gray-900 text-white rounded-3xl p-8 relative overflow-hidden">
                    <Lightbulb class="absolute -right-6 -bottom-6 w-32 h-32 text-gray-800 opacity-20" />
                    <h3 class="font-serif font-bold text-xl text-primary-400 mb-4 relative z-10 flex items-center gap-2">
                        <Lightbulb class="w-5 h-5" /> Chef's Tip
                    </h3>
                    <p class="font-body text-gray-300 leading-relaxed italic relative z-10">
                        "{{ recipe.tips }}"
                    </p>
                </div>
            </div>

            <!-- Right Layout: Instructions -->
            <div class="lg:col-span-8">
                <div class="mb-20">
                    <h3 class="font-serif font-bold text-3xl text-gray-900 mb-10 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-primary-500 text-white flex items-center justify-center text-lg font-sans font-bold shadow-lg shadow-primary-500/30">2</span>
                        Method
                    </h3>

                    <div class="space-y-10">
                        <div 
                            v-for="(step, index) in formattedMethod" 
                            :key="index" 
                            class="flex gap-6 md:gap-8 group"
                        >
                            <div class="flex-shrink-0 flex flex-col items-center">
                                <span class="w-12 h-12 rounded-2xl bg-white border-2 border-gray-100 font-serif font-bold text-2xl text-gray-300 flex items-center justify-center group-hover:border-primary-500 group-hover:text-primary-500 transition-all duration-300">
                                    {{ index + 1 }}
                                </span>
                                <!-- Dash Line -->
                                <div v-if="index !== formattedMethod.length - 1" class="w-0.5 h-full bg-gray-100 my-2 group-hover:bg-primary-100 transition-colors"></div>
                            </div>
                            
                            <div class="pb-8 pt-1">
                                <p class="font-body text-lg text-gray-700 leading-loose">
                                    {{ step }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Section -->
                <div class="bg-gray-50 rounded-[2rem] p-8 md:p-12 border border-gray-100">
                    
                    <!-- Rating -->
                    <div class="text-center mb-16">
                        <h3 class="font-serif font-bold text-2xl text-gray-900 mb-3">Rate this recipe</h3>
                        <p class="text-gray-500 mb-8">How was it? Click stars to rate.</p>
                        
                        <div class="inline-flex gap-3">
                             <button 
                                v-for="star in 5" 
                                :key="star" 
                                @click="giveRating(star)" 
                                class="transition-transform hover:scale-110 focus:outline-none p-1"
                                @mouseover="hoverRating = star"
                                @mouseleave="hoverRating = 0"
                            >
                                <Star 
                                    class="w-8 h-8 md:w-10 md:h-10 transition-colors duration-200" 
                                    :class="(star <= (hoverRating || userRating)) ? 'text-secondary-500 fill-current' : 'text-gray-300'" 
                                />
                            </button>
                        </div>
                    </div>

                    <!-- Comments -->
                    <div>
                        <h3 class="font-serif font-bold text-2xl text-gray-900 mb-8 flex items-center gap-3">
                            <MessageSquare class="w-6 h-6 text-primary-500" />
                            Reviews ({{ recipe.comments?.length || 0 }})
                        </h3>

                        <!-- Add Comment -->
                        <div class="mb-12">
                             <div class="relative">
                                <textarea 
                                    v-model="newComment"
                                    class="w-full bg-white rounded-xl border border-gray-200 p-6 pr-32 font-body text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none shadow-sm min-h-[120px]" 
                                    placeholder="Leave a comment..."
                                ></textarea>
                                <button 
                                    @click="postComment"
                                    class="absolute bottom-4 right-4 px-6 py-2.5 bg-gray-900 hover:bg-black text-white font-bold rounded-lg transition-colors shadow-lg flex items-center gap-2 text-sm"
                                >
                                    <Send class="w-4 h-4" />
                                    Post
                                </button>
                             </div>
                        </div>

                        <!-- Comment List -->
                        <div class="space-y-6">
                             <div 
                                v-for="comment in recipe.comments" 
                                :key="comment.id" 
                                class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm"
                            >
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-gray-100 flex-shrink-0 flex items-center justify-center font-bold text-gray-500 font-serif">
                                        {{ (comment.user?.username || 'user').charAt(0).toUpperCase() }}
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="font-bold text-gray-900 font-sans text-sm">
                                                {{ comment.user?.username || 'Anonymous' }}
                                            </h4>
                                             <button 
                                                v-if="isCommentDeletableReactive(comment)" 
                                                @click="deleteComment(comment.id)" 
                                                class="text-gray-400 hover:text-red-500 p-1 rounded-md hover:bg-red-50 transition-colors"
                                                title="Delete"
                                            >
                                                <Trash2 class="w-4 h-4" />
                                            </button>
                                        </div>
                                        <p class="text-gray-600 font-body text-sm leading-relaxed">{{ comment.comment }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
      </main>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import axios from 'axios';
import Swal from 'sweetalert2';
import { 
    Star, 
    Check, 
    Activity, 
    Lightbulb, 
    MessageSquare, 
    Send, 
    Trash2 
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();

const recipe = ref({
    title: '',
    thumbnail: null,
    ingredients: [],
    method: '',
    comments: []
});
const loading = ref(true);
const newComment = ref('');
const userRating = ref(0);
const hoverRating = ref(0);
const userId = ref(null);

// Get User ID
const fetchUser = () => {
    const id = localStorage.getItem('user_id');
    if (id) userId.value = parseInt(id);
};

// Fetch Recipe
const fetchRecipe = async () => {
    loading.value = true;
    try {
        // Pass token to check for user_rating
        const token = localStorage.getItem('token');
        const headers = token ? { Authorization: `Bearer ${token}` } : {};
        
        const response = await axios.get(`http://127.0.0.1:8000/api/recipes/${route.params.id}`, { headers });
        recipe.value = response.data;
        
        if (recipe.value.user_rating) {
            userRating.value = recipe.value.user_rating;
        }
    } catch (error) {
        console.error("Error fetching recipe:", error);
    } finally {
        loading.value = false;
    }
};

const getImageUrl = (image) => {
    if (!image) return "https://via.placeholder.com/800x400";
    return image.startsWith("http") ? image : `http://127.0.0.1:8000/storage/${image}`;
};

// Computed Properties
const formattedIngredients = computed(() => {
    const ing = recipe.value.ingredients;
    if (Array.isArray(ing)) return ing;
    if (typeof ing === 'string') return ing.split(/\r?\n|,/).map(i => i.trim()).filter(i => i);
    return [];
});

const formattedMethod = computed(() => {
    const method = recipe.value.method;
    if (Array.isArray(method)) return method;
    if (typeof method === 'string') return method.split(/\r?\n/).map(i => i.trim()).filter(i => i);
    return [];
});

// Actions
const giveRating = async (star) => {
    if(!userId.value) return Swal.fire('Login Required', 'Please login to rate recipes.', 'info');
    
    userRating.value = star;
    try {
        const token = localStorage.getItem("token");
        await axios.post("http://127.0.0.1:8000/api/ratings", {
            recipe_id: recipe.value.id,
            rating: star
        }, { headers: { Authorization: `Bearer ${token}` } });
        
        // Optimistic update
        fetchRecipe(); 
        
        Swal.fire({ 
            icon: 'success', 
            title: 'Thank you!', 
            text: 'Your rating has been saved.',
            timer: 1500, 
            showConfirmButton: false, 
            toast: true, 
            position: 'top-end' 
        });
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Failed to submit rating.', 'error');
    }
};

const postComment = async () => {
    if(!userId.value) return Swal.fire('Login Required', 'Please login to comment.', 'info');
    if(newComment.value.trim().length < 3) return;

    try {
        const token = localStorage.getItem("token");
        await axios.post("http://127.0.0.1:8000/api/comments", {
            recipe_id: recipe.value.id,
            comment: newComment.value
        }, { headers: { Authorization: `Bearer ${token}` } });
        
        newComment.value = '';
        fetchRecipe();
        Swal.fire({ 
            icon: 'success', 
            title: 'Posted!', 
            timer: 1500, 
            showConfirmButton: false, 
            toast: true, 
            position: 'top-end' 
        });
    } catch (error) {
        console.error(error);
        Swal.fire('Error', 'Failed to post comment.', 'error');
    }
};

const deleteComment = async (id) => {
    const result = await Swal.fire({
        title: 'Delete comment?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    });

    if (result.isConfirmed) {
        try {
            const token = localStorage.getItem("token");
            await axios.delete(`http://127.0.0.1:8000/api/comments/${id}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            fetchRecipe();
            Swal.fire('Deleted!', 'Your comment has been deleted.', 'success');
        } catch (error) {
            Swal.fire('Error', 'Failed to delete comment.', 'error');
        }
    }
};

onMounted(() => {
    fetchUser();
    fetchRecipe();
});

// To make button disappear reactively without page reload
const now = ref(new Date());
setInterval(() => now.value = new Date(), 30000); // Update 'now' every 30s

// Update Helper to use reactive 'now'
const isCommentDeletableReactive = (comment) => {
    if (comment.user_id !== userId.value) return false;
    const created = new Date(comment.created_at);
    const diffInMinutes = (now.value - created) / 1000 / 60;
    return diffInMinutes <= 5;
};
</script>