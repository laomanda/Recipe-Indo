<template>
  <div class="beranda-container">
    <!-- Navbar -->
    <nav class="navbar">
      <h1 class="logo">IndoRecipe</h1>
      <ul class="nav-links">
        <li><router-link to="/profile" class="nav-item">Profile</router-link></li>
        <li><router-link to="/create-recipe" class="nav-item">Create Recipe</router-link></li>
        <li><a @click="logout" class="nav-item" href="#">Logout</a></li>
        <li><a @click="toggleSearch" class="nav-item" href="#">🔍 Cari</a></li>
      </ul>
    </nav>

    <!-- Search Popup -->
    <div v-if="searchActive" class="search-popup">
      <div class="search-box">
        <input v-model="searchQuery" type="text" placeholder="Cari berdasarkan kategori..." />
        <button @click="toggleSearch" class="close-btn">✖</button>
        <button @click="searchRecipes" class="search-btn">Cari</button>
      </div>
    </div>

    <!-- Recipe List -->
    <div class="recipe-list" v-if="recipes.length">
      <div v-for="recipe in recipes" :key="recipe.id" class="recipe-card">
        <router-link :to="'/recipe/' + recipe.id">
          <img :src="getImageUrl(recipe.thumbnail)" alt="recipe image" class="recipe-image" />
          <h3>{{ recipe.title }}</h3>
        </router-link>
      </div>
    </div>
    <p v-else class="no-recipes">Tidak ada resep tersedia.</p>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      recipes: [],
      searchQuery: "",
      searchActive: false,
    };
  },
  methods: {
    async fetchRecipes() {
      try {
        const response = await axios.get("http://127.0.0.1:8000/api/recipes");
        this.recipes = response.data.data || []; // Pastikan data diterima dengan benar
      } catch (error) {
        console.error("Error fetching recipes:", error);
      }
    },
    toggleSearch() {
      this.searchActive = !this.searchActive;
    },
    logout() {
      localStorage.removeItem("token");
      this.$router.push("/");
    },
      getImageUrl(image) {
      console.log("Gambar diterima:", image); // Debugging
      return image.startsWith("http") ? image : `http://127.0.0.1:8000/storage/${image}`;
    },
  },
  mounted() {
    this.fetchRecipes();
  },
};
</script>
  
  <style scoped>
  body {
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
  }
  
  /* Navbar */
  .navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px;
    background: #fff;
    border-bottom: 2px solid #ff6600;
  }
  .logo {
    font-size: 24px;
    font-weight: bold;
    color: #ff6600;
  }
  .nav-links {
    display: flex;
    gap: 15px;
    list-style: none;
  }
  .nav-item {
    text-decoration: none;
    color: #333;
    font-size: 16px;
    padding-bottom: 5px;
    transition: color 0.3s;
  }
  .nav-item:hover {
    color: #ff6600;
  }
  
  /* Search Popup */
  .search-popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .search-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .search-box input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }
  .close-btn {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #333;
    transition: 0.5s;
  }
  .close-btn:hover {
    color: #fff;
    background-color: black;
  }
  
  /* Recipe List */
  .recipe-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
  }
  .recipe-card {
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
  }
  .recipe-image {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 5px;
  }
  .actions {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    font-size: 18px;
  }
  .actions span {
    cursor: pointer;
    transition: color 0.3s;
  }
  .actions span:hover {
    color: #ff6600;
  }
  
  /* No Recipes */
  .no-recipes {
    text-align: center;
    font-size: 18px;
    color: #888;
    padding: 50px;
  }

  .recipe-card {
  background: white;
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
  text-align: center;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.recipe-card a {
    text-decoration: none;
    color: #333;
}

    .recipe-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    }

    .recipe-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    transition: transform 0.3s ease, filter 0.3s ease;
    }

    .recipe-card:hover .recipe-image {
    transform: scale(1.05);
    filter: brightness(0.9);
    }
  </style>