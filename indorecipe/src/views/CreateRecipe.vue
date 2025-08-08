<template>
  <div class="create-recipe-container">
    <video autoplay loop muted class="background-video">
      <source src="../assets/background-create.mp4" type="video/mp4" />
    </video>

    <div class="form-wrapper">
      <h2 class="title">Buat Resep Baru</h2>
      <form @submit.prevent="submitRecipe" enctype="multipart/form-data" class="recipe-form">
        <div class="input-group">
          <input type="text" v-model="recipe.title" placeholder="Judul Resep" required />
        </div>
        
        <div class="grid-container">
          <textarea v-model="recipe.ingredients" placeholder="Bahan-bahan" required></textarea>
          <textarea v-model="recipe.method" placeholder="Cara Memasak" required></textarea>
          <textarea v-model="recipe.tips" placeholder="Tips (Opsional)"></textarea>
        </div>

        <div class="grid-container">
          <input type="number" v-model="recipe.energy" placeholder="Energi (kalori)" />
          <input type="number" v-model="recipe.carbohydrate" placeholder="Karbohidrat (g)" required />
          <input type="number" v-model="recipe.protein" placeholder="Protein (g)" required />
        </div>
        
        <!-- Perbaikan Input Gambar -->
        <div class="input-group">
          <input type="file" @change="handleFileUpload" accept="image/*" required />
          <p v-if="thumbnailName" class="file-name">📷 {{ thumbnailName }}</p>
        </div>

        <div class="button-group">
          <button type="button" class="back-button" @click="$router.push('/beranda')">Kembali</button>
          <button type="submit" class="submit-button">Posting Resep</button>
        </div>
      </form>
    </div>

    <transition name="fade">
      <div v-if="showSuccessMessage" class="success-message">
        🎉 Resep berhasil diposting!
      </div>
    </transition>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      recipe: {
        title: "",
        ingredients: "",
        method: "",
        tips: "",
        energy: "",
        carbohydrate: "",
        protein: "",
        thumbnail: null, // Perbaikan thumbnail
      },
      thumbnailName: "", // Untuk menyimpan nama file yang dipilih
      showSuccessMessage: false,
    };
  },
  methods: {
    handleFileUpload(event) {
      const file = event.target.files[0];
      if (!file) {
        alert("Pilih gambar terlebih dahulu!");
        return;
      }

      // Validasi format file
      const allowedTypes = ["image/jpeg", "image/png", "image/webp", "image/svg+xml"];
      if (!allowedTypes.includes(file.type)) {
        alert("Format gambar harus JPG, PNG, WEBP, atau SVG!");
        return;
      }

      this.recipe.thumbnail = file;
      this.thumbnailName = file.name; // Menampilkan nama file
    },
    async submitRecipe() {
      try {
        const formData = new FormData();
        formData.append("title", this.recipe.title.trim());
        formData.append("ingredients", this.recipe.ingredients.trim());
        formData.append("method", this.recipe.method.trim());
        formData.append("tips", this.recipe.tips ? this.recipe.tips.trim() : "");
        formData.append("energy", this.recipe.energy ? this.recipe.energy.toString() : "0");
        formData.append("carbohydrate", this.recipe.carbohydrate ? this.recipe.carbohydrate.toString() : "0");
        formData.append("protein", this.recipe.protein ? this.recipe.protein.toString() : "0");

        // Pastikan gambar telah dipilih sebelum mengirim
        if (!this.recipe.thumbnail) {
          alert("Harap unggah gambar resep!");
          return;
        }

        formData.append("thumbnail", this.recipe.thumbnail);

        const response = await axios.post("http://127.0.0.1:8000/api/recipes", formData, {
          headers: {
            Authorization: `Bearer ${localStorage.getItem("token")}`,
            "Content-Type": "multipart/form-data",
          },
        });

        console.log("Resep berhasil diposting:", response.data);
        this.showSuccessMessage = true;

        setTimeout(() => {
          this.showSuccessMessage = false;
          this.$router.push("/beranda");
        }, 2000);
      } catch (error) {
        if (error.response) {
          console.error("Gagal memposting resep:", error.response.data);
          alert(`Error: ${JSON.stringify(error.response.data)}`);
        } else {
          console.error("Kesalahan jaringan atau server tidak merespons.");
        }
      }
    },
  },
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

.create-recipe-container {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  position: relative;
  margin: 0;
  padding: 0;
}

.background-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -1;
  filter: brightness(0.5);
}

.form-wrapper {
  background: rgba(255, 255, 255, 0.1);
  padding: 30px;
  border-radius: 15px;
  backdrop-filter: blur(10px);
  max-width: 600px;
  width: 90%;
  border: 1px solid #EAEAEA;
}

.title {
  text-align: center;
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 5px;
  color: #FBF8EF;
}

.grid-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 40px;
  margin-right: 10px;
  margin-bottom: 12px;
}

textarea {
  resize: none;
}

.recipe-form input,
.recipe-form textarea {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  transition: all 0.3s ease;
  background: rgba(255, 255, 255, 0.199);
  color: white;
  font-family: "Poppins", sans-serif;
}

.recipe-form input::placeholder,
.recipe-form textarea::placeholder {
  color: rgba(255, 255, 255, 0.8);
}

.button-group {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.back-button, .submit-button {
  position: relative;
  overflow: hidden;
  padding: 12px 20px;
  border-radius: 8px;
  border: none;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
  background: none;
  color: white;
  font-weight: 600;
  z-index: 1;
}

.back-button::before, .submit-button::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(to right, #ff4b5c, #c0392b);
  transition: left 0.4s ease-in-out;
  z-index: -1;
}

.back-button {
  background: none;
  color: white;
  font-family: "Poppins", sans-serif;
}

.submit-button {
  background: none;
  color: white;
}
.submit-button::before {
  background: linear-gradient(to right, #4CAF50, #388e3c);
}

.back-button:hover::before, .submit-button:hover::before {
  left: 0;
}

.success-message {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(46, 204, 113, 0.9);
  color: white;
  padding: 15px 25px;
  border-radius: 8px;
  font-size: 18px;
  font-weight: 600;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease, transform 0.5s ease;
}
.fade-enter, .fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
</style>