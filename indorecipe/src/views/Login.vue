<template>
  <div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="w-full max-w-md">
      
      <!-- Logo & Header -->
      <div class="text-center mb-8">
        <router-link to="/" class="inline-flex flex-col items-center gap-3 group mb-6">
          <div class="w-16 h-16 bg-primary-500 rounded-full flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow">
            <svg class="w-9 h-9 text-white" fill="currentColor" viewBox="0 0 24 24">
              <path d="M8.1 13.34l2.83-2.83L3.91 3.5c-1.56 1.56-1.56 4.09 0 5.66l4.19 4.18zm6.78-1.81c1.53.71 3.68.21 5.27-1.38 1.91-1.91 2.28-4.65.81-6.12-1.46-1.46-4.2-1.1-6.12.81-1.59 1.59-2.09 3.74-1.38 5.27L3.7 19.87l1.41 1.41L12 14.41l6.88 6.88 1.41-1.41L13.41 13l1.47-1.47z"/>
            </svg>
          </div>
          <span class="font-sans font-bold text-2xl text-gray-900">
            Recipe<span class="text-primary-500">Indo</span>
          </span>
        </router-link>
        
        <h1 class="font-sans font-bold text-3xl text-gray-900 mb-2">Welcome Back</h1>
        <p class="font-body text-gray-600">
          Sign in to your account to continue
        </p>
      </div>

      <!-- Login Card -->
      <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        
        <!-- Error Alert -->
        <div v-if="errorMessage" class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
            </svg>
            <p class="font-body text-sm text-red-800">{{ errorMessage }}</p>
          </div>
        </div>

        <!-- Form -->
        <form @submit.prevent="login" class="space-y-5">
          
          <!-- Username Field -->
          <div>
            <label for="username" class="block font-sans font-medium text-gray-900 text-sm mb-2">
              Username
            </label>
            <input 
              id="username"
              v-model="username"
              type="text"
              required
              placeholder="Enter your username"
              class="w-full px-4 py-3 font-body text-gray-900 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all placeholder:text-gray-400"
            />
          </div>

          <!-- Password Field -->
          <div>
            <label for="password" class="block font-sans font-medium text-gray-900 text-sm mb-2">
              Password
            </label>
            <div class="relative">
                <input 
                  id="password"
                  v-model="password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  placeholder="••••••••"
                  class="w-full px-4 py-3 font-body text-gray-900 bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all placeholder:text-gray-400 pr-10"
                />
                <button 
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none"
                >
                  <Eye v-if="!showPassword" class="h-5 w-5" />
                  <EyeOff v-else class="h-5 w-5" />
                </button>
            </div>
          </div>

          <!-- Submit Button -->
          <button 
            type="submit"
            :disabled="isLoading"
            class="w-full bg-primary-500 hover:bg-primary-600 text-white font-sans font-semibold py-3.5 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-sm hover:shadow-md flex items-center justify-center gap-2"
          >
            <svg v-if="isLoading" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>{{ isLoading ? 'Signing in...' : 'Sign In' }}</span>
          </button>

        </form>
      </div>

      <!-- Register Link -->
      <p class="mt-6 text-center font-body text-sm text-gray-600">
        Don't have an account?
        <router-link to="/register" class="text-primary-500 hover:text-primary-600 font-sans font-semibold">
          Sign up for free
        </router-link>
      </p>

    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';
import Swal from 'sweetalert2';
import { Eye, EyeOff } from 'lucide-vue-next';

const router = useRouter();
const username = ref("");
const password = ref("");
const errorMessage = ref("");
const isLoading = ref(false);
const showPassword = ref(false);

const login = async () => {
    isLoading.value = true;
    errorMessage.value = "";
    
    try {
        const response = await axios.post("http://localhost:8000/api/login", {
            username: username.value,
            password: password.value,
        });

        if (response.data.token) {
            localStorage.setItem("token", response.data.token);
            localStorage.setItem("user_id", response.data.user.id);
            // Fallback to username if name is null/undefined
            const userName = response.data.user.name || response.data.user.username;
            localStorage.setItem("user_name", userName);
            
            Swal.fire({
                icon: 'success',
                title: 'Welcome Back!',
                text: 'Login successful.',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
            
            router.push("/");
        } else {
            errorMessage.value = "Login failed. Please check your credentials.";
        }
    } catch (error) {
        if (error.response?.status === 401) {
            errorMessage.value = "Incorrect username or password.";
        } else {
            errorMessage.value = "An error occurred. Please try again later.";
        }
        console.error(error);
    } finally {
        isLoading.value = false;
    }
};
</script>
