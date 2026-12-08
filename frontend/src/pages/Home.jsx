
import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import QuestionCard from '../components/QuestionCard'
import { createQuestion as postQuestion, getCategories, getQuestions } from '../../api.js'

function Home({ user, csrfToken }) {
  const navigate = useNavigate()
  const [searchParams] = useSearchParams()

  const [questions, setQuestions] = useState([])
  const [categories, setCategories] = useState([])
  const [title, setTitle] = useState('')
  const [description, setDescription] = useState('')
  const [categoryId, setCategoryId] = useState('')
  const [search, setSearch] = useState(searchParams.get('search') || '')
  const [showForm, setShowForm] = useState(false)
  const [sort, setSort] = useState('newest')
  const [error, setError] = useState('')
  const [categoryError, setCategoryError] = useState('')
  const [submitting, setSubmitting] = useState(false)
  const postingRef = useRef(false)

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

  async function loadCategories() {
    try {
      const data = await getCategories()
      if (!data.success) {
        throw new Error(data.message || 'Unable to load categories.')
      }
      setCategories(Array.isArray(data.data) ? data.data : [])
      setCategoryError('')
    } catch (requestError) {
      console.error(requestError)
      setCategoryError(requestError.message || 'Unable to load categories.')
    }
  }

  useEffect(() => {
    loadQuestions()
    loadCategories()
  }, [])

  async function createQuestion(e) {

    e.preventDefault()
    if (postingRef.current) return
    postingRef.current = true
    setSubmitting(true)

    try {
      const data = await postQuestion({ title, description, categoryId }, csrfToken)

      if (data.success) {
        setTitle('')
        setDescription('')
        setCategoryId('')
        setShowForm(false)
        navigate(`/question/${data.data.id}`)
      } else {
        alert(data.message)
      }
    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    } finally {
      postingRef.current = false
      setSubmitting(false)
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

              <select
                aria-label="Question category"
                value={categoryId}
                onChange={e => setCategoryId(e.target.value)}
                disabled={submitting || categories.length === 0}
                required
              >
                <option value="">Choose a category...</option>
                {categories.map(category => (
                  <option key={category.id} value={category.id}>{category.name}</option>
                ))}
              </select>
              {categoryError && <p className="auth-error" role="alert">{categoryError}</p>}

              <textarea
                placeholder="Provide more details about your question (optional)..."
                value={description}
                onChange={e => setDescription(e.target.value)}
                maxLength="10000"
              />

              <div className="form-buttons">

                <button
                  type="submit"
                  className="primary-btn"
                  disabled={submitting || categories.length === 0}
                >
                  {submitting ? 'Posting...' : 'Post Question'}
                </button>

                <button
                  type="button"
                  className="cancel-btn"
                  disabled={submitting}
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
