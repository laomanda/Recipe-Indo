<template>
  <nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between items-center h-20">
        
        <!-- Logo -->
        <router-link to="/" class="flex items-center gap-3 group">
          <div class="w-12 h-12 bg-primary-500 rounded-full flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
              <path d="M8.1 13.34l2.83-2.83L3.91 3.5c-1.56 1.56-1.56 4.09 0 5.66l4.19 4.18zm6.78-1.81c1.53.71 3.68.21 5.27-1.38 1.91-1.91 2.28-4.65.81-6.12-1.46-1.46-4.2-1.1-6.12.81-1.59 1.59-2.09 3.74-1.38 5.27L3.7 19.87l1.41 1.41L12 14.41l6.88 6.88 1.41-1.41L13.41 13l1.47-1.47z"/>
            </svg>
          </div>
          <span class="font-sans font-bold text-2xl text-gray-900 tracking-tight">
            Recipe<span class="text-primary-500">Indo</span>
          </span>
        </router-link>

        <!-- Desktop Navigation -->
        <div class="hidden md:flex items-center gap-8">
          <router-link 
            to="/" 
            class="font-sans font-medium text-gray-700 hover:text-primary-500 transition-colors text-sm"
          >
            Home
          </router-link>

          <!-- User Menu -->
          <div v-if="isLoggedIn" class="flex items-center gap-4">
            <!-- Profile Dropdown -->
            <div class="relative">
              <button 
                @click="showDropdown = !showDropdown"
                class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors"
              >
                <div class="w-9 h-9 rounded-full bg-primary-100 flex items-center justify-center">
                  <span class="text-primary-600 font-sans font-semibold text-sm">
                    {{ userName?.charAt(0)?.toUpperCase() || 'U' }}
                  </span>
                </div>
                <span class="font-sans font-medium text-gray-700 text-sm">{{ userName }}</span>
                <svg class="w-4 h-4 text-gray-500" :class="{ 'rotate-180': showDropdown }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div 
                v-if="showDropdown"
                class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2"
              >
                <router-link 
                  to="/profile" 
                  @click="showDropdown = false"
                  class="block px-4 py-2.5 text-sm font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                >
                  My Profile
                </router-link>
                <router-link 
                  to="/create-recipe" 
                  @click="showDropdown = false"
                  class="block px-4 py-2.5 text-sm font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                >
                  New Recipe
                </router-link>
                <div class="border-t border-gray-100 my-2"></div>
                <button 
                  @click="logout" 
                  class="w-full text-left px-4 py-2.5 text-sm font-sans font-medium text-red-600 hover:bg-red-50 transition-colors"
                >
                  Logout
                </button>
              </div>
            </div>
          </div>

          <!-- Auth Buttons (Not Logged In) -->
          <div v-else class="flex items-center gap-3">
            <router-link 
              to="/login"
              class="px-5 py-2.5 font-sans font-medium text-gray-700 hover:text-primary-500 transition-colors text-sm"
            >
              Login
            </router-link>
            <router-link 
              to="/register"
              class="px-5 py-2.5 bg-primary-500 text-white font-sans font-semibold rounded-lg hover:bg-primary-600 transition-colors text-sm shadow-sm hover:shadow-md"
            >
              Sign Up
            </router-link>
          </div>
        </div>

        <!-- Mobile Menu Button -->
        <button 
          @click="showMobileMenu = !showMobileMenu"
          class="md:hidden p-2 rounded-lg hover:bg-gray-50 transition-colors"
        >
          <svg class="w-6 h-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path v-if="!showMobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div 
      v-if="showMobileMenu"
      class="md:hidden border-t border-gray-100 bg-white"
    >
      <div class="px-4 py-4 space-y-3">
        <router-link 
          to="/" 
          @click="showMobileMenu = false"
          class="block px-4 py-3 font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-colors"
        >
          Home
        </router-link>

        <div v-if="isLoggedIn" class="space-y-3">
          <div class="px-4 py-2 border-t border-gray-100">
            <p class="text-xs font-sans font-semibold text-gray-500 uppercase tracking-wide mb-2">Account</p>
            <div class="flex items-center gap-2 mb-3">
              <div class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center">
                <span class="text-primary-600 font-sans font-semibold">
                  {{ userName?.charAt(0)?.toUpperCase() || 'U' }}
                </span>
              </div>
              <span class="font-sans font-medium text-gray-900">{{ userName }}</span>
            </div>
          </div>
          
          <router-link 
            to="/profile" 
            @click="showMobileMenu = false"
            class="block px-4 py-3 font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-colors"
          >
            My Profile
          </router-link>
          <router-link 
            to="/create-recipe" 
            @click="showMobileMenu = false"
            class="block px-4 py-3 font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-colors"
          >
            New Recipe
          </router-link>
          <button 
            @click="logout" 
            class="w-full text-left px-4 py-3 font-sans font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          >
            Logout
          </button>
        </div>

        <div v-else class="space-y-3 pt-2">
          <router-link 
            to="/login"
            @click="showMobileMenu = false"
            class="block px-4 py-3 font-sans font-medium text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition-colors text-center"
          >
            Login
          </router-link>
          <router-link 
            to="/register"
            @click="showMobileMenu = false"
            class="block px-4 py-3 bg-primary-500 text-white font-sans font-semibold rounded-lg hover:bg-primary-600 transition-colors text-center shadow-sm"
          >
            Sign Up
          </router-link>
        </div>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import Swal from 'sweetalert2';

const router = useRouter();
const route = useRoute();
const isLoggedIn = ref(false);
const userName = ref('');
const showDropdown = ref(false);
const showMobileMenu = ref(false);

const checkAuth = () => {
    const token = localStorage.getItem('token');
    const name = localStorage.getItem('user_name');
    isLoggedIn.value = !!token;
    userName.value = name || '';
};

// Watch for route changes to update auth state
watch(() => route.path, () => {
    checkAuth();
});

const logout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user_id');
    localStorage.removeItem('user_name');
    isLoggedIn.value = false;
    showDropdown.value = false;
    showMobileMenu.value = false;
    
    Swal.fire({
        icon: 'success',
        title: 'Logged Out',
        text: 'You have been logged out successfully.',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
    
    router.push('/');
};

onMounted(() => {
    checkAuth();
});
</script>
