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
      setError('')
      try {
        const result = await markNotificationRead({ id: n.id }, csrfToken)
        if (!result.success) {
          throw new Error(result.message || 'Unable to mark notification as read.')
        }
        setItems(current => current.map(item => (
          item.id === n.id ? { ...item, is_read: 1 } : item
        )))
        window.dispatchEvent(new Event('notifications:changed'))
      } catch (requestError) {
        setError(requestError.message || 'Unable to mark notification as read.')
        return
      }
    }
    navigate(`/question/${n.question_id}`)
  }

  async function markAll() {
    setError('')
    try {
      const result = await markNotificationRead({ all: true }, csrfToken)
      if (!result.success) {
        throw new Error(result.message || 'Unable to mark notifications as read.')
      }
      setItems(current => current.map(item => ({ ...item, is_read: 1 })))
      window.dispatchEvent(new Event('notifications:changed'))
    } catch (requestError) {
      setError(requestError.message || 'Unable to mark notifications as read.')
    }
  }

  async function remove(id) {
    setError('')
    try {
      const result = await deleteNotification(id, csrfToken)
      if (!result.success) {
        throw new Error(result.message || 'Unable to remove notification.')
      }
      setItems(current => current.filter(item => item.id !== id))
      window.dispatchEvent(new Event('notifications:changed'))
    } catch (requestError) {
      setError(requestError.message || 'Unable to remove notification.')
    }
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
          <p onClick={() => open(n)} style={{ cursor: 'pointer' }}>
            {n.message}
            {!Number(n.is_read) && <span className="notification-dot inline-notification-dot" aria-label="Unread" />}
          </p>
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
