<template>
  <div class="detail-container">
    <div class="header">
      <button @click="$router.push('/beranda')" class="back-button">Kembali</button>
    </div>

    <div v-if="loading" class="loading">Memuat data...</div>
    <div v-else class="recipe-card">
      <img :src="getImageUrl(recipe.thumbnail)" alt="recipe image" class="recipe-image" />
      <h2 class="title">{{ recipe.title }}</h2>

      <div class="section">
        <h3>Bahan-bahan:</h3>
        <ul class="ingredients-list">
          <li v-for="(item, index) in formattedIngredients" :key="index">{{ item }}</li>
        </ul>
      </div>

      <div class="section">
        <h3>Cara Memasak:</h3>
        <p class="method">{{ recipe.method }}</p>
      </div>

      <div v-if="recipe.tips" class="section">
        <h3>Tips:</h3>
        <p class="tips">{{ recipe.tips }}</p>
      </div>
    </div>

    <div class="rating-container">
      <h3>Beri Rating:</h3>
      <div class="rating-input">
        <span v-for="star in 5" :key="star" class="star"
          :class="{ 'selected': star <= userRating || star <= hoverRating }"
          @click="giveRating(star)"
          @mouseover="hoverRating = star"
          @mouseleave="hoverRating = 0">★
        </span>
      </div>
      <p class="rating-text">Rata-rata Rating: <strong>{{ recipe.average_rating?.toFixed(1) || 0 }}/5</strong></p>
    </div>

    <div class="comment-section">
      <h3>Komentar</h3>
      <div v-if="recipe.comments.length === 0" class="no-comments">Belum ada komentar.</div>
      <div v-for="comment in recipe.comments" :key="comment.id" class="comment">
        <p><strong>{{ comment.user?.username || 'Anonim' }}</strong>: {{ comment.comment }}</p>
        <button v-if="comment.user_id === userId" @click="showDeleteModal(comment.id)" class="delete-button">Hapus</button>
      </div>
    </div>

    <div class="comment-input">
      <input v-model="newComment" placeholder="Tulis komentar..." class="input-field" />
      <button @click="postComment" class="send-button">Kirim</button>
    </div>

    <div v-if="showModal" class="modal-overlay" @click="closeModal">
      <div class="modal-content" @click.stop>
        <p class="modal-text">Apakah Anda yakin ingin menghapus komentar ini?</p>
        <div class="modal-actions">
          <button @click="closeModal" class="cancel-btn">Batal</button>
          <button @click="deleteComment" class="confirm-btn">Hapus</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      recipe: { ingredients: "", method: "", tips: "", comments: [] },
      newComment: "",
      userRating: 0,
      userId: null,
      hoverRating: 0,
      showModal: false,
      commentToDelete: null,
      loading: true,
    };
  },
  computed: {
    formattedIngredients() {
      return typeof this.recipe.ingredients === "string"
        ? this.recipe.ingredients.split(",").map(i => i.trim())
        : this.recipe.ingredients || [];
    }
  },
  methods: {
    getImageUrl(image) {
      if (!image) return "https://via.placeholder.com/150"; // Placeholder jika gambar kosong
      return `http://127.0.0.1:8000/storage/${image}`;
    },
    async fetchRecipe() {
      this.loading = true;
      try {
        const response = await axios.get(`http://127.0.0.1:8000/api/recipes/${this.$route.params.id}`);
        this.recipe = response.data;
        console.log(this.recipe.comments); // Debugging
      } catch (error) {
        console.error("Gagal mengambil data resep", error);
      } finally {
        this.loading = false;
      }
    },
    async fetchUser() {
      try {
        const storedUserId = localStorage.getItem("user_id");
        if (storedUserId) {
          this.userId = parseInt(storedUserId);
        }
      } catch (error) {
        console.error("Gagal mengambil user", error);
      }
    },
    async giveRating(star) {
      if (this.userRating === star) return; // Hindari rating ulang dengan angka yang sama
      this.userRating = star;
      try {
        await axios.post("http://127.0.0.1:8000/api/ratings", {
          recipe_id: this.recipe.id,
          rating: star
        }, { headers: { Authorization: `Bearer ${localStorage.getItem("token")}` } });
        this.fetchRecipe(); // Refresh data
      } catch (error) {
        console.error("Gagal memberi rating", error);
      }
    },

    async postComment() {
      if (!this.newComment.trim() || this.newComment.length < 5) {
        alert("Komentar harus lebih dari 5 karakter.");
        return;
      }
      try {
        await axios.post("http://127.0.0.1:8000/api/comments", {
          recipe_id: this.recipe.id,
          comment: this.newComment
        }, { headers: { Authorization: `Bearer ${localStorage.getItem("token")}` } });
        this.newComment = "";
        this.fetchRecipe();
      } catch (error) {
        console.error("Gagal mengirim komentar", error);
      }
    },

    showDeleteModal(commentId) {
      this.commentToDelete = commentId;
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
      this.commentToDelete = null;
    },
    async deleteComment() {
      try {
        await axios.delete(`http://127.0.0.1:8000/api/comments/${this.commentToDelete}`, {
          headers: { Authorization: `Bearer ${localStorage.getItem("token")}` }
        });
        this.closeModal();
        this.fetchRecipe();
      } catch (error) {
        console.error("Gagal menghapus komentar", error);
      }
    }
  },
  mounted() {
    this.fetchUser();
    this.fetchRecipe();
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
/* Body Font*/

body {
  font-family: "Poppins", cursive;
  padding: 0;
  margin: 0;
  box-sizing: border-box;
}

/* Button back */
.header {
  display: flex;
  justify-content: flex-start;
}

.back-button {
  background-color: #ff6600;
  color: #fff;
  font-family: "Poppins", cursive;
  font-weight: 800;
  width: 150px;
  border: none;
  margin-top: 5px;
  margin-left: 5px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 1em;
  transition: background-color 0.3s ease-in-out;
}

.back-button:hover {
  background-color: #E9762B;
}

/* Recipe-Card */
.recipe-card {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
  padding: 20px;
  max-width: 600px;
  margin: 20px auto;
  text-align: center;
}

.recipe-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 10px;
}

.title {
  font-size: 24px;
  font-weight: bold;
  color: #333;
  margin: 15px 0 10px;
}

.section {
  padding: 15px;
  margin-top: 15px;
  background-color: #f9f9f9;
  border-radius: 8px;
  text-align: left;
}

.section h3 {
  color: #2c3e50;
  margin-bottom: 8px;
}

.ingredients-list {
  list-style-type: disc;
  padding-left: 20px;
  color: #666;
  font-weight: 500;
}

.tips {
  font-style: italic;
  color: #27ae60;
  font-weight: 500;
}

.method {
  color: #333;
  line-height: 1.6;
}

/* Rat1ng */
.rating-container {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
  padding: 15px;
  text-align: center;
  margin-top: 20px;
}

.rating-input {
  display: flex;
  justify-content: center;
  gap: 16px;
  margin-bottom: 10px 0;
}

.star {
  font-size: 28px;
  cursor: pointer;
  color: #ccc;
  transition: color 0.3s ease-in-out, transform 0.2s ease-in-out;
}

.star.selected {
  color: #FFB433;
  transform: scale(1.2);
}

.star:hover {
  color: #FFB200;
  transform: scale(1.3);
}

.rating-text {
  font-size: 16px;
  color: #333;
  margin-top: 10px;
}

.success-text {
  color: #89AC46;
  font-weight: bold;
  margin-top: 5px;
}

/* Komentar */
.comment-section {
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
  padding: 15px;
  margin-top: 20px;
}

h3 {
  font-size: 18px;
  font-weight: 700;
  color: #333;
  margin-bottom: 10px;
}

.no-comments {
  text-align: center;
  color: #888;
  font-style: italic;
  margin-bottom: 10px;
}

.comment {
  display: flex;
  align-items: flex-start;
  background-color: #f9f9f9;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 10px;
  position: relative;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.comment strong {
  color: #2c3e50;
}

.comment p {
  margin: 0;
  font-size: 14px;
  color: #444;
  line-height: 1.4;
}

.comment-input {
  display: flex;
  gap: 10px;
  margin-top: 15px;
}

.input-field {
  flex: 1;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 8px;
  transition: border 0.3s ease-in-out;
}

input-field:focus {
  border-color: #3498db;
  outline: none;
}

.send-button {
  background-color: #3498db;
  color: #fff;
  font-family: "Poppins", sans-serif;
  font-weight: 600;
  border: none;
  padding: 10px 15px;
  font-size: 14px;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease-in-out;
}

.send-button:hover {
  background-color: #2980b9;
}

.success-text {
  color: #2ecc71;
  font-weight: bold;
  margin-top: 10px;
}

.error-text {
  color: #e74c3c;
  font-weight: bold;
  margin-top: 10px;
}

.delete-button {
  background: none;
  color: #E52020;
  border: none;
  padding: 5px 10px;
  font-size: 14px;
  border-radius: 5px;
  cursor: pointer;
  position: absolute;
  right: 10px;
  bottom: 10px;
  font-weight: 600;
  font-family: "Poppins", sans-serif;
  width: 100px;
  transition: color 0.3s ease-in-out;
}

.delete-button:hover {
  color: #A31D1D;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: white;
  padding: 15px;
  border-radius: 8px;
  text-align: center;
  width: 300px;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
  animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.modal-text {
  font-size: 14px;
  font-weight: 500;
  font-family: "Poppins", sans-serif;
  margin-bottom: 15px;
}

.modal-actions {
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

.cancel-btn,
.confirm-btn {
  border: none;
  padding: 8px 15px;
  cursor: pointer;
  font-size: 14px;
  border-radius: 4px;
  transition: 0.3s;
  font-weight: 500;
  font-family: "Poppins", sans-serif;
}

.cancel-btn {
  background: #F6F0F0;
  color: #333;
}

.cancel-btn:hover {
  background: #bbb;
}

.confirm-btn {
  background: red;
  color: white;
}

.confirm-btn:hover {
  background: darkred;
}
</style>