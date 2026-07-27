<script setup>
import { computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import { usePathwiseStore } from "../stores/pathwise";

const store = usePathwiseStore();
const router = useRouter();

onMounted(() => {
  store.fetchPastPlans();
});

const allSkills = computed(() => {
  const skills = [];
  for (const plan of store.pastPlans) {
    const planSkills = plan.generated_plan?.skills ?? [];
    for (const skill of planSkills) {
      skills.push({ ...skill, jobId: plan.id, jobTitle: plan.user_input?.title });
    }
  }
  return skills;
});

const totalPlans = computed(() => store.pastPlans.length);

const skillFrequency = computed(() => {
  const map = {};
  for (const s of allSkills.value) {
    if (!map[s.name]) {
      map[s.name] = { name: s.name, classification: s.classification, count: 0, jobs: [] };
    }
    map[s.name].count++;
    if (!map[s.name].jobs.includes(s.jobTitle)) {
      map[s.name].jobs.push(s.jobTitle);
    }
  }
  return Object.values(map).sort((a, b) => b.count - a.count);
});

const skillsByCategory = computed(() => {
  const groups = {};
  for (const s of skillFrequency.value) {
    const cat = s.classification || "Uncategorized";
    if (!groups[cat]) groups[cat] = [];
    groups[cat].push(s);
  }
  for (const cat of Object.keys(groups)) {
    groups[cat].sort((a, b) => b.count - a.count);
  }
  return Object.entries(groups)
    .map(([name, skills]) => ({
      name,
      skills,
      totalCount: skills.reduce((sum, s) => sum + s.count, 0),
    }))
    .sort((a, b) => b.totalCount - a.totalCount);
});

const demandBreakdown = computed(() => {
  const counts = { common: 0, mostly_required: 0, rare: 0 };
  for (const s of allSkills.value) {
    if (counts[s.demand] !== undefined) counts[s.demand]++;
  }
  return counts;
});

const totalSkills = computed(() => allSkills.value.length);

const demandPercent = computed(() => ({
  common: totalSkills.value ? Math.round((demandBreakdown.value.common / totalSkills.value) * 100) : 0,
  mostly_required: totalSkills.value ? Math.round((demandBreakdown.value.mostly_required / totalSkills.value) * 100) : 0,
  rare: totalSkills.value ? Math.round((demandBreakdown.value.rare / totalSkills.value) * 100) : 0,
}));

const classificationBreakdown = computed(() => {
  const counts = {};
  for (const s of allSkills.value) {
    counts[s.classification] = (counts[s.classification] || 0) + 1;
  }
  return Object.entries(counts)
    .map(([name, count]) => ({ name, count }))
    .sort((a, b) => b.count - a.count);
});

const maxClassification = computed(() => Math.max(...classificationBreakdown.value.map((c) => c.count), 1));

const recentPlans = computed(() => store.pastPlans.slice(0, 5));

const classColors = {
  Frontend: "bg-blue-500",
  Backend: "bg-violet-500",
  DevOps: "bg-orange-500",
  Data: "bg-emerald-500",
  "Soft Skills": "bg-pink-500",
};

const classBgColors = {
  Frontend: "bg-blue-50 text-blue-800 border-blue-200",
  Backend: "bg-violet-50 text-violet-800 border-violet-200",
  DevOps: "bg-orange-50 text-orange-800 border-orange-200",
  Data: "bg-emerald-50 text-emerald-800 border-emerald-200",
  "Soft Skills": "bg-pink-50 text-pink-800 border-pink-200",
};

function formatDate(dateStr) {
  return new Date(dateStr).toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
}
</script>

<template>
  <div>
    <div class="flex items-center justify-between mb-8">
      <div>
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-1">Skill demand analytics across all analyzed jobs</p>
      </div>
      <button
        @click="router.push({ name: 'create' })"
        class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg font-medium text-sm hover:bg-indigo-700 transition-colors"
      >
        + New Pathwise
      </button>
    </div>

    <div v-if="store.loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
      <p class="mt-2 text-gray-500">Loading analytics...</p>
    </div>

    <template v-else-if="totalPlans > 0">
      <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <p class="text-sm text-gray-500">Jobs Analyzed</p>
          <p class="text-3xl font-bold text-gray-900 mt-1">{{ totalPlans }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <p class="text-sm text-gray-500">Unique Skills</p>
          <p class="text-3xl font-bold text-indigo-600 mt-1">{{ skillFrequency.length }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <p class="text-sm text-gray-500">Common (Learn First)</p>
          <p class="text-3xl font-bold text-green-600 mt-1">{{ demandBreakdown.common }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4">
          <p class="text-sm text-gray-500">Rare (Learn Later)</p>
          <p class="text-3xl font-bold text-gray-400 mt-1">{{ demandBreakdown.rare }}</p>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="col-span-2 bg-white rounded-lg border border-gray-200 p-6">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Top Skills by Frequency</h2>
            <span class="text-sm text-gray-500">across {{ totalPlans }} jobs</span>
          </div>
          <div class="space-y-5">
            <div v-for="group in skillsByCategory" :key="group.name">
              <div class="flex items-center gap-2 mb-2">
                <span
                  class="w-2.5 h-2.5 rounded-full"
                  :class="classColors[group.name] ?? 'bg-gray-400'"
                ></span>
                <span class="text-sm font-semibold text-gray-900">{{ group.name }}</span>
                <span class="text-xs text-gray-500 ml-auto">
                  {{ group.totalCount }} total
                </span>
              </div>
              <div class="space-y-1.5 pl-4">
                <div v-for="skill in group.skills" :key="skill.name" class="flex items-center gap-3">
                  <span class="text-sm text-gray-700 w-36 truncate" :title="skill.name">
                    {{ skill.name }}
                  </span>
                  <div class="flex-1 bg-gray-100 rounded-full h-4 overflow-hidden relative">
                    <div
                      class="h-full rounded-full transition-all duration-300"
                      :class="classColors[group.name] ?? 'bg-gray-400'"
                      :style="{ width: `${(skill.count / group.totalCount) * 100}%` }"
                    ></div>
                  </div>
                  <span class="text-xs text-gray-500 w-20 text-right font-medium shrink-0">
                    {{ skill.count }}/{{ totalPlans }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Demand Breakdown</h2>
            <div class="space-y-4">
              <div>
                <div class="flex justify-between text-sm mb-1">
                  <span class="text-green-700 font-medium">Common</span>
                  <span class="text-gray-500">{{ demandBreakdown.common }} ({{ demandPercent.common }}%)</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-4">
                  <div class="bg-green-500 h-4 rounded-full" :style="{ width: `${demandPercent.common}%` }"></div>
                </div>
              </div>
              <div>
                <div class="flex justify-between text-sm mb-1">
                  <span class="text-amber-700 font-medium">Mostly Required</span>
                  <span class="text-gray-500">{{ demandBreakdown.mostly_required }} ({{ demandPercent.mostly_required }}%)</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-4">
                  <div class="bg-amber-500 h-4 rounded-full" :style="{ width: `${demandPercent.mostly_required}%` }"></div>
                </div>
              </div>
              <div>
                <div class="flex justify-between text-sm mb-1">
                  <span class="text-gray-600 font-medium">Rare</span>
                  <span class="text-gray-500">{{ demandBreakdown.rare }} ({{ demandPercent.rare }}%)</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-4">
                  <div class="bg-gray-400 h-4 rounded-full" :style="{ width: `${demandPercent.rare}%` }"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-lg border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">By Category</h2>
            <div class="space-y-3">
              <div v-for="cat in classificationBreakdown" :key="cat.name" class="flex items-center gap-3">
                <span class="text-sm text-gray-700 w-24">{{ cat.name }}</span>
                <div class="flex-1 bg-gray-100 rounded-full h-5 overflow-hidden">
                  <div
                    class="h-full rounded-full flex items-center px-2"
                    :class="classColors[cat.name] ?? 'bg-gray-400'"
                    :style="{ width: `${(cat.count / maxClassification) * 100}%`, minWidth: '1.5rem' }"
                  >
                    <span class="text-xs text-white font-medium">{{ cat.count }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="recentPlans.length > 0" class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h2>
        <div class="space-y-3">
          <div
            v-for="plan in recentPlans"
            :key="plan.id"
            class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0"
          >
            <div>
              <h3 class="font-medium text-gray-900">{{ plan.user_input.title }}</h3>
              <p class="text-xs text-gray-500">{{ formatDate(plan.created_at) }}</p>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-xs text-gray-500">
                {{ plan.generated_plan?.skills?.length ?? 0 }} skills
              </span>
              <div class="flex gap-1">
                <span
                  v-for="(count, demand) in plan.generated_plan?.summary ?? {}"
                  :key="demand"
                  class="w-2 h-2 rounded-full"
                  :class="{
                    'bg-green-500': demand === 'common',
                    'bg-amber-500': demand === 'mostly_required',
                    'bg-gray-400': demand === 'rare',
                  }"
                ></span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <div
      v-else
      class="text-center py-16 bg-white rounded-lg border border-gray-200"
    >
      <div class="text-4xl mb-4">📊</div>
      <h2 class="text-xl font-semibold text-gray-900 mb-2">No data yet</h2>
      <p class="text-gray-500 mb-6">
        Analyze some job descriptions to see skill demand analytics.
      </p>
      <button
        @click="router.push({ name: 'create' })"
        class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium text-sm hover:bg-indigo-700 transition-colors"
      >
        Analyze Your First Job
      </button>
    </div>
  </div>
</template>
