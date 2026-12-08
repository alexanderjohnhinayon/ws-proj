const API_URL = (import.meta.env.VITE_API_BASE_URL || '/backend').replace(/\/+$/, '')
const API_TIMEOUT_MS = 30000

async function apiRequest(endpoint, options = {}) {
  const controller = new AbortController()
  const timeoutId = setTimeout(() => controller.abort(), API_TIMEOUT_MS)

  try {
    const response = await fetch(`${API_URL}${endpoint}`, {
      credentials: 'include',
      ...options,
      signal: controller.signal
    })

    const text = await response.text()
    let result

    try {
      result = JSON.parse(text)
    } catch {
      throw new Error(`The server returned an invalid response (${response.status}).`)
    }

    if (!response.ok && result.success !== false) {
      throw new Error(result.message || `Server error: ${response.status}`)
    }

    return result
  } catch (error) {
    if (error.name === 'AbortError') {
      throw new Error('The server took too long to respond. Check the backend and database connection.')
    }
    throw error
  } finally {
    clearTimeout(timeoutId)
  }
}

function jsonOptions(body, csrfToken, method = 'POST') {
  const headers = { 'Content-Type': 'application/json' }
  if (csrfToken) headers['X-CSRF-Token'] = csrfToken

  return {
    method,
    headers,
    body: JSON.stringify(body)
  }
}

export function registerUser(userData) {
  return apiRequest('/auth/register.php', jsonOptions(userData))
}

export function loginUser(userData) {
  return apiRequest('/auth/login.php', jsonOptions(userData))
}

export function getCurrentUser() {
  return apiRequest('/auth/me.php')
}

export function logoutUser(csrfToken) {
  return apiRequest('/auth/logout.php', {
    method: 'POST',
    headers: { 'X-CSRF-Token': csrfToken }
  })
}

export function getQuestions() {
  return apiRequest('/questions/list.php')
}

export function getCategories() {
  return apiRequest('/categories/list.php')
}

export function createQuestion({ title, description, categoryId }, csrfToken) {
  return apiRequest(
    '/questions/create.php',
    jsonOptions({ title, content: description, category_id: categoryId }, csrfToken)
  )
}

export function getQuestion(id) {
  return apiRequest(`/questions/get.php?id=${encodeURIComponent(id)}`)
}

export function updateQuestion(id, { title, description }, csrfToken) {
  return apiRequest(
    '/questions/update.php',
    jsonOptions({ id, title, content: description }, csrfToken, 'PUT')
  )
}

export function markQuestionEdited(id) {
  localStorage.setItem(`pangutanabai:edited-question:${id}`, new Date().toISOString())
}

export function isQuestionEdited(question) {
  return Boolean(
    question.edited_at ||
    localStorage.getItem(`pangutanabai:edited-question:${question.id}`)
  )
}

export function deleteQuestion(id, csrfToken) {
  return apiRequest(
    '/questions/delete.php',
    jsonOptions({ id }, csrfToken, 'DELETE')
  )
}

export function createComment(questionId, content, csrfToken) {
  return apiRequest(
    '/comments/create.php',
    jsonOptions({ question_id: questionId, content }, csrfToken)
  )
}

export function voteComment(commentId, voteType, csrfToken) {
  return apiRequest(
    '/votes/vote.php',
    jsonOptions({ comment_id: commentId, vote_type: voteType }, csrfToken)
  )
}

export function toggleLike(targetType, targetId, liked, csrfToken) {
  return apiRequest(
    '/likes/toggle.php',
    jsonOptions({ target_type: targetType, target_id: targetId, liked }, csrfToken)
  )
}

export function getProfile(id) {
  return apiRequest(`/profiles/get.php?id=${encodeURIComponent(id)}`)
}

export function getSavedPosts() {
  return apiRequest('/bookmarks/list.php')
}

export function toggleBookmark(questionId, csrfToken) {
  return apiRequest(
    '/bookmarks/toggle.php',
    jsonOptions({ question_id: questionId }, csrfToken)
  )
}

export function getNotifications() {
  return apiRequest('/notifications/list.php')
}

export function markNotificationRead(data, csrfToken) {
  return apiRequest(
    '/notifications/read.php',
    jsonOptions(data, csrfToken)
  )
}

export function deleteNotification(id, csrfToken) {
  return apiRequest(
    '/notifications/delete.php',
    jsonOptions({ id }, csrfToken, 'DELETE')
  )
}

export function getAiSettings() {
  return apiRequest('/ai/settings.php')
}

export function saveAiSettings(settings, csrfToken) {
  return apiRequest('/ai/settings.php', jsonOptions(settings, csrfToken, 'PUT'))
}

export function generateAiPost(csrfToken) {
  return apiRequest('/ai/generate.php', jsonOptions({}, csrfToken))
}

export function getReports() {
  return apiRequest('/reports/list.php')
}

export function resolveReport(id, removeContent, csrfToken) {
  return apiRequest(
    '/reports/resolve.php',
    jsonOptions({ id, remove_content: removeContent }, csrfToken)
  )
}

export function updateProfile(formData, csrfToken) {
  return apiRequest('/profiles/update.php', {
    method: 'POST',
    headers: { 'X-CSRF-Token': csrfToken },
    body: formData
  })
}

export function getAssetUrl(path) {
  if (!path) return ''
  if (/^https?:\/\//i.test(path)) return path

  const normalizedPath = path
    .replace(/\\/g, '/')
    .replace(/^.*\/backend\//, '')
    .replace(/^\/+/, '')

  return `${API_URL}/${normalizedPath}`
}
