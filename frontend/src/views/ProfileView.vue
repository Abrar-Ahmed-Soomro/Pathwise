<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '../stores/auth'
import { skillService } from '../services/api'

const auth = useAuthStore()

const allSkills = ref([])
const form = ref({
  name: '',
  career_role: '',
  skill_ids: [],
})
const saved = ref(false)

onMounted(async () => {
  if (auth.user) {
    form.value.name = auth.user.name
    form.value.career_role = auth.user.career_role || ''
    form.value.skill_ids = auth.user.skills?.map(s => s.id) || []
  }
  try {
    const response = await skillService.getAll()
    allSkills.value = response.data
  } catch {
    // skills endpoint may not exist yet
  }
})

async function handleUpdate() {
  saved.value = false
  try {
    await auth.updateProfile(form.value)
    saved.value = true
    setTimeout(() => { saved.value = false }, 3000)
  } catch {
    // error handled by store
  }
}

function toggleSkill(skillId) {
  const index = form.value.skill_ids.indexOf(skillId)
  if (index === -1) {
    form.value.skill_ids.push(skillId)
  } else {
    form.value.skill_ids.splice(index, 1)
  }
}

const classificationColors = {
  Frontend: 'bg-blue-50 text-blue-700 border-blue-200',
  Backend: 'bg-purple-50 text-purple-700 border-purple-200',
  DevOps: 'bg-orange-50 text-orange-700 border-orange-200',
  Data: 'bg-teal-50 text-teal-700 border-teal-200',
  'Soft Skills': 'bg-pink-50 text-pink-700 border-pink-200',
}
</script>

<template>
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Your Profile</h1>
    <p class="text-gray-500 mb-8">Manage your career role and skills to get personalized learning paths.</p>

    <form @submit.prevent="handleUpdate" class="space-y-6">
      <div v-if="auth.error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
        {{ auth.error }}
      </div>

      <div v-if="saved" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
        Profile updated successfully!
      </div>

      <div class="bg-white rounded-lg border border-gray-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-gray-900">Account Info</h2>

        <div>
          <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
          <input
            id="name"
            v-model="form.name"
            type="text"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
          />
        </div>

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input
            :value="auth.user?.email"
            type="email"
            disabled
            class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-gray-500 text-sm cursor-not-allowed"
          />
        </div>

        <div>
          <label for="career_role" class="block text-sm font-medium text-gray-700 mb-1">Career Role</label>
          <input
            id="career_role"
            v-model="form.career_role"
            type="text"
            placeholder="e.g. Frontend Developer, Data Scientist"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
          />
        </div>
      </div>

      <div v-if="allSkills.length" class="bg-white rounded-lg border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-1">Your Skills</h2>
        <p class="text-sm text-gray-500 mb-4">Select the skills you already have or want to learn.</p>

        <div class="flex flex-wrap gap-2">
          <button
            v-for="skill in allSkills"
            :key="skill.id"
            type="button"
            @click="toggleSkill(skill.id)"
            class="px-3 py-1.5 rounded-full text-sm font-medium border transition-colors"
            :class="
              form.skill_ids.includes(skill.id)
                ? 'bg-indigo-600 text-white border-indigo-600'
                : (classificationColors[skill.classification?.name] || 'bg-gray-50 text-gray-700 border-gray-200')
            "
          >
            {{ skill.name }}
          </button>
        </div>
      </div>

      <button
        type="submit"
        :disabled="auth.loading"
        class="w-full bg-indigo-600 text-white py-2.5 px-4 rounded-lg font-medium text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
      >
        {{ auth.loading ? 'Saving...' : 'Save Profile' }}
      </button>
    </form>
  </div>
</template>
