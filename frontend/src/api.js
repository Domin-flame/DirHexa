// Couche d'accès à l'API Laravel : le reste de l'app ne connaît que ces fonctions
const BASE = '/api/employees'

async function request(url, options = {}) {
  const res = await fetch(url, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
    },
  })
  let data = null
  try {
    data = await res.json()
  } catch {
    /* réponse sans JSON */
  }
  if (!res.ok) {
    // Erreur métier : { error }, erreur de validation Laravel : { message, errors }
    const firstValidation = data?.errors && Object.values(data.errors)[0]?.[0]
    throw new Error(data?.error || firstValidation || data?.message || `Erreur HTTP ${res.status}`)
  }
  return data
}

export async function listEmployees({ q = '', department = '', includeArchived = false } = {}) {
  const params = new URLSearchParams()
  if (q.trim()) params.set('q', q.trim())
  if (department) params.set('department', department)
  if (includeArchived) params.set('include_archived', '1')
  const data = await request(`${BASE}?${params}`)
  return data.data
}

export async function createEmployee(payload) {
  const data = await request(BASE, { method: 'POST', body: JSON.stringify(payload) })
  return data.data
}

export async function archiveEmployee(id) {
  const data = await request(`${BASE}/${id}/archive`, { method: 'POST' })
  return data.data
}
