
import { useEffect, useState } from 'react'
import { useParams, Link, useNavigate } from 'react-router-dom'
import CommentCard from '../components/CommentCard'
import {
  createComment,
  deleteQuestion,
  getQuestion,
  isQuestionEdited,
  markQuestionEdited,
  updateQuestion,
  voteComment
} from '../../api.js'

function Question({ user, csrfToken }) {

  const { id } = useParams()
  const navigate = useNavigate()

  const [question, setQuestion] = useState(null)
  const [comments, setComments] = useState([])
  const [content, setContent] = useState('')
  const [error, setError] = useState('')
  const [actionError, setActionError] = useState('')
  const [editing, setEditing] = useState(false)
  const [editTitle, setEditTitle] = useState('')
  const [editDescription, setEditDescription] = useState('')
  const [savingQuestion, setSavingQuestion] = useState(false)

  async function loadQuestion() {

    try {
      const result = await getQuestion(id)

      if (result.success) {
        setQuestion(result.data.question)
        setComments(result.data.comments)
        setError('')
      } else {
        setError(result.message || 'Unable to load this discussion.')
      }
    } catch (requestError) {
      setError(requestError.message || 'Unable to connect to the server.')
    }
  }

  useEffect(() => {
    loadQuestion()
  }, [id])

  async function addComment(e) {

    e.preventDefault()

    try {
      const data = await createComment(id, content, csrfToken)

      if (data.success) {
        setContent('')
        await loadQuestion()
      } else {
        alert(data.message)
      }
    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    }
  }

  async function handleVote(commentId, value) {

    const comment = comments.find(
      c => Number(c.id) === Number(commentId)
    )

    if (!comment) return

    const currentVote = Number(comment.my_vote)

    const newVote = currentVote === value ? 0 : value

    try {
      const data = await voteComment(commentId, newVote, csrfToken)

      if (data.success) {
        await loadQuestion()
      } else {
        alert(data.message)
      }
    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    }
  }

  function startEditing() {
    setEditTitle(question.title)
    setEditDescription(question.description)
    setActionError('')
    setEditing(true)
  }

  async function saveQuestion(e) {
    e.preventDefault()
    setSavingQuestion(true)
    setActionError('')

    try {
      const result = await updateQuestion(
        id,
        { title: editTitle, description: editDescription },
        csrfToken
      )

      if (!result.success) {
        throw new Error(result.message || 'Unable to update question.')
      }

      markQuestionEdited(id)
      setQuestion(current => ({
        ...current,
        ...result.data.question,
        edited_at: result.data.question.edited_at || new Date().toISOString()
      }))
      setEditing(false)
    } catch (requestError) {
      setActionError(requestError.message || 'Unable to update question.')
    } finally {
      setSavingQuestion(false)
    }
  }

  async function removeQuestion() {
    if (!window.confirm('Delete this question and all of its answers? This cannot be undone.')) {
      return
    }

    setActionError('')
    try {
      const result = await deleteQuestion(id, csrfToken)
      if (!result.success) {
        throw new Error(result.message || 'Unable to delete question.')
      }
      navigate('/')
    } catch (requestError) {
      setActionError(requestError.message || 'Unable to delete question.')
    }
  }

  const isAuthor = user && Number(user.id) === Number(question?.author_id)

  if (!question && error) {
    return <div className="loading" role="alert">{error}</div>
  }

  if (!question) {
    return <div className="loading">Loading discussion...</div>
  }

  return (
    <main className="discussion-container">

      <Link to="/" className="back-link">
        ← Back to Discussions
      </Link>

      <div className="discussion-card">

        <div className="question-author">
          <span>Asked by</span>

          <Link to={`/profile/${question.author_id}`}>
            <strong>{question.username}</strong>
          </Link>

          <span className="question-date">
            {new Date(question.created_at).toLocaleString()}
          </span>
          {isQuestionEdited(question) && (
            <span className="edited-badge">Edited post</span>
          )}
        </div>

        {isAuthor && !editing && (
          <div className="form-buttons">
            <button type="button" className="primary-btn" onClick={startEditing}>
              Edit Question
            </button>
            <button type="button" className="cancel-btn" onClick={removeQuestion}>
              Delete Question
            </button>
          </div>
        )}

        {editing ? (
          <form className="question-form" onSubmit={saveQuestion}>
            <h2>Edit Question</h2>
            <input
              type="text"
              value={editTitle}
              onChange={e => setEditTitle(e.target.value)}
              maxLength={200}
              required
            />
            <textarea
              placeholder="Add more details (optional)"
              value={editDescription}
              onChange={e => setEditDescription(e.target.value)}
              maxLength={10000}
            />
            {actionError && <p className="auth-error" role="alert">{actionError}</p>}
            <div className="form-buttons">
              <button type="submit" className="primary-btn" disabled={savingQuestion}>
                {savingQuestion ? 'Saving...' : 'Save Changes'}
              </button>
              <button
                type="button"
                className="cancel-btn"
                onClick={() => {
                  setEditing(false)
                  setActionError('')
                }}
              >
                Cancel
              </button>
            </div>
          </form>
        ) : (
          <>
            {question.category && (
              <span className="question-category">{question.category}</span>
            )}
            <h1>{question.title}</h1>
            <p className="discussion-description">
              {question.description}
            </p>
          </>
        )}
        {actionError && !editing && (
          <p className="auth-error" role="alert">{actionError}</p>
        )}

      </div>

      <section className="answers-section">

        <h2>Community Answers ({comments.length})</h2>

        <p className="answers-subtitle">
          The most helpful answers appear first.
        </p>

        {user ? (

          <form className="answer-form" onSubmit={addComment}>

            <h3>Share Your Knowledge</h3>

            <textarea
              placeholder="Write your answer here..."
              value={content}
              onChange={e => setContent(e.target.value)}
              maxLength="5000"
              required
            />

            <button className="primary-btn">
              Post Answer
            </button>

          </form>

        ) : (

          <div className="login-notice">
            <Link to="/login">Log in</Link> to share your answer
            and vote on helpful comments.
          </div>

        )}

        <div className="comments-list">

          {comments.length > 0 ? (

            comments.map((comment, index) => (

              <div key={comment.id}>

                {index === 0 && Number(comment.score) > 0 && (
                  <div className="top-answer-badge">
                    ⭐ TOP ANSWER
                  </div>
                )}

                <CommentCard
                  comment={comment}
                  user={user}
                  onVote={handleVote}
                />

              </div>

            ))

          ) : (

            <div className="empty-state">
              <h3>No answers yet.</h3>
              <p>Be the first to help answer this question!</p>
            </div>

          )}

        </div>

      </section>

    </main>
  )
}

export default Question
