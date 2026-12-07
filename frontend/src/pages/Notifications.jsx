import { useEffect, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { deleteNotification, getNotifications, markNotificationRead } from '../../api.js'

function Notifications({ csrfToken }) {
  const [items, setItems] = useState([])
  const [unreadOnly, setUnreadOnly] = useState(false)
  const [error, setError] = useState('')
  const navigate = useNavigate()

  useEffect(() => {
    getNotifications()
      .then(d => (d.success ? setItems(d.data) : setError(d.message)))
      .catch(e => setError(e.message))
  }, [])

  async function open(n) {
    if (!Number(n.is_read)) {
      await markNotificationRead({ id: n.id }, csrfToken).catch(() => {})
    }
    navigate(`/question/${n.question_id}`)
  }

  async function markAll() {
    const d = await markNotificationRead({ all: true }, csrfToken)
    if (d.success) setItems(items.map(n => ({ ...n, is_read: 1 })))
  }

  async function remove(id) {
    const d = await deleteNotification(id, csrfToken)
    if (d.success) setItems(items.filter(n => n.id !== id))
  }

  const shown = items.filter(n => !unreadOnly || !Number(n.is_read))

  return (
    <main className="home-container">
      <h2>Notifications</h2>
      <div className="tabs">
        <button className={!unreadOnly ? 'tab active' : 'tab'} onClick={() => setUnreadOnly(false)}>All</button>
        <button className={unreadOnly ? 'tab active' : 'tab'} onClick={() => setUnreadOnly(true)}>Unread</button>
        <button className="tab" onClick={markAll}>Mark all as read</button>
      </div>
      {error && <div className="empty-state" role="alert"><p>{error}</p></div>}
      {!error && shown.length === 0 && (
        <div className="empty-state"><h3>You're all caught up.</h3><p>New answers to your posts will show here.</p></div>
      )}
      {shown.map(n => (
        <div key={n.id} className="question-card" style={{ borderLeft: Number(n.is_read) ? undefined : '4px solid #4656A6' }}>
          <p onClick={() => open(n)} style={{ cursor: 'pointer' }}>{n.message}</p>
          <div className="question-footer">
            <span className="question-date">{new Date(n.created_at).toLocaleString()}</span>
            <button className="save-btn" onClick={() => remove(n.id)}>Remove</button>
          </div>
        </div>
      ))}
    </main>
  )
}

export default Notifications
