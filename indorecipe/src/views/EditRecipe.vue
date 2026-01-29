<template>
  <div class="min-h-screen bg-white pb-32">
    <!-- Navbar Placeholder (if needed, otherwise rely on main layout) -->
    
    <div v-if="loading" class="h-screen flex items-center justify-center bg-white z-50 relative">
      <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-primary-500"></div>
    </div>

    <div v-else class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      
      <!-- Header -->
      <div class="mb-10 text-center relative">
          <h1 class="font-serif font-bold text-4xl text-gray-900 mb-3">Edit Your Masterpiece</h1>
          
           <!-- Timer Badge -->
           <div class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-50 text-yellow-700 rounded-full border border-yellow-100 shadow-sm mt-2">
                <Clock class="w-4 h-4 animate-pulse" />
                <span class="text-sm font-bold font-mono">{{ timeLeft }} remaining</span>
           </div>
      </div>

      <form @submit.prevent="submitRecipe" class="space-y-12">
          
        <!-- 1. Cover Image (Hero Upload) -->
        <div class="group relative w-full aspect-video md:aspect-[21/9] bg-gray-50 rounded-[2rem] border-2 border-dashed border-gray-200 hover:border-primary-400 hover:bg-primary-50 transition-all cursor-pointer overflow-hidden flex flex-col items-center justify-center text-center"
             @click="$refs.fileInput.click()"
             @dragover.prevent
             @drop.prevent="handleDrop"
        >
             <div v-if="!imagePreview" class="space-y-4 p-8">
                <div class="w-20 h-20 bg-white rounded-full mx-auto flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform duration-300">
                    <Camera class="w-8 h-8 text-gray-400 group-hover:text-primary-500" />
                </div>
                <div>
                     <p class="font-serif font-bold text-xl text-gray-700">Change Cover Photo</p>
                     <p class="text-sm text-gray-400 mt-1">Drag & drop or click to upload</p>
                </div>
             </div>

             <!-- Preview -->
             <div v-else class="absolute inset-0 w-full h-full">
                 <img :src="getImageUrl(imagePreview)" class="w-full h-full object-cover" />
                 <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                 <button type="button" @click.stop="removeImage" class="absolute top-4 right-4 bg-white/90 hover:bg-red-50 text-gray-600 hover:text-red-500 rounded-full p-3 shadow-lg transition-all transform hover:scale-105 backdrop-blur-sm">
                     <Trash2 class="w-5 h-5" />
                 </button>
                 
                 <!-- Label overlay -->
                 <div class="absolute bottom-4 left-4 px-4 py-2 bg-black/50 backdrop-blur-md rounded-lg text-white text-xs font-bold uppercase tracking-wider">
                    Current Cover
                 </div>
             </div>
             
             <input ref="fileInput" type="file" class="hidden" @change="handleFileUpload" accept="image/*" />
        </div>

        <!-- 2. Recipe Details (Title & Desc) -->
        <div class="space-y-8 max-w-2xl mx-auto">
             <!-- Title -->
             <div class="relative">
                 <input 
                    type="text" 
                    v-model="recipe.title" 
                    placeholder="Recipe Title" 
                    class="w-full text-4xl md:text-5xl font-serif font-bold text-gray-900 placeholder-gray-300 border-b-2 border-transparent focus:border-gray-200 focus:outline-none py-4 bg-transparent text-center transition-colors"
                >
             </div>

             <!-- Description/Tips acting as intro -->
             <div class="relative">
                 <textarea 
                    v-model="recipe.description" 
                    rows="3" 
                    placeholder="Tell the story behind this recipe... (Description)" 
                    class="w-full text-lg font-body text-gray-600 placeholder-gray-300 border-none focus:ring-0 resize-none bg-transparent text-center leading-relaxed"
                ></textarea>
             </div>

             <!-- Meta: Category, Time, Yield -->
             <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 rounded-2xl p-6">
                 <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Category</label>
                     <div class="relative">
                        <select v-model="recipe.category_id" class="block w-full appearance-none bg-white rounded-xl border border-gray-200 hover:border-primary-300 px-4 py-3 pr-8 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-all font-sans font-medium text-gray-700">
                             <option value="" disabled>Select Category</option>
                             <option v-for="category in categories" :key="category.id" :value="category.id">
                                 {{ category.name }}
                             </option>
                        </select>
                        <ChevronDown class="absolute right-3 top-3.5 w-5 h-5 text-gray-400 pointer-events-none" />
                     </div>
                 </div>
                 
                 <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Chef's Secret Tip</label>
                    <input 
                        type="text" 
                        v-model="recipe.tips" 
                        placeholder="e.g. Use cold butter for flaky crust" 
                        class="block w-full bg-white rounded-xl border border-gray-200 hover:border-primary-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-all font-body text-gray-700"
                    >
                 </div>
             </div>
        </div>

        <!-- 3. Ingredients & Method (Split Layout) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 pt-8 border-t border-gray-100">
             
             <!-- Sidebar: Ingredients -->
             <div class="lg:col-span-4 space-y-6">
                 <div class="flex items-center justify-between">
                     <h3 class="font-serif font-bold text-2xl text-gray-900">Ingredients</h3>
                     <span class="text-xs font-bold bg-gray-100 text-gray-500 px-2 py-1 rounded-md">{{ ingredientList.length }} items</span>
                 </div>

                 <div class="space-y-3">
                     <div 
                        v-for="(item, index) in ingredientList" 
                        :key="index" 
                        class="group flex items-center gap-2"
                    >
                         <div class="w-1.5 h-1.5 rounded-full bg-primary-300 shrink-0"></div>
                         <input 
                            type="text" 
                            v-model="ingredientList[index]" 
                            @keydown.enter.prevent="addIngredient" 
                            placeholder="Add ingredient..."
                            class="flex-1 bg-transparent border-b border-gray-100 focus:border-primary-500 px-0 py-2 focus:ring-0 font-body text-gray-700 placeholder-gray-300 transition-colors"
                        >
                         <button 
                            type="button" 
                            @click="removeIngredient(index)" 
                            class="opacity-0 group-hover:opacity-100 text-gray-300 hover:text-red-500 transition-opacity p-1"
                        >
                             <X class="w-4 h-4" />
                         </button>
                     </div>
                 </div>
                 
                 <button 
                    type="button" 
                    @click="addIngredient" 
                    class="flex items-center gap-2 text-primary-600 hover:text-primary-700 font-bold text-sm mt-2 group"
                >
                    <div class="w-6 h-6 rounded-full bg-primary-50 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <Plus class="w-4 h-4" />
                    </div>
                    Add Ingredient
                 </button>
             </div>

             <!-- Main: Method -->
             <div class="lg:col-span-8 space-y-6">
                  <div class="flex items-center justify-between">
                     <h3 class="font-serif font-bold text-2xl text-gray-900">Instructions</h3>
                     <span class="text-xs font-bold bg-gray-100 text-gray-500 px-2 py-1 rounded-md">{{ stepList.length }} steps</span>
                 </div>

                 <div class="space-y-6">
                     <div 
                        v-for="(step, index) in stepList" 
                        :key="index" 
                        class="flex gap-4 group"
                    >
                         <div class="shrink-0 w-8 h-8 rounded-full bg-gray-900 text-white flex items-center justify-center font-serif font-bold text-sm mt-1 shadow-md">
                             {{ index + 1 }}
                         </div>
                         <textarea 
                            v-model="stepList[index]" 
                            rows="2" 
                            placeholder="Describe the process..." 
                            class="flex-1 bg-gray-50 hover:bg-white focus:bg-white rounded-xl border border-transparent hover:border-gray-200 focus:border-primary-500 p-4 focus:ring-2 focus:ring-primary-500/20 resize-none transition-all font-body text-gray-700 leading-relaxed"
                        ></textarea>
                         <button 
                            type="button" 
                            @click="removeStep(index)" 
                            class="self-start mt-3 opacity-0 group-hover:opacity-100 text-gray-300 hover:text-red-500 transition-opacity p-1"
                        >
                             <Trash2 class="w-5 h-5" />
                         </button>
                     </div>
                 </div>

                 <button 
                    type="button" 
                    @click="addStep" 
                    class="w-full py-4 border-2 border-dashed border-gray-200 rounded-xl text-gray-400 hover:border-primary-300 hover:text-primary-600 hover:bg-primary-50 font-bold flex items-center justify-center gap-2 transition-all"
                >
                    <Plus class="w-5 h-5" />
                    Add New Step
                 </button>
             </div>
        </div>

        <!-- 4. Nutrition (Optional) -->
        <div class="max-w-2xl mx-auto pt-12 border-t border-gray-100">
            <h4 class="text-center font-serif font-bold text-xl text-gray-900 mb-6">Nutrition Facts <span class="text-gray-400 font-normal text-base">(per serving)</span></h4>
            <div class="grid grid-cols-3 gap-6">
                 <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center hover:shadow-md transition-shadow">
                     <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Calories</label>
                     <div class="flex items-baseline justify-center gap-1">
                        <input type="number" v-model="recipe.energy" class="w-20 text-center font-serif font-bold text-xl text-gray-900 border-none focus:ring-0 p-0 placeholder-gray-200" placeholder="0">
                        <span class="text-xs text-gray-400 font-bold">kcal</span>
                     </div>
                 </div>
                 <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center hover:shadow-md transition-shadow">
                     <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Protein</label>
                     <div class="flex items-baseline justify-center gap-1">
                        <input type="number" v-model="recipe.protein" class="w-20 text-center font-serif font-bold text-xl text-gray-900 border-none focus:ring-0 p-0 placeholder-gray-200" placeholder="0">
                        <span class="text-xs text-gray-400 font-bold">g</span>
                     </div>
                 </div>
                  <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center hover:shadow-md transition-shadow">
                     <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Carbs</label>
                     <div class="flex items-baseline justify-center gap-1">
                        <input type="number" v-model="recipe.carbohydrate" class="w-20 text-center font-serif font-bold text-xl text-gray-900 border-none focus:ring-0 p-0 placeholder-gray-200" placeholder="0">
                        <span class="text-xs text-gray-400 font-bold">g</span>
                     </div>
                 </div>
            </div>
        </div>

        <!-- Submit Action -->
        <div class="fixed bottom-0 left-0 right-0 p-4 bg-white/80 backdrop-blur-md border-t border-gray-200 z-40 flex justify-center">
            <div class="max-w-4xl w-full flex justify-between items-center px-4">
                 <p class="text-sm text-gray-400 hidden sm:block">Update in progress mode</p>
                 <button 
                    type="submit" 
                    :disabled="isSubmitting" 
                    class="px-8 py-3 bg-gray-900 hover:bg-black text-white font-bold rounded-full shadow-xl shadow-gray-900/20 disabled:opacity-50 disabled:cursor-not-allowed transition-all transform hover:-translate-y-1 flex items-center gap-2"
                >
                    <span v-if="isSubmitting" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                    <Save v-else class="w-4 h-4" />
                    {{ isSubmitting ? 'Updating...' : 'Save Changes' }}
                 </button>
            </div>
        </div>

      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import { useRouter, useRoute } from 'vue-router';
