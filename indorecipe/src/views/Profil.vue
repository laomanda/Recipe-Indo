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
        <div class="bg-white rounded-[2rem] shadow-premium-lg border border-gray-100 p-8 md:p-12 mb-16 text-center md:text-left flex flex-col md:flex-row items-center md:items-start gap-8 md:gap-12 relative overflow-hidden group">
            
            <!-- Avatar -->
            <div class="relative shrink-0">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full border-4 border-white shadow-xl bg-gray-200 overflow-hidden group-hover:scale-105 transition-transform duration-500">
                    <img 
                      src="../assets/profile-default.jpg" 
                      alt="User Avatar" 
                      class="w-full h-full object-cover" 
                    />
                </div>
                <div class="absolute bottom-2 right-2 p-2 bg-white rounded-full shadow-lg border border-gray-100 text-gray-400">
                    <User class="w-5 h-5" />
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
                            Member since {{ formatDate(user.created_at) }}
                        </p>
                    </div>

                    <button 
                        @click="logout" 
                        class="flex items-center gap-2 px-6 py-2.5 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 font-sans font-bold rounded-xl transition-all duration-300"
                    >
                        <LogOut class="w-4 h-4" />
                        <span>Logout</span>
                    </button>
                </div>

                <!-- Stats Row -->
                <div class="mt-8 flex items-center justify-center md:justify-start gap-8 md:gap-12 border-t border-gray-100 pt-8">
                    <div class="flex items-center gap-3 group/stat cursor-default">
                        <div class="p-3 rounded-full bg-primary-50 text-primary-500 group-hover/stat:bg-primary-500 group-hover/stat:text-white transition-colors">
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
                         <div class="p-3 rounded-full bg-secondary-50 text-secondary-500 group-hover/stat:bg-secondary-500 group-hover/stat:text-white transition-colors">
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
                    <h2 class="font-serif font-bold text-3xl text-gray-900 mb-2">Culinary Collections</h2>
                    <p class="text-gray-500">Your personal cookbook and creations</p>
                 </div>
                 
                 <router-link 
                    to="/create-recipe" 
                    class="group flex items-center gap-2 px-6 py-3 bg-gray-900 hover:bg-black text-white rounded-full font-bold shadow-lg transition-all transform hover:-translate-y-1"
                >
                     <Plus class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" />
                     <span>Create New</span>
                 </router-link>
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
                     <!-- Recipe Card Reuse -->
                     <RecipeCard :recipe="recipe" class="h-full !border-0 !shadow-none !rounded-none" />

                     <!-- Hover Action Overlay -->
                     <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 z-20">
                         <button 
                            @click="editRecipe(recipe.id)" 
                            class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-900 hover:text-primary-600 hover:scale-110 transition-all shadow-xl"
                            title="Edit Recipe"
                        >
                             <Edit3 class="w-5 h-5" />
                         </button>
                         <button 
                            @click="confirmDelete(recipe.id)" 
                            class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 hover:scale-110 transition-all shadow-xl"
                            title="Delete Recipe"
                        >
                             <Trash2 class="w-5 h-5" />
                         </button>
                     </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-24 bg-white rounded-[2rem] border border-dashed border-gray-200">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <ChefHat class="w-10 h-10 text-gray-400" />
                </div>
                <h3 class="font-serif font-bold text-2xl text-gray-900 mb-3">No recipes found</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">It looks like you haven't published any culinary masterpieces yet.</p>
                <router-link to="/create-recipe" class="inline-flex items-center gap-2 px-8 py-3 bg-primary-600 text-white rounded-xl font-bold hover:bg-primary-700 transition-colors shadow-lg shadow-primary-500/30">
                    <Plus class="w-5 h-5" />
                    Create Your First Recipe
                </router-link>
            </div>
        </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import RecipeCard from '../components/RecipeCard.vue';
import { 
    User, 
    LogOut, 
    Calendar, 
    Utensils, 
    Star, 
    Plus, 
    Edit3, 
    Trash2,
    ChefHat
} from 'lucide-vue-next';

const router = useRouter();
const user = ref({});
const recipes = ref([]);
const loading = ref(true);

const formatDate = (dateString) => {
    if (!dateString) return 'recently';
    return new Date(dateString).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
};

const accountRating = computed(() => {
    if (!recipes.value || recipes.value.length === 0) return '0.0';
    
    // Sum all average ratings from recipes
    const total = recipes.value.reduce((sum, recipe) => {
        return sum + (Number(recipe.average_rating) || 0);
    }, 0);

    // Calculate average
    const avg = total / recipes.value.length;
    return avg.toFixed(1);
});

const fetchUser = async () => {
    try {
        const response = await axios.get("http://localhost:8000/api/user", {
            headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        user.value = response.data.user;
    } catch (error) {
        console.error("Error fetching user:", error);
    }
};

const fetchUserRecipes = async () => {
    loading.value = true;
    try {
        const response = await axios.get("http://localhost:8000/api/user/recipes", {
            headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        recipes.value = response.data.recipes || [];
    } catch (error) {
        console.error("Error fetching recipes:", error);
    } finally {
        loading.value = false;
    }
};

const logout = () => {
    localStorage.removeItem("token");
    localStorage.removeItem("user_id");
    localStorage.removeItem("user_name");
    // Emit event to update navbar immediately (optional, if using event bus)
    // window.dispatchEvent(new CustomEvent('auth-change')); 
    router.push("/");
};

const editRecipe = (id) => {
    const recipe = recipes.value.find(r => r.id === id);
    if (!recipe) return;

    const created = new Date(recipe.created_at).getTime();
    const now = new Date().getTime();
    const diff = (now - created) / 1000 / 60; // minutes

    if (diff > 5) {
        Swal.fire({
            title: 'Edit Limit Reached',
            text: 'Recipes can only be edited within 5 minutes of creation.',
            icon: 'info',
            confirmButtonColor: '#3085d6'
        });
        return;
    }

    router.push(`/edit-recipe/${id}`);
};

const confirmDelete = (id) => {
    Swal.fire({
        title: 'Delete this recipe?',
        text: "This action cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                await axios.delete(`http://localhost:8000/api/recipes/${id}`, {
                    headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
                });
                recipes.value = recipes.value.filter(r => r.id !== id);
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Your recipe has been removed.',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            } catch (error) {
                Swal.fire('Error', 'Failed to delete recipe.', 'error');
            }
        }
    });
};

onMounted(() => {
    fetchUser();
    fetchUserRecipes();
});
</script>