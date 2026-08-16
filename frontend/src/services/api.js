import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || "/api",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem("auth_token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

let isRedirecting = false;

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401 && !isRedirecting) {
      const url = error.config?.url || "";
      const isAuthRoute = url.includes("/login") || url.includes("/register");

      if (!isAuthRoute) {
        isRedirecting = true;
        localStorage.removeItem("auth_token");
        window.location.href = "/login";
      }
    }
    return Promise.reject(error);
  },
);

export const authService = {
  register(data) {
    return api.post("/register", data);
  },
  login(data) {
    return api.post("/login", data);
  },
  logout() {
    return api.post("/logout");
  },
  getUser() {
    return api.get("/user");
  },
  updateProfile(data) {
    return api.put("/user/profile", data);
  },
};

export const jobService = {
  getAll() {
    return api.get("/jobs");
  },
  create(job) {
    return api.post("/jobs", job);
  },
};

export const pathwiseService = {
  generate(jobInput) {
    return api.post("/pathwise/generate", jobInput);
  },
  getAll() {
    return api.get("/pathwise");
  },
  getById(id) {
    return api.get(`/pathwise/${id}`);
  },
  remove(id) {
    return api.delete(`/pathwise/${id}`);
  },
};

export const skillService = {
  getAll() {
    return api.get("/skills");
  },
};

export default api;