import Swal from 'sweetalert2';
import { Camera, Trash2, Plus, X, ChevronDown, Save, Clock } from 'lucide-vue-next';

const router = useRouter();
const route = useRoute();
const fileInput = ref(null);
const isSubmitting = ref(false);
const loading = ref(true);
const categories = ref([]);
const timeLeft = ref('');
let timerInterval = null;

const recipe = reactive({
    id: null,
    title: "",
    description: "",
    category_id: "",
    tips: "",
    energy: "",
    carbohydrate: "",
    protein: "",
    thumbnail: null,
    created_at: null,
});

// Dynamic Lists
const ingredientList = ref(['']);
const stepList = ref(['']);
const imagePreview = ref(null);

onMounted(async () => {
    try {
        const catRes = await axios.get('http://127.0.0.1:8000/api/categories');
        categories.value = catRes.data;
        await fetchRecipeData();
        startTimer();
    } catch (error) {
        console.error("Failed to load data:", error);
    }
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
});

const getImageUrl = (image) => {
    if (!image) return '';
    // If it's a data URL (base64 preview), return as is
    if (image.startsWith('data:')) return image;
    // If it's a URL (http), return as is
    if (image.startsWith('http')) return image;
    // Otherwise assume storage path
    return `http://127.0.0.1:8000/storage/${image}`;
};

const fetchRecipeData = async () => {
    loading.value = true;
    try {
       const id = route.params.id;
       const response = await axios.get(`http://127.0.0.1:8000/api/recipes/${id}`);
       const data = response.data;
       
       Object.assign(recipe, {
           id: data.id,
           title: data.title,
           description: data.description,
           category_id: data.category_id,
           tips: data.tips,
           energy: data.energy,
           carbohydrate: data.carbohydrate,
           protein: data.protein,
           created_at: data.created_at,
           thumbnail: null // Don't carry over old image object
       });
       
       // Handle ingredients and steps
       ingredientList.value = Array.isArray(data.ingredients) ? data.ingredients : (data.ingredients?.split(/\r?\n/) || ['']);
       stepList.value = Array.isArray(data.method) ? data.method : (data.method?.split(/\r?\n/) || ['']);

       if (data.thumbnail || data.thumbnail_url) {
           imagePreview.value = data.thumbnail_url || data.thumbnail;
       }

    } catch (error) {
       console.error(error);
       Swal.fire('Error', 'Failed to load recipe', 'error');
       router.push('/profile');
    } finally {
        loading.value = false;
    }
};

const startTimer = () => {
    timerInterval = setInterval(() => {
        if (!recipe.created_at) return;
        const created = new Date(recipe.created_at).getTime();
        const now = new Date().getTime();
        const diff = now - created;
        const fiveMinutes = 5 * 60 * 1000;
        const remaining = fiveMinutes - diff;

        if (remaining <= 0) {
            timeLeft.value = "Expired";
            clearInterval(timerInterval);
            if(!isSubmitting.value) { // Don't kick if currently saving
                Swal.fire({
                    title: 'Time Limit Reached',
                    text: 'The 5-minute editing window has passed.',
                    icon: 'warning',
                    confirmButtonText: 'Back to Profile'
                }).then(() => router.push('/profile'));
            }
        } else {
            const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((remaining % (1000 * 60)) / 1000);
            timeLeft.value = `${minutes}m ${seconds}s`;
        }
    }, 1000);
};

