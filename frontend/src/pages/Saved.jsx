import { useEffect, useState } from 'react'
import QuestionCard from '../components/QuestionCard'
import { getSavedPosts } from '../../api.js'

function Saved({ user, csrfToken }) {
  const [posts, setPosts] = useState([])
  const [filter, setFilter] = useState('all')
  const [error, setError] = useState('')

  useEffect(() => {
    getSavedPosts()
      .then(d => (d.success ? setPosts(d.data) : setError(d.message)))
      .catch(e => setError(e.message))
  }, [])

  const shown = posts.filter(p => filter === 'all' || p.post_type === filter)

  return (
    <main className="home-container">
      <h2>Saved Posts</h2>
      <div className="tabs">
        {['all', 'question', 'discussion'].map(t => (
          <button key={t} className={filter === t ? 'tab active' : 'tab'} onClick={() => setFilter(t)}>
            {t === 'all' ? 'All' : t === 'question' ? 'Saved Questions' : 'Saved Discussions'}
          </button>
        ))}
      </div>
      {error && <div className="empty-state" role="alert"><p>{error}</p></div>}
      {!error && shown.length === 0 && (
        <div className="empty-state"><h3>Nothing saved yet.</h3><p>Tap Save on a post to find it here later.</p></div>
      )}
      {shown.map(q => (
        <QuestionCard key={q.id} question={q} user={user} csrfToken={csrfToken}
          onUnsave={id => setPosts(posts.filter(p => p.id !== id))} />
      ))}
    </main>
  )
}

export default Saved
