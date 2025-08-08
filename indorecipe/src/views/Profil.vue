<template>
  <div class="profile-container">
    <video autoplay loop muted class="background-video">
      <source src="../assets/putih.mp4" type="video/mp4" />
    </video>

    <div class="profile-content">
      <div class="profile-card">
        <img src="../assets/profile-default.jpg" alt="User Avatar" class="avatar" />
        <h2 class="username">Username: {{ user.username }}</h2>
        <div class="button-group">
          <button class="back-button" @click="goBack">Kembali</button>
          <button class="logout-button" @click="logout">Logout</button>
        </div>
        <div class="recipes-section" v-if="recipes.length">
          <h3 class="section-title">Resep yang Diposting</h3>
          <table class="recipes-table">
            <thead>
              <tr>
                <th>Nama Resep</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="recipe in recipes" :key="recipe.id">
                <td>{{ recipe.title }}</td>
                <td>{{ formatDate(recipe.created_at) }}</td>
                <td class="jaga-jarak">
                  <button class="view-button" @click="viewRecipe(recipe.id)">Lihat</button>
                  <button class="delete-button" @click="confirmDelete(recipe.id)">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <p v-else class="no-recipes">Belum ada resep yang diposting.</p>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      user: {},
      recipes: []
    };
  },
  mounted() {
    this.fetchUser();
    this.fetchUserRecipes();
  },
  methods: {
    async fetchUser() {
      try {
        const response = await axios.get("/api/user", {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        this.user = response.data.user;
      } catch (error) {
        console.error("Gagal mengambil data user", error);
      }
    },
    async fetchUserRecipes() {
      try {
        const response = await axios.get("/api/user/recipes", {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        this.recipes = response.data.recipes;
      } catch (error) {
        console.error("Gagal mengambil data resep", error);
      }
    },
    formatDate(dateString) {
      const options = { year: 'numeric', month: 'long', day: 'numeric' };
      return new Date(dateString).toLocaleDateString('id-ID', options);
    },
    logout() {
      localStorage.removeItem("token");
      this.$router.push("/");
    },
    goBack() {
      this.$router.push("/beranda");
    },
    viewRecipe(recipeId) {
      this.$router.push(`/recipe/${recipeId}`);
    },
    confirmDelete(recipeId) {
      Swal.fire({
        title: "Apakah Anda yakin?",
        text: "Resep ini akan dihapus secara permanen!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#e74c3c",
        cancelButtonColor: "#5CB338",
        confirmButtonText: "Ya, hapus!",
        cancelButtonText: "Batal"
      }).then(async (result) => {
        if (result.isConfirmed) {
          await this.deleteRecipe(recipeId);
        }
      });
    },
    async deleteRecipe(recipeId) {
      try {
        await axios.delete(`/api/recipes/${recipeId}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        this.recipes = this.recipes.filter(recipe => recipe.id !== recipeId);
        Swal.fire("Dihapus!", "Resep telah dihapus.", "success");
      } catch (error) {
        Swal.fire("Error!", "Gagal menghapus resep.", "error");
      }
    }
  }
};
</script>

<style scoped>
.profile-container {
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
  position: relative;
  overflow: hidden;
  font-weight: 500;
  font-family: "Poppins", sans-serif;
}

.profile-content {
  text-align: center;
  width: 90%;
  max-width: 800px;
  backdrop-filter: blur(10px);
}

.background-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -1;
  filter: brightness(0.7);
}

.profile-card {
  background: #f7f7f71d;
  padding: 25px;
  border-radius: 15px;
  text-align: center;
  margin-bottom: 20px;
}

.avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  border: 3px solid #3498db;
}

.button-group {
  display: flex;
  justify-content: center;
  gap: 15px;
}

button {
  padding: 10px 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  width: 95px;
}

.back-button {
  background: #2ecc71;
  color: white;
  font-family: "Poppins", sans-serif;
  transition: all 0.2s ease;
}

.back-button:hover {
  background: #27ae60;
}

.logout-button {
  background: #e74c3c;
  color: white;
  font-family: "Poppins", sans-serif;
  transition: all 0.2s ease;
}

.logout-button:hover {
  background: #c0392b;
}

.recipes-section {
  margin-top: 30px;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  color: #000000;
}

.section-title {
  margin-bottom: 5px;
  font-size: 18px;
  font-weight: bold;
}

.recipes-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

.jaga-jarak {
  align-items: center;
  justify-content: center;
  display: flex;
}

.view-button {
  font-family: "Poppins", sans-serif;
  font-weight: 400;
  background-color: #E9762B;
  transition: all 0.2s ease;
  margin-right: 5px;
  padding: 6px;
  margin-top: 10px;
}

.view-button:hover {
  background-color: #EB5B00;
}

.delete-button {
  font-family: "Poppins", sans-serif;
  font-weight: 400;
  background-color: #C62300;
  transition: all 0.2s ease;
  padding: 6px;
  margin-top: 10px;
}

.delete-button:hover {
  background-color: #A31D1D;
}
</style>