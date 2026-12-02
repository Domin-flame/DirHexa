import { useCallback, useEffect, useState } from 'react'
import {
  archiveEmployee, createDepartment, createEmployee, deleteDepartment, deleteEmployee,
  listDepartments, listEmployees, unarchiveEmployee, updateEmployee,
} from './api.js'

const EMPTY = { first_name: '', last_name: '', email: '', phone: '', department: '', position: '' }

export default function App() {
  const [employees, setEmployees] = useState([])
  const [departments, setDepartments] = useState([])
  const [q, setQ] = useState('')
  const [department, setDepartment] = useState('')
  const [includeArchived, setIncludeArchived] = useState(false)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [notice, setNotice] = useState('')

  const [form, setForm] = useState(EMPTY)
  const [editing, setEditing] = useState(null)
  const [formError, setFormError] = useState('')
  const [saving, setSaving] = useState(false)

  const [newDept, setNewDept] = useState('')
  const [deptError, setDeptError] = useState('')

  const loadEmployees = useCallback(
    () => listEmployees({ q, department, includeArchived }).then(setEmployees),
    [q, department, includeArchived],
  )
  const loadDepartments = useCallback(() => listDepartments().then(setDepartments), [])

  // Recherche avec un petit délai pour ne pas appeler l'API à chaque frappe
  useEffect(() => {
    let cancelled = false
    setLoading(true)
    const timer = setTimeout(async () => {
      try {
        const data = await listEmployees({ q, department, includeArchived })
        if (!cancelled) {
          setEmployees(data)
          setError('')
        }
      } catch (e) {
        if (!cancelled) setError(e.message)
      } finally {
        if (!cancelled) setLoading(false)
      }
    }, 250)
    return () => {
      cancelled = true
      clearTimeout(timer)
    }
  }, [q, department, includeArchived])

  useEffect(() => {
    loadDepartments().catch((e) => setError(e.message))
  }, [loadDepartments])

  useEffect(() => {
    if (!notice) return
    const t = setTimeout(() => setNotice(''), 3000)
    return () => clearTimeout(t)
  }, [notice])

  // Exécute une action sur un employé, recharge la liste, affiche un message
  async function act(fn, successMessage) {
    setError('')
    try {
      await fn()
      await loadEmployees()
      setNotice(successMessage)
    } catch (e) {
      setError(e.message)
    }
  }

  function resetForm() {
    setForm(EMPTY)
    setEditing(null)
    setFormError('')
  }

  function startEdit(emp) {
    setEditing(emp)
    setFormError('')
    setForm({
      first_name: emp.first_name, last_name: emp.last_name, email: emp.email,
      phone: emp.phone, department: emp.department, position: emp.position,
    })
    window.scrollTo({ top: 0, behavior: 'smooth' })
  }

  async function onSubmit(e) {
    e.preventDefault()
    setSaving(true)
    setFormError('')
    try {
      if (editing) await updateEmployee(editing.id, form)
      else await createEmployee(form)
      setNotice(editing ? 'Employé modifié.' : 'Employé ajouté.')
      resetForm()
      await loadEmployees()
    } catch (err) {
      setFormError(err.message)
    } finally {
      setSaving(false)
    }
  }

  async function onAddDepartment(e) {
    e.preventDefault()
    setDeptError('')
    try {
      await createDepartment(newDept)
      setNewDept('')
      await loadDepartments()
      setNotice('Département ajouté.')
    } catch (err) {
      setDeptError(err.message)
    }
  }

  async function onDeleteDepartment(dep) {
    if (!window.confirm(`Supprimer le département « ${dep.name} » ?`)) return
    setDeptError('')
    try {
      await deleteDepartment(dep.id)
      if (department === dep.name) setDepartment('')
      await loadDepartments()
      setNotice('Département supprimé.')
    } catch (err) {
      setDeptError(err.message)
    }
  }

  const text = (name, label, props = {}) => (
    <label>
      {label}
      <input value={form[name]} onChange={(e) => setForm({ ...form, [name]: e.target.value })} required {...props} />
    </label>
  )

  return (
    <main>
      <header>
        <h1>Annuaire</h1>
        <p className="sub">Front React branché sur l'API Laravel (architecture hexagonale)</p>
      </header>

      {notice && <p className="notice" role="status">{notice}</p>}

      <div className="layout">
        <div className="stack">
          <section className="card">
            <h2>{editing ? `Modifier ${editing.first_name} ${editing.last_name}` : 'Ajouter un employé'}</h2>
            <form onSubmit={onSubmit}>
              <div className="two">
                {text('first_name', 'Prénom')}
                {text('last_name', 'Nom')}
              </div>
              {text('email', 'Email', { type: 'email' })}
              {text('phone', 'Téléphone', { placeholder: '6 99 12 34 56' })}
              <div className="two">
                <label>
                  Département
                  <select value={form.department} onChange={(e) => setForm({ ...form, department: e.target.value })} required>
                    <option value="">Choisir…</option>
                    {departments.map((d) => <option key={d.id} value={d.name}>{d.name}</option>)}
                  </select>
                </label>
                {text('position', 'Poste')}
              </div>
              {formError && <p className="error" role="alert">{formError}</p>}
              <div className="actions">
                <button className="primary" disabled={saving}>
                  {saving ? 'Enregistrement…' : editing ? 'Enregistrer' : 'Ajouter'}
                </button>
                {editing && <button type="button" onClick={resetForm}>Annuler</button>}
              </div>
            </form>
          </section>

          <section className="card">
            <h2>Départements</h2>
            <ul className="chips">
              {departments.map((d) => (
                <li key={d.id}>
                  {d.name}
                  <button type="button" aria-label={`Supprimer ${d.name}`} onClick={() => onDeleteDepartment(d)}>×</button>
                </li>
              ))}
            </ul>
            <form className="inline" onSubmit={onAddDepartment}>
              <input value={newDept} onChange={(e) => setNewDept(e.target.value)} placeholder="Nouveau département" required aria-label="Nouveau département" />
              <button>Ajouter</button>
            </form>
            {deptError && <p className="error" role="alert">{deptError}</p>}
          </section>
        </div>

        <section className="card">
          <h2>Employés</h2>
          <div className="filters">
            <input type="search" placeholder="Rechercher un nom ou un email" value={q} onChange={(e) => setQ(e.target.value)} aria-label="Recherche" />
            <select value={department} onChange={(e) => setDepartment(e.target.value)} aria-label="Département">
              <option value="">Tous les départements</option>
              {departments.map((d) => <option key={d.id} value={d.name}>{d.name}</option>)}
            </select>
          </div>
          <label className="check">
            <input type="checkbox" checked={includeArchived} onChange={(e) => setIncludeArchived(e.target.checked)} />
            Afficher les archivés
          </label>

          {error && <p className="error" role="alert">{error}</p>}
          {loading && <p className="muted">Chargement…</p>}
          {!loading && !error && employees.length === 0 && <p className="muted">Aucun employé trouvé.</p>}

          <ul className="list">
            {employees.map((emp) => (
              <li key={emp.id} className={emp.archived ? 'archived' : ''}>
                <div>
                  <strong>{emp.first_name} {emp.last_name}</strong>
                  {emp.archived && <span className="badge">archivé</span>}
                  <div className="muted">{emp.position} · {emp.department}</div>
                  <div className="muted small">{emp.email} · {emp.phone}</div>
                </div>
                <div className="actions">
                  <button onClick={() => startEdit(emp)}>Modifier</button>
                  {emp.archived ? (
                    <>
                      <button onClick={() => act(() => unarchiveEmployee(emp.id), 'Employé désarchivé.')}>Désarchiver</button>
                      <button
                        className="danger"
                        onClick={() => {
                          if (window.confirm(`Supprimer définitivement ${emp.first_name} ${emp.last_name} ?`)) {
                            act(() => deleteEmployee(emp.id), 'Employé supprimé.')
                          }
                        }}
                      >
                        Supprimer
                      </button>
                    </>
                  ) : (
                    <button
                      onClick={() => {
                        if (window.confirm(`Archiver ${emp.first_name} ${emp.last_name} ?`)) {
                          act(() => archiveEmployee(emp.id), 'Employé archivé.')
                        }
                      }}
                    >
                      Archiver
                    </button>
                  )}
                </div>
              </li>
            ))}
          </ul>
        </section>
      </div>
    </main>
  )
}
