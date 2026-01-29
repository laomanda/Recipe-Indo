<template>
  <div class="min-h-screen bg-white pb-32">
    <!-- Navbar Placeholder (if needed, otherwise rely on main layout) -->
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      
      <!-- Header -->
      <div class="mb-10 text-center">
          <h1 class="font-serif font-bold text-4xl text-gray-900 mb-3">Share Your Creation</h1>
          <p class="text-gray-500 font-sans text-sm tracking-wide uppercase font-semibold">Inspire others with your culinary art</p>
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
                     <p class="font-serif font-bold text-xl text-gray-700">Add Recipe Cover Photo</p>
                     <p class="text-sm text-gray-400 mt-1">Drag & drop or click to upload</p>
                </div>
             </div>

             <!-- Preview -->
             <div v-else class="absolute inset-0 w-full h-full">
                 <img :src="imagePreview" class="w-full h-full object-cover" />
                 <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors"></div>
                 <button type="button" @click.stop="removeImage" class="absolute top-4 right-4 bg-white/90 hover:bg-red-50 text-gray-600 hover:text-red-500 rounded-full p-3 shadow-lg transition-all transform hover:scale-105 backdrop-blur-sm">
                     <Trash2 class="w-5 h-5" />
                 </button>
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
                 <p class="text-sm text-gray-400 hidden sm:block">Unsaved changes</p>
                 <button 
                    type="submit" 
                    :disabled="isSubmitting" 
                    class="px-8 py-3 bg-gray-900 hover:bg-black text-white font-bold rounded-full shadow-xl shadow-gray-900/20 disabled:opacity-50 disabled:cursor-not-allowed transition-all transform hover:-translate-y-1 flex items-center gap-2"
                >
                    <span v-if="isSubmitting" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                    <Save v-else class="w-4 h-4" />
                    {{ isSubmitting ? 'Publishing...' : 'Publish Recipe' }}
                 </button>
            </div>
        </div>

      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import { Camera, Trash2, Plus, X, ChevronDown, Save } from 'lucide-vue-next';

const router = useRouter();
const fileInput = ref(null);
const isSubmitting = ref(false);
const categories = ref([]);

const recipe = reactive({
    title: "",
    description: "", // Added description field
    category_id: "",
    tips: "",
    energy: "",
    carbohydrate: "",
    protein: "",
    thumbnail: null,
});

// Dynamic Lists with initial empty item
const ingredientList = ref(['']);
const stepList = ref(['']);
const imagePreview = ref(null);

onMounted(async () => {
    try {
        const response = await axios.get('http://127.0.0.1:8000/api/categories');
        categories.value = response.data;
    } catch (error) {
        console.error("Failed to load categories:", error);
    }
});

const addIngredient = () => ingredientList.value.push('');
const removeIngredient = (index) => ingredientList.value.splice(index, 1);

const addStep = () => stepList.value.push('');
const removeStep = (index) => stepList.value.splice(index, 1);

const handleFileUpload = (event) => {
    const file = event.target.files[0];
    validateAndSetImage(file);
};

const handleDrop = (event) => {
    const file = event.dataTransfer.files[0];
    validateAndSetImage(file);
};

const validateAndSetImage = (file) => {
    if (!file) return;
    
    if (!file.type.match('image.*')) {
        Swal.fire('Error', 'Please upload an image file (JPG, PNG, WEBP)', 'error');
        return;
    }
    
    recipe.thumbnail = file;
    // Create preview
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
    // Filter empty values
    const validIngredients = ingredientList.value.filter(i => i.trim() !== '');
    const validSteps = stepList.value.filter(s => s.trim() !== '');

    if (!recipe.title || !recipe.category_id || validIngredients.length === 0 || validSteps.length === 0 || !recipe.thumbnail) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Details',
            text: 'Please complete the title, category, photo, and at least one ingredient and instruction step.',
            confirmButtonColor: '#111827'
        });
        return;
    }

    isSubmitting.value = true;

    try {
        const formData = new FormData();
        formData.append("title", recipe.title.trim());
        formData.append("description", recipe.description ? recipe.description.trim() : ""); // Include desc
        formData.append("category_id", recipe.category_id);
        formData.append("ingredients", validIngredients.join('\n'));
        formData.append("method", validSteps.join('\n'));
        formData.append("tips", recipe.tips ? recipe.tips.trim() : "");
        formData.append("energy", recipe.energy || "0");
        formData.append("carbohydrate", recipe.carbohydrate || "0");
        formData.append("protein", recipe.protein || "0");
        formData.append("thumbnail", recipe.thumbnail);

        const token = localStorage.getItem("token");
        
        await axios.post("http://127.0.0.1:8000/api/recipes", formData, {
            headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "multipart/form-data",
            },
        });

        await Swal.fire({
            title: 'Published!',
            text: 'Your culinary masterpiece is now live.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
        
        router.push("/");

    } catch (error) {
        console.error("Error submitting recipe:", error);
        if (error.response && error.response.status === 422) {
             const errors = error.response.data.errors;
             let errorMessage = 'Validation Error:\n';
             for (const key in errors) {
                 errorMessage += `${errors[key][0]}\n`;
             }
             Swal.fire('Validation Error', errorMessage, 'error');
        } else {
             Swal.fire('Error', 'Something went wrong. Please try again.', 'error');
        }
    } finally {
        isSubmitting.value = false;
    }
};
</script>