import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/Login.vue';
import Register from '../views/Register.vue';
import Beranda from '../views/Beranda.vue';
import DetailResep from '../views/DetailResep.vue';
import Profil from '../views/Profil.vue';
import CreateRecipe from '../views/CreateRecipe.vue';


const routes = [
  { path: '/', component: Login },
  { path: '/register', component: Register },
  { path: '/beranda', component: Beranda, meta: { requiresAuth: true } },
  { path: '/recipe/:id', name: 'DetailResep' ,component: DetailResep},
  { path: '/profile', component: Profil, meta: { requiresAuth: true } },
  { path: '/create-recipe', component: CreateRecipe},
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
    const isAuthenticated = !!localStorage.getItem("token");
  
    if (to.meta.requiresAuth && !isAuthenticated) {
      next("/");
    } else {
      next();
    }
});

export default router;