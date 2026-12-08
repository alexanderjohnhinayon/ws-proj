import { useEffect, useState } from 'react'
import { Navigate } from 'react-router-dom'
import { generateAiPost, getAiSettings, getReports, resolveReport, saveAiSettings } from '../../api.js'

function Admin({ user, csrfToken }) {
  const [settings, setSettings] = useState(null)
  const [logs, setLogs] = useState([])
  const [message, setMessage] = useState('')
  const [reports, setReports] = useState([])

  async function load() {
    try {
      const d = await getAiSettings()
      if (d.success) { setSettings(d.data.settings); setLogs(d.data.logs) }
      else setMessage(d.message)
    } catch (e) { setMessage(e.message) }
  }

  async function loadReports() {
    try {
      const d = await getReports()
      if (d.success) setReports(d.data)
    } catch (e) { setMessage(e.message) }
  }

  async function resolve(id, remove) {
    if (remove && !window.confirm('Permanently remove the reported content?')) return
    try {
      const d = await resolveReport(id, remove, csrfToken)
      setMessage(d.message)
      loadReports()
    } catch (e) { setMessage(e.message) }
  }

  useEffect(() => { load(); loadReports() }, [])

  if (!user || user.role !== 'admin') return <Navigate to="/" />

  async function save() {
    const d = await saveAiSettings({
      posts_enabled: Boolean(Number(settings.posts_enabled)),
      auto_replies_enabled: Boolean(Number(settings.auto_replies_enabled)),
      daily_post_limit: Number(settings.daily_post_limit),
      replies_per_question: Number(settings.replies_per_question)
    }, csrfToken)
    setMessage(d.message)
  }

  async function generate() {
    try {
      const d = await generateAiPost(csrfToken)
      setMessage(d.message)
      load()
    } catch (e) { setMessage(e.message) }
  }

  if (!settings) return <main className="home-container"><p>{message || 'Loading...'}</p></main>

  const set = (k, v) => setSettings({ ...settings, [k]: v })

  return (
    <main className="home-container">
      <h2>AI Community Management</h2>
      {message && <p role="status">{message}</p>}
      <div className="sidebar-card">
        <label><input type="checkbox" checked={Boolean(Number(settings.posts_enabled))}
          onChange={e => set('posts_enabled', e.target.checked ? 1 : 0)} /> AI posts enabled</label><br />
        <label><input type="checkbox" checked={Boolean(Number(settings.auto_replies_enabled))}
          onChange={e => set('auto_replies_enabled', e.target.checked ? 1 : 0)} /> Automatic AI replies</label><br />
        <label>Daily post limit <input type="number" min="0" max="50" value={settings.daily_post_limit}
          onChange={e => set('daily_post_limit', e.target.value)} /></label><br />
        <label>Replies per question (random 2-5; set 0 to disable) <input type="number" min="0" max="5" value={settings.replies_per_question}
          onChange={e => set('replies_per_question', e.target.value)} /></label>
        <div className="form-buttons">
          <button className="primary-btn" onClick={save}>Save settings</button>
          <button className="primary-btn" onClick={generate}>Generate AI post now</button>
        </div>
      </div>
      <div className="sidebar-card">
        <h3>Reports</h3>
        {reports.length === 0 ? <p>No reports.</p> : reports.map(r => (
          <div key={r.id} style={{ marginBottom: 12 }}>
            <strong>{r.status === 'open' ? 'Open' : 'Resolved'}</strong> · {r.reporter}: {r.reason}
            <p>{r.content_preview || '(content already removed)'}</p>
            {r.status === 'open' && (
              <div className="form-buttons">
                <button className="primary-btn" onClick={() => resolve(r.id, false)}>Dismiss</button>
                <button className="cancel-btn" onClick={() => resolve(r.id, true)}>Remove content</button>
              </div>
            )}
          </div>
        ))}
      </div>
      <div className="sidebar-card">
        <h3>Activity log</h3>
        {logs.length === 0 ? <p>No AI activity yet.</p> : (
          <ul>{logs.map(l => (
            <li key={l.id}>{l.display_name} · {l.action} · post #{l.question_id} · {l.trigger_source} · {new Date(l.created_at).toLocaleString()}</li>
          ))}</ul>
        )}
      </div>
    </main>
  )
}

export default Admin
