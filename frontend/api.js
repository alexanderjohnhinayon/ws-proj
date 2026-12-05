const API_URL = (import.meta.env.VITE_API_BASE_URL || '/backend').replace(/\/+$/, '')

async function apiRequest(endpoint, options = {}) {
  const response = await fetch(`${API_URL}${endpoint}`, {
    credentials: 'include',
    ...options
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

export function createQuestion({ title, description }, csrfToken) {
  return apiRequest(
    '/questions/create.php',
    jsonOptions({ title, content: description }, csrfToken)
  )
}

export function getQuestion(id) {
  return apiRequest(`/questions/get.php?id=${encodeURIComponent(id)}`)
}

export function updateQuestion(id, { title, description }, csrfToken) {
  return apiRequest(
    '/questions/update.php',
    jsonOptions({ title, content: description }, csrfToken, 'PUT')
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

export function getProfile(id) {
  return apiRequest(`/profiles/get.php?id=${encodeURIComponent(id)}`)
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
