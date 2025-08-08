<template>
  <div class="login-container">
    <video autoplay loop muted class="background-video">
      <source src="../assets/putih.mp4" type="video/mp4" />
    </video>

    <div class="login-box">
      <h1>Login IndoRecipe</h1>
      <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>

      <form @submit.prevent="login">
        <div class="input-group">
          <input v-model="username" type="text" required @focus="focusedInput = 'username'" @blur="focusedInput = ''" />
          <label :class="{ active: focusedInput === 'username' || username }">Username</label>
        </div>
        
        <div class="input-group">
          <input v-model="password" type="password" required @focus="focusedInput = 'password'" @blur="focusedInput = ''" />
          <label :class="{ active: focusedInput === 'password' || password }">Password</label>
        </div>

        <button type="submit" :disabled="isLoading">
            <span v-if="isLoading" class="loader"></span>
            <span v-else>Masuk</span>
        </button>
      </form>

      <div v-if="isLoading" class="loading-bar"></div>

      <p class="register-text">
        Belum daftar akun? 
        <router-link to="/register" class="animated-link">Daftar sekarang</router-link>
      </p>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      username: "",
      password: "",
      errorMessage: "",
      focusedInput: "",
      isLoading: false,
    };
  },
  methods: {
    async login() {
      this.isLoading = true;
      this.errorMessage = "";

      try {
        const response = await axios.post("http://localhost:8000/api/login", {
          username: this.username,
          password: this.password,
        });

        if (response.data.token) {
          // Simpan token ke localStorage
          localStorage.setItem("token", response.data.token);
          // Simpan user ID ke localStorage
          localStorage.setItem("user_id", response.data.user.id);
          console.log("User ID yang disimpan:", response.data.user.id); // Debugging
          setTimeout(() => {
            this.$router.push("/beranda");
          }, 1000);
        } else {
          this.errorMessage = "Gagal login, periksa kembali data Anda.";
        }
      } catch (error) {
        this.errorMessage = "Password salah, silakan coba lagi.";
      } finally {
          this.isLoading = false;
      }
    },
  },
};
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
/* Body Font*/
body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Container */
.login-container {
  position: relative;
  width: 100%;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.background-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -1;
}

/* Login Box */
.login-box {
  background: rgba(255, 255, 255, 0.676);
  padding: 2rem;
  border-radius: 10px;
  text-align: center;
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
  width: 350px;
}

h1 {
  margin-bottom: 1rem;
  color: #333;
}

.error-message {
  color: red;
  font-size: 14px;
  margin-bottom: 10px;
}

/* Floating Label Input */
.input-group {
  position: relative;
  margin: 20px 0;
}

.input-group input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 16px;
  background: transparent;
  outline: none;
}

.input-group label {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #aaa;
  font-size: 16px;
  transition: all 0.3s ease;
  pointer-events: none;
}

.input-group input:focus + label,
.input-group label.active {
  top: 0;
  left: 10px;
  font-size: 12px;
  color: #ff6600;
  background: white;
  padding: 0 5px;
}

/* Button */
button {
  width: 100%;
  padding: 10px;
  background: #ff6600;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #e55b00;
}

/* Animated Underline Link */
.animated-link {
  position: relative;
  color: #ff6600;
  text-decoration: none;
  font-weight: bold;
  transition: color 0.3s;
}

.animated-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -3px;
  width: 100%;
  height: 2px;
  background: #ff6600;
  transform: scaleX(0);
  transform-origin: right;
  transition: transform 0.3s ease-out;
}

.animated-link:hover {
  color: #e55b00;
}

.animated-link:hover::after {
  transform: scaleX(1);
  transform-origin: left;
}

.loader {
  border: 3px solid rgba(255, 255, 255, 0.3);
  border-top: 3px solid #fff;
  border-radius: 50%;
  width: 20px;
  height: 20px;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

button:disabled {
  background: #fff;
  color: #333;
  font-weight: 600;
  font-family: "Poppins", sans-serif;
  cursor: not-allowed;
}
</style>
