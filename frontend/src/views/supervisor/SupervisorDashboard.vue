<template>
  <MainLayout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header -->
      <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
          <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
            Supervisor Dashboard
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Manage student exam votes
          </p>
        </div>
      </div>

      <!-- Vote Assignment Section -->
      <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6">
          <h3 class="text-lg leading-6 font-medium text-gray-900">
            Assign or Update Vote
          </h3>
          <p class="mt-1 max-w-2xl text-sm text-gray-500">
            Select a user and exam to assign or update their vote
          </p>
        </div>
        <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
          <form @submit.prevent="assignVote" class="space-y-4">
            <div v-if="voteError" class="rounded-md bg-red-50 p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-red-800">{{ voteError }}</h3>
                </div>
              </div>
            </div>

            <div v-if="voteSuccess" class="rounded-md bg-green-50 p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-green-800">{{ voteSuccess }}</h3>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
              <div>
                <label for="user" class="block text-sm font-medium text-gray-700">
                  Student
                </label>
                <select
                  id="user"
                  v-model="voteForm.userId"
                  required
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
                  <option value="">Select a student</option>
                  <option v-for="user in users" :key="user.id" :value="user.id">
                    {{ user.name }} ({{ user.email }})
                  </option>
                </select>
              </div>

              <div>
                <label for="exam" class="block text-sm font-medium text-gray-700">
                  Exam
                </label>
                <select
                  id="exam"
                  v-model="voteForm.examId"
                  required
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
                  <option value="">Select an exam</option>
                  <option v-for="exam in exams" :key="exam.id" :value="exam.id">
                    {{ exam.title }} ({{ formatDate(exam.date) }})
                  </option>
                </select>
              </div>

              <div>
                <label for="vote" class="block text-sm font-medium text-gray-700">
                  Vote (0-100)
                </label>
                <input
                  id="vote"
                  v-model.number="voteForm.vote"
                  type="number"
                  min="0"
                  max="100"
                  step="0.5"
                  required
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                  placeholder="85.5"
                />
              </div>
            </div>

            <div>
              <button
                type="submit"
                :disabled="assigning"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ assigning ? 'Assigning...' : 'Assign Vote' }}
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Recent Votes -->
      <div class="mt-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">
              Recent Votes
            </h3>
          </div>
          <div v-if="recentVotes.length === 0" class="px-4 py-5 text-center text-gray-500">
            No recent votes assigned
          </div>
          <ul v-else class="divide-y divide-gray-200">
            <li v-for="vote in recentVotes" :key="`${vote.userId}-${vote.examId}`" class="px-4 py-4 sm:px-6">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-medium text-gray-900">
                    {{ vote.userName }} - {{ vote.examTitle }}
                  </p>
                  <p class="text-sm text-gray-500">
                    Assigned: {{ formatDate(vote.assignedAt) }}
                  </p>
                </div>
                <div class="flex items-center">
                  <span class="px-3 py-1 text-sm font-semibold text-indigo-800 bg-indigo-100 rounded-full">
                    {{ vote.vote }}
                  </span>
                </div>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { format } from 'date-fns'
import api from '../../services/api'
import MainLayout from '../../layouts/MainLayout.vue'

const users = ref([])
const exams = ref([])
const recentVotes = ref([])

const voteForm = ref({
  userId: '',
  examId: '',
  vote: '',
})

const assigning = ref(false)
const voteError = ref(null)
const voteSuccess = ref(null)

const formatDate = (date) => {
  return format(new Date(date), 'PP')
}

const fetchUsers = async () => {
  try {
    // In a real app, we'd have an endpoint to fetch users
    // For now, we'll use a mock response
    users.value = [
      { id: 1, name: 'John Doe', email: 'john@example.com' },
      { id: 2, name: 'Jane Smith', email: 'jane@example.com' },
    ]
  } catch (error) {
    console.error('Failed to fetch users:', error)
  }
}

const fetchExams = async () => {
  try {
    const response = await api.get('/exams')
    exams.value = response.data.data
  } catch (error) {
    console.error('Failed to fetch exams:', error)
  }
}

const assignVote = async () => {
  assigning.value = true
  voteError.value = null
  voteSuccess.value = null

  try {
    const response = await api.post(
      `/supervisor/users/${voteForm.value.userId}/exams/${voteForm.value.examId}/vote`,
      { vote: voteForm.value.vote }
    )

    voteSuccess.value = response.data.message
    
    // Add to recent votes
    const user = users.value.find(u => u.id === parseInt(voteForm.value.userId))
    const exam = exams.value.find(e => e.id === parseInt(voteForm.value.examId))
    
    recentVotes.value.unshift({
      userId: voteForm.value.userId,
      examId: voteForm.value.examId,
      userName: user?.name,
      examTitle: exam?.title,
      vote: voteForm.value.vote,
      assignedAt: new Date(),
    })

    // Keep only last 5 recent votes
    recentVotes.value = recentVotes.value.slice(0, 5)

    // Reset form
    voteForm.value = { userId: '', examId: '', vote: '' }
  } catch (error) {
    voteError.value = error.response?.data?.message || 'Failed to assign vote'
  } finally {
    assigning.value = false
  }
}

onMounted(() => {
  fetchUsers()
  fetchExams()
})
</script>