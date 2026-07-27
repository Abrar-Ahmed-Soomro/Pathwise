import axios from "axios";

const api = axios.create({
  baseURL: "/api",
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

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
};

export default api;