const addIngredient = () => ingredientList.value.push('');
const removeIngredient = (index) => ingredientList.value.splice(index, 1);
const addStep = () => stepList.value.push('');
const removeStep = (index) => stepList.value.splice(index, 1);

const handleFileUpload = (event) => {
    validateAndSetImage(event.target.files[0]);
};
const handleDrop = (event) => {
    validateAndSetImage(event.dataTransfer.files[0]);
};
const validateAndSetImage = (file) => {
    if (!file || !file.type.match('image.*')) return;
    recipe.thumbnail = file;
    const reader = new FileReader();
    reader.onload = (e) => imagePreview.value = e.target.result;
    reader.readAsDataURL(file);
};
const removeImage = () => {
    recipe.thumbnail = null;
    imagePreview.value = null;
    if(fileInput.value) fileInput.value.value = '';
};

const submitRecipe = async () => {
    const validIngredients = ingredientList.value.filter(i => i.trim() !== '');
    const validSteps = stepList.value.filter(s => s.trim() !== '');

    if (!recipe.title || !recipe.category_id || validIngredients.length === 0 || validSteps.length === 0) {
        Swal.fire('Incomplete', 'Please fill in title, category, and at least one ingredient/step.', 'warning');
        return;
    }

    isSubmitting.value = true;
    try {
        const formData = new FormData();
        formData.append("_method", "PUT"); // Important for Laravel PUT with files
        formData.append("title", recipe.title.trim());
        formData.append("description", recipe.description ? recipe.description.trim() : "");
        formData.append("category_id", recipe.category_id);
        formData.append("ingredients", validIngredients.join('\n'));
        formData.append("method", validSteps.join('\n'));
        formData.append("tips", recipe.tips ? recipe.tips.trim() : "");
        formData.append("energy", recipe.energy || "0");
        formData.append("carbohydrate", recipe.carbohydrate || "0");
        formData.append("protein", recipe.protein || "0");
        
        if (recipe.thumbnail instanceof File) {
             formData.append("thumbnail", recipe.thumbnail);
        }

        const token = localStorage.getItem("token");
        await axios.post(`http://127.0.0.1:8000/api/recipes/${recipe.id}`, formData, {
            headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "multipart/form-data",
            },
        });

        await Swal.fire({
            title: 'Updated!',
            text: 'Recipe updated successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
        
        router.push("/profile");

    } catch (error) {
        console.error("Error updating:", error);
         if (error.response?.data?.error_code === 'EDIT_WINDOW_EXPIRED') {
             Swal.fire('Expired', 'Editing window passed.', 'error').then(() => router.push('/profile'));
         } else {
             Swal.fire('Error', 'Update failed. Please try again.', 'error');
         }
    } finally {
        isSubmitting.value = false;
    }
};
</script>
