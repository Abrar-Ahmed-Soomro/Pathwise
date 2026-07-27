<script setup>
import { onMounted, ref } from "vue";
import { usePathwiseStore } from "../stores/pathwise";
import SkillCard from "../components/SkillCard.vue";

const store = usePathwiseStore();
const deletingId = ref(null);
const deletingLoading = ref(false);

onMounted(() => {
  store.fetchPastPlans();
});

const demandLabels = {
  common: {
    label: "Common — Learn First",
    color: "bg-green-100 text-green-800 border-green-200",
  },
  mostly_required: {
    label: "Mostly Required — Learn Early",
    color: "bg-amber-100 text-amber-800 border-amber-200",
  },
  rare: {
    label: "Rare — Learn Later",
    color: "bg-gray-100 text-gray-700 border-gray-200",
  },
};

const demandDotColors = {
  common: "bg-green-500",
  mostly_required: "bg-amber-500",
  rare: "bg-gray-400",
};

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}

function viewPlan(plan) {
  if (deletingId.value) return;
  store.currentPlan = plan.generated_plan;
  store.selectedPlanTitle = plan.user_input.title;
}

function closePanel() {
  store.currentPlan = null;
  store.selectedPlanTitle = null;
}

function startDelete(e, planId) {
  e.stopPropagation();
  deletingId.value = planId;
}

function cancelDelete(e) {
  e.stopPropagation();
  deletingId.value = null;
}

async function confirmDelete(e, planId) {
  e.stopPropagation();
  deletingLoading.value = true;
  try {
    await store.deletePlan(planId);
    deletingId.value = null;
  } catch {
  } finally {
    deletingLoading.value = false;
  }
}
</script>

<template>
  <div>
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Job History</h1>

    <div v-if="store.loading && store.pastPlans.length === 0" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
      <p class="mt-2 text-gray-500">Loading...</p>
    </div>

    <div
      v-else-if="store.pastPlans.length === 0"
      class="text-center py-12 bg-white rounded-lg border border-gray-200"
    >
      <p class="text-gray-500">No jobs analyzed yet.</p>
    </div>

    <div v-else class="space-y-4">
      <div
        v-for="plan in store.pastPlans"
        :key="plan.id"
        class="bg-white rounded-lg border border-gray-200 p-5 hover:shadow-md transition-shadow cursor-pointer"
        @click="viewPlan(plan)"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1 min-w-0">
            <h3 class="font-semibold text-gray-900 text-lg">
              {{ plan.user_input.title }}
            </h3>
            <p class="text-sm text-gray-500 mt-0.5">
              {{ formatDate(plan.created_at) }}
            </p>
            <p class="text-sm text-gray-600 mt-2 line-clamp-2">
              {{ plan.user_input.description }}
            </p>
          </div>
          <div class="flex flex-col items-end gap-2 ml-4 shrink-0">
            <template v-if="deletingId === plan.id">
              <p class="text-sm text-red-600 font-medium">Delete this?</p>
              <div class="flex gap-2">
                <button
                  @click="(e) => confirmDelete(e, plan.id)"
                  :disabled="deletingLoading"
                  class="text-xs px-3 py-1.5 rounded-md bg-red-600 text-white hover:bg-red-700 font-medium disabled:opacity-50"
                >
                  {{ deletingLoading ? "Deleting..." : "Yes, delete" }}
                </button>
                <button
                  @click="cancelDelete"
                  :disabled="deletingLoading"
                  class="text-xs px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 font-medium disabled:opacity-50"
                >
                  Cancel
                </button>
              </div>
            </template>
            <template v-else>
              <span class="text-sm font-medium text-gray-700">
                {{ plan.generated_plan?.skills?.length ?? 0 }} skills
              </span>
              <div class="flex gap-1.5">
                <span
                  v-for="(count, demand) in plan.generated_plan?.summary ?? {}"
                  :key="demand"
                  class="flex items-center gap-1 text-xs text-gray-500"
                >
                  <span class="w-2 h-2 rounded-full" :class="demandDotColors[demand]"></span>
                  {{ count }}
                </span>
              </div>
              <div class="flex items-center gap-3 mt-1">
                <span class="text-sm text-indigo-600 font-medium">View Plan →</span>
                <button
                  @click="(e) => startDelete(e, plan.id)"
                  class="text-gray-400 hover:text-red-500 transition-colors p-1 rounded"
                  title="Delete"
                >
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </template>
          </div>
        </div>
      </div>
    </div>

    <Teleport to="body">
      <Transition name="overlay">
        <div
          v-if="store.currentPlan"
          class="fixed inset-0 bg-black/30 z-40"
          @click="closePanel"
        ></div>
      </Transition>
      <Transition name="panel">
        <div
          v-if="store.currentPlan"
          class="fixed top-0 right-0 h-full w-full max-w-2xl bg-white shadow-2xl z-50 overflow-y-auto"
        >
          <div class="sticky top-0 bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between z-10">
            <h2 class="text-xl font-bold text-gray-900 truncate pr-4">
              {{ store.selectedPlanTitle }}
            </h2>
            <button
              @click="closePanel"
              class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-lg hover:bg-gray-100 shrink-0"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="px-6 py-5">
            <div class="mb-6 flex flex-wrap gap-2">
              <div
                v-for="(count, demand) in store.currentPlan.summary"
                :key="demand"
                class="px-3 py-1 rounded-full text-sm font-medium border"
                :class="demandLabels[demand]?.color"
              >
                {{ demandLabels[demand]?.label }}: {{ count }}
              </div>
            </div>

            <div
              v-for="(demand, demandKey) in store.currentPlan.grouped"
              :key="demandKey"
              class="mb-8"
            >
              <h3
                class="text-lg font-semibold mb-3 px-3 py-1 rounded-lg inline-block"
                :class="demandLabels[demandKey]?.color"
              >
                {{ demandLabels[demandKey]?.label }}
              </h3>

              <div
                v-for="(skills, classification) in demand"
                :key="classification"
                class="ml-4 mb-4"
              >
                <h4 class="text-sm font-medium text-gray-500 uppercase tracking-wide mb-2">
                  {{ classification }}
                </h4>
                <div class="grid grid-cols-1 gap-3">
                  <SkillCard
                    v-for="skill in skills"
                    :key="skill.name"
                    :skill="skill"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<style scoped>
.overlay-enter-active,
.overlay-leave-active {
  transition: opacity 0.25s ease;
}
.overlay-enter-from,
.overlay-leave-to {
  opacity: 0;
}

.panel-enter-active,
.panel-leave-active {
  transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.panel-enter-from,
.panel-leave-to {
  transform: translateX(100%);
}
</style>
