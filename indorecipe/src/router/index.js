import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/Login.vue';
import Register from '../views/Register.vue';
import Beranda from '../views/Beranda.vue';
import DetailResep from '../views/DetailResep.vue';
import EditRecipe from '../views/EditRecipe.vue';
import Profil from '../views/Profil.vue';
import PublicProfile from '../views/PublicProfile.vue';
import CreateRecipe from '../views/CreateRecipe.vue';

const routes = [
  { path: '/', component: Beranda }, // Public Home
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  { path: '/beranda', redirect: '/' }, // Redirect old path
  { path: '/recipe/:id', name: 'DetailResep', component: DetailResep }, // Public Detail
  { path: '/profile', component: Profil, meta: { requiresAuth: true } },
  { path: '/create-recipe', component: CreateRecipe, meta: { requiresAuth: true } },
  { path: '/edit-recipe/:id', component: EditRecipe, meta: { requiresAuth: true } },
  { path: '/user/:id', name: 'PublicProfile', component: PublicProfile }, // Public Profile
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