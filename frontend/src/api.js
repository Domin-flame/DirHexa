// Couche d'accès à l'API Laravel : le reste de l'app ne connaît que ces fonctions
const EMP = '/api/employees'
const DEP = '/api/departments'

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
    /* réponse vide (204) */
  }
  if (!res.ok) {
    // Erreur métier : { error }, erreur de validation Laravel : { message, errors }
    const firstValidation = data?.errors && Object.values(data.errors)[0]?.[0]
    throw new Error(data?.error || firstValidation || data?.message || `Erreur HTTP ${res.status}`)
  }
  return data
}

const json = (method, body) => ({ method, body: JSON.stringify(body) })

export async function listEmployees({ q = '', department = '', includeArchived = false } = {}) {
  const params = new URLSearchParams()
  if (q.trim()) params.set('q', q.trim())
  if (department) params.set('department', department)
  if (includeArchived) params.set('include_archived', '1')
  return (await request(`${EMP}?${params}`)).data
}
export const createEmployee = async (payload) => (await request(EMP, json('POST', payload))).data
export const updateEmployee = async (id, payload) => (await request(`${EMP}/${id}`, json('PUT', payload))).data
export const archiveEmployee = (id) => request(`${EMP}/${id}/archive`, { method: 'POST' })
export const unarchiveEmployee = (id) => request(`${EMP}/${id}/unarchive`, { method: 'POST' })
export const deleteEmployee = (id) => request(`${EMP}/${id}`, { method: 'DELETE' })

export const listDepartments = async () => (await request(DEP)).data
export const createDepartment = async (name) => (await request(DEP, json('POST', { name }))).data
export const deleteDepartment = (id) => request(`${DEP}/${id}`, { method: 'DELETE' })
