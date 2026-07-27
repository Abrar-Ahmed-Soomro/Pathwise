import { defineStore } from "pinia";
import { ref } from "vue";
import { pathwiseService, jobService } from "../services/api";

export const usePathwiseStore = defineStore("pathwise", () => {
  const currentPlan = ref(null);
  const selectedPlanTitle = ref(null);
  const pastPlans = ref([]);
  const jobs = ref([]);
  const loading = ref(false);
  const error = ref(null);

  async function fetchJobs() {
    loading.value = true;
    error.value = null;
    try {
      const response = await jobService.getAll();
      jobs.value = response.data;
    } catch (e) {
      error.value = e.response?.data?.message || "Failed to fetch jobs";
    } finally {
      loading.value = false;
    }
  }

  async function generatePathwise(jobInput) {
    loading.value = true;
    error.value = null;
    try {
      const response = await pathwiseService.generate(jobInput);
      currentPlan.value = response.data.pathwise;
      return response.data.pathwise;
    } catch (e) {
      error.value = e.response?.data?.message || "Failed to generate pathwise";
      throw e;
    } finally {
      loading.value = false;
    }
  }

  async function fetchPastPlans() {
    loading.value = true;
    error.value = null;
    try {
      const response = await pathwiseService.getAll();
      pastPlans.value = response.data;
    } catch (e) {
      error.value = e.response?.data?.message || "Failed to fetch past plans";
    } finally {
      loading.value = false;
    }
  }

  async function fetchPlanById(id) {
    loading.value = true;
    error.value = null;
    try {
      const response = await pathwiseService.getById(id);
      currentPlan.value = response.data.generated_plan;
      return response.data;
    } catch (e) {
      error.value = e.response?.data?.message || "Failed to fetch plan";
      throw e;
    } finally {
      loading.value = false;
    }
  }

  function clearError() {
    error.value = null;
  }

  async function deletePlan(id) {
    error.value = null;
    try {
      await pathwiseService.remove(id);
      pastPlans.value = pastPlans.value.filter((p) => p.id !== id);
      if (currentPlan.value && !pastPlans.value.find((p) => p.id === id)) {
        currentPlan.value = null;
        selectedPlanTitle.value = null;
      }
    } catch (e) {
      error.value = e.response?.data?.message || "Failed to delete plan";
      throw e;
    }
  }

  return {
    currentPlan,
    selectedPlanTitle,
    pastPlans,
    jobs,
    loading,
    error,
    fetchJobs,
    generatePathwise,
    fetchPastPlans,
    fetchPlanById,
    deletePlan,
    clearError,
  };
});
