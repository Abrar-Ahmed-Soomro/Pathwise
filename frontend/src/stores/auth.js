import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { authService } from "../services/api";

export const useAuthStore = defineStore("auth", () => {
  const user = ref(null);
  const token = ref(localStorage.getItem("auth_token") || null);
  const loading = ref(false);
  const error = ref(null);
  const initialized = ref(false);

  const isAuthenticated = computed(() => !!token.value);

  async function register(data) {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.register(data);
      token.value = response.data.token;
      user.value = response.data.user;
      localStorage.setItem("auth_token", response.data.token);
      initialized.value = true;
      return response.data;
    } catch (e) {
      error.value =
        e.response?.data?.message ||
        Object.values(e.response?.data?.errors || {})
          .flat()
          .join(", ");
      throw e;
    } finally {
      loading.value = false;
    }
  }

  async function login(data) {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.login(data);
      token.value = response.data.token;
      user.value = response.data.user;
      localStorage.setItem("auth_token", response.data.token);
      initialized.value = true;
      return response.data;
    } catch (e) {
      error.value = e.response?.data?.message || "Invalid credentials";
      throw e;
    } finally {
      loading.value = false;
    }
  }

  async function logout() {
    try {
      await authService.logout();
    } catch {
      // ignore errors on logout
    } finally {
      token.value = null;
      user.value = null;
      localStorage.removeItem("auth_token");
    }
  }

  async function fetchUser() {
    if (!token.value) {
      initialized.value = true;
      return;
    }
    try {
      const response = await authService.getUser();
      user.value = response.data;
    } catch {
      token.value = null;
      user.value = null;
      localStorage.removeItem("auth_token");
    } finally {
      initialized.value = true;
    }
  }

  async function updateProfile(data) {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.updateProfile(data);
      user.value = response.data;
      return response.data;
    } catch (e) {
      error.value =
        e.response?.data?.message ||
        Object.values(e.response?.data?.errors || {})
          .flat()
          .join(", ");
      throw e;
    } finally {
      loading.value = false;
    }
  }

  function clearError() {
    error.value = null;
  }

  return {
    user,
    token,
    loading,
    error,
    initialized,
    isAuthenticated,
    register,
    login,
    logout,
    fetchUser,
    updateProfile,
    clearError,
  };
});
