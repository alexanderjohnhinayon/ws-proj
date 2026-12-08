
import { useEffect, useState } from 'react'
import { Link, useSearchParams } from 'react-router-dom'
import QuestionCard from '../components/QuestionCard'
import { createQuestion as postQuestion, getQuestions } from '../../api.js'

function Home({ user, csrfToken }) {
  const [searchParams] = useSearchParams()

  const [questions, setQuestions] = useState([])
  const [title, setTitle] = useState('')
  const [description, setDescription] = useState('')
  const [search, setSearch] = useState(searchParams.get('search') || '')
  const [showForm, setShowForm] = useState(false)
  const [sort, setSort] = useState('newest')
  const [error, setError] = useState('')

  useEffect(() => {
    setSearch(searchParams.get('search') || '')
    if (searchParams.get('create') === '1' && user) {
      setShowForm(true)
    }
  }, [searchParams, user])

  async function loadQuestions() {

    try {
      const data = await getQuestions()

      if (data.success) {
        setQuestions(Array.isArray(data.data) ? data.data : [])
        setError('')
      } else {
        setError(data.message || 'Unable to load discussions.')
      }

    } catch (error) {
      console.error(error)
      setError(error.message || 'Unable to connect to the server.')
    }
  }

  useEffect(() => {
    loadQuestions()
  }, [])

  async function createQuestion(e) {

    e.preventDefault()

    try {
      const data = await postQuestion({ title, description }, csrfToken)

      if (data.success) {
        setTitle('')
        setDescription('')
        setShowForm(false)
        await loadQuestions()
      } else {
        alert(data.message)
      }
    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    }
  }

  const filteredQuestions = questions
    .filter(q =>
      (q.title || '').toLowerCase().includes(search.toLowerCase()) ||
      (q.description || '').toLowerCase().includes(search.toLowerCase())
    )
    .sort((a, b) => {
      if (sort === 'oldest') {
        return new Date(a.created_at) - new Date(b.created_at)
      }
      if (sort === 'trending') {
        return Number(b.comment_count || 0) - Number(a.comment_count || 0)
      }

      return new Date(b.created_at) - new Date(a.created_at)
    })

  return (
    <main className="home-container">

      <section className="welcome-section">
        <img className="welcome-logo" src="/logo.png" alt="PangutanaBai" />
        <div className="welcome-copy">
          <h1>ASK. SHARE. LEARN TOGETHER.</h1>
          <p>A community where every question matters.</p>
        </div>
      </section>

      <div className="feed-toolbar">
        <button
          type="button"
          className={`trending-pill${sort === 'trending' ? ' selected' : ''}`}
          onClick={() => setSort(sort === 'trending' ? 'newest' : 'trending')}
          aria-pressed={sort === 'trending'}
        >
          <span aria-hidden="true">🔥</span> Trending
        </button>
      </div>

      <div className="home-layout">

        <section className="feed-section" id="explore">

          {!user && (
            <div className="login-notice">
              <p>Want to ask a question?</p>
              <Link to="/login">Log in</Link> or{' '}
              <Link to="/register">create an account</Link>.
            </div>
          )}

          {showForm && (
            <form className="question-form" onSubmit={createQuestion}>

              <h3>Ask the Community</h3>

              <input
                type="text"
                placeholder="What is your question?"
                value={title}
                onChange={e => setTitle(e.target.value)}
                maxLength="200"
                required
              />

              <textarea
                placeholder="Provide more details about your question..."
                value={description}
                onChange={e => setDescription(e.target.value)}
                maxLength="10000"
                required
              />

              <div className="form-buttons">

                <button type="submit" className="primary-btn">
                  Post Question
                </button>

                <button
                  type="button"
                  className="cancel-btn"
                  onClick={() => setShowForm(false)}
                >
                  Cancel
                </button>

              </div>

            </form>
          )}

          <div className="question-list">

            {error ? (
              <div className="empty-state" role="alert">
                <h3>Unable to load discussions.</h3>
                <p>{error}</p>
              </div>
            ) : filteredQuestions.length > 0 ? (

              filteredQuestions.map(question => (
                <QuestionCard
                  key={question.id}
                  question={question}
                  user={user}
                  csrfToken={csrfToken}
                />
              ))

            ) : (

              <div className="empty-state">
                <h3>No discussions found.</h3>
                <p>Be the first to start a conversation!</p>
              </div>

            )}

          </div>

        </section>

        <aside className="sidebar">

          <div className="sidebar-card">

            <h3>About PangutanaBai</h3>

            <p>
              PangutanaBai is a community discussion platform
              where everyone can ask questions and share
              helpful knowledge.
            </p>

          </div>

          <div className="sidebar-card">

            <h3>Community Guidelines</h3>

            <ul>
              <li>Be respectful.</li>
              <li>Share helpful answers.</li>
              <li>Respect different opinions.</li>
              <li>Keep discussions meaningful.</li>
            </ul>

          </div>

        </aside>

      </div>

    </main>
  )
}

export default Home
