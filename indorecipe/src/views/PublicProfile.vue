<template>
  <div class="min-h-screen bg-gray-50 pb-20">
    
    <!-- Profile Banner Area -->
    <div class="h-64 bg-gray-900 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-800 to-gray-900"></div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-gray-50 to-transparent"></div>
        <!-- Abstract Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-32 relative z-10">
        
        <!-- Profile Header Card -->
        <div class="bg-white rounded-[2rem] shadow-premium-lg border border-gray-100 p-8 md:p-12 mb-16 text-center md:text-left flex flex-col md:flex-row items-center md:items-start gap-8 md:gap-12 relative overflow-hidden">
            
            <!-- Avatar -->
            <div class="relative shrink-0">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-xl bg-gray-200 overflow-hidden">
                    <img 
                      src="../assets/profile-default.jpg" 
                      alt="User Avatar" 
                      class="w-full h-full object-cover" 
                    />
                </div>
            </div>

            <!-- User Info -->
            <div class="flex-1 min-w-0 pt-4">
                <div class="flex flex-col md:flex-row justify-between items-center md:items-start gap-6">
                    <div>
                        <h1 class="font-serif font-bold text-4xl md:text-5xl text-gray-900 mb-2 truncate">
                            {{ user.username || 'Chef' }}
                        </h1>
                        <p class="text-gray-500 font-sans flex items-center justify-center md:justify-start gap-2 text-sm uppercase tracking-wider font-semibold">
                            <Calendar class="w-4 h-4" />
                            Joined {{ formatDate(user.created_at) }}
                        </p>
                    </div>
                </div>

                <!-- Stats Row -->
                <div class="mt-8 flex items-center justify-center md:justify-start gap-8 md:gap-12 border-t border-gray-100 pt-8">
                    <div class="flex items-center gap-3 group/stat cursor-default">
                        <div class="p-3 rounded-full bg-primary-50 text-primary-500 transition-colors">
                            <Utensils class="w-6 h-6" />
                        </div>
                        <div class="text-left">
                            <span class="block font-serif font-bold text-2xl text-gray-900 leading-none mb-1">
                                {{ recipes.length }}
                            </span>
                            <span class="text-xs text-gray-500 font-sans uppercase font-bold tracking-wider">Recipes</span>
                        </div>
                    </div>
                    
                    <!-- Decorative Line -->
                    <div class="h-10 w-px bg-gray-100"></div>

                    <div class="flex items-center gap-3 group/stat cursor-default">
                         <div class="p-3 rounded-full bg-secondary-50 text-secondary-500 transition-colors">
                            <Star class="w-6 h-6 fill-current" />
                        </div>
                        <div class="text-left">
                            <span class="block font-serif font-bold text-2xl text-gray-900 leading-none mb-1">
                                {{ accountRating }}
                            </span>
                            <span class="text-xs text-gray-500 font-sans uppercase font-bold tracking-wider">Rating</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recipe Collections -->
        <div class="mb-20">
            <div class="flex items-center justify-between mb-10">
                 <div>
                    <h2 class="font-serif font-bold text-3xl text-gray-900 mb-2">My Recipes</h2>
                    <p class="text-gray-500">Delicious creations by {{ user.username }}</p>
                 </div>
            </div>

            <!-- Loading Skeleton -->
            <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="n in 3" :key="n" class="h-[400px] bg-white rounded-3xl border border-gray-100 shadow-sm animate-pulse">
                    <div class="h-64 bg-gray-100 rounded-t-3xl"></div>
                    <div class="p-6 space-y-4">
                        <div class="h-6 bg-gray-100 w-3/4 rounded"></div>
                        <div class="h-4 bg-gray-100 w-1/2 rounded"></div>
                    </div>
                </div>
            </div>

            <!-- Recipe Grid -->
            <div v-else-if="recipes.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div 
                    v-for="recipe in recipes" 
                    :key="recipe.id" 
                    class="group relative bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-premium-lg transition-all duration-500 hover:-translate-y-2 flex flex-col overflow-hidden"
                >
                     <RecipeCard :recipe="recipe" class="h-full !border-0 !shadow-none !rounded-none" />
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-24 bg-white rounded-[2rem] border border-dashed border-gray-200">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <ChefHat class="w-10 h-10 text-gray-400" />
                </div>
                <h3 class="font-serif font-bold text-2xl text-gray-900 mb-3">No recipes found</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">This chef hasn't published any recipes yet.</p>
            </div>
        </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import axios from 'axios';
import { useRoute } from 'vue-router';
import RecipeCard from '../components/RecipeCard.vue';
import { 
    Calendar, 
    Utensils, 
    Star, 
    ChefHat
} from 'lucide-vue-next';

const route = useRoute();
const user = ref({});
const recipes = ref([]);
const loading = ref(true);

const formatDate = (dateString) => {
    if (!dateString) return 'recently';
    return new Date(dateString).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
};

const accountRating = computed(() => {
    if (!recipes.value || recipes.value.length === 0) return '0.0';
    const total = recipes.value.reduce((sum, recipe) => sum + (Number(recipe.average_rating) || 0), 0);
    const avg = total / recipes.value.length;
    return avg.toFixed(1);
});

const fetchPublicProfile = async () => {
    loading.value = true;
    try {
        const id = route.params.id;
        // Call the new public endpoint
        const response = await axios.get(`http://localhost:8000/api/users/${id}`);
        user.value = response.data.user;
        recipes.value = response.data.recipes || [];
    } catch (error) {
        console.error("Error fetching profile:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchPublicProfile();
});

// Watch route for changes (e.g. clicking different profiles)
watch(
  () => route.params.id,
  async (newId) => {
    if (newId) {
       await fetchPublicProfile();
    }
  }
)
</script>
