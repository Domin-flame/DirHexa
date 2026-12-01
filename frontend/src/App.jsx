import { useCallback, useEffect, useState } from 'react'
import { archiveEmployee, createEmployee, listEmployees } from './api.js'

const EMPTY = { first_name: '', last_name: '', email: '', phone: '', department: '', position: '' }

export default function App() {
  const [employees, setEmployees] = useState([])
  const [departments, setDepartments] = useState([])
  const [q, setQ] = useState('')
  const [department, setDepartment] = useState('')
  const [includeArchived, setIncludeArchived] = useState(false)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [form, setForm] = useState(EMPTY)
  const [formError, setFormError] = useState('')
  const [saving, setSaving] = useState(false)

  const refreshDepartments = useCallback(async () => {
    try {
      const all = await listEmployees({ includeArchived: true })
      setDepartments([...new Set(all.map((e) => e.department))].sort())
    } catch {
      /* le filtre reste simplement vide */
    }
  }, [])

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
    refreshDepartments()
  }, [refreshDepartments])

  async function reload() {
    setEmployees(await listEmployees({ q, department, includeArchived }))
    refreshDepartments()
  }

  async function onSubmit(e) {
    e.preventDefault()
    setSaving(true)
    setFormError('')
    try {
      await createEmployee(form)
      setForm(EMPTY)
      await reload()
    } catch (err) {
      setFormError(err.message)
    } finally {
      setSaving(false)
    }
  }

  async function onArchive(emp) {
    if (!window.confirm(`Archiver ${emp.first_name} ${emp.last_name} ?`)) return
    try {
      await archiveEmployee(emp.id)
      await reload()
    } catch (err) {
      setError(err.message)
    }
  }

  const field = (name, label, props = {}) => (
    <label>
      {label}
      <input
        value={form[name]}
        onChange={(e) => setForm({ ...form, [name]: e.target.value })}
        required
        {...props}
      />
    </label>
  )

  return (
    <main>
      <header>
        <h1>Annuaire</h1>
        <p className="sub">Front React branché sur l'API Laravel (architecture hexagonale)</p>
      </header>

      <div className="layout">
        <section className="card">
          <h2>Ajouter un employé</h2>
          <form onSubmit={onSubmit}>
            <div className="two">
              {field('first_name', 'Prénom')}
              {field('last_name', 'Nom')}
            </div>
            {field('email', 'Email', { type: 'email' })}
            {field('phone', 'Téléphone', { placeholder: '6 99 12 34 56' })}
            <div className="two">
              {field('department', 'Département', { list: 'depts' })}
              {field('position', 'Poste')}
            </div>
            <datalist id="depts">
              {departments.map((d) => (
                <option key={d} value={d} />
              ))}
            </datalist>
            {formError && <p className="error" role="alert">{formError}</p>}
            <button className="primary" disabled={saving}>
              {saving ? 'Enregistrement…' : 'Ajouter'}
            </button>
          </form>
        </section>

        <section className="card">
          <h2>Employés</h2>
          <div className="filters">
            <input
              type="search"
              placeholder="Rechercher un nom ou un email"
              value={q}
              onChange={(e) => setQ(e.target.value)}
              aria-label="Recherche"
            />
            <select value={department} onChange={(e) => setDepartment(e.target.value)} aria-label="Département">
              <option value="">Tous les départements</option>
              {departments.map((d) => (
                <option key={d} value={d}>{d}</option>
              ))}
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
                {!emp.archived && <button onClick={() => onArchive(emp)}>Archiver</button>}
              </li>
            ))}
          </ul>
        </section>
      </div>
    </main>
  )
}
