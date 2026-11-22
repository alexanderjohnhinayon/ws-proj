
import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import CommentCard from '../components/CommentCard'

function Question({ user }) {

  const { id } = useParams()

  const [question, setQuestion] = useState(null)
  const [comments, setComments] = useState([])
  const [content, setContent] = useState('')

  async function loadQuestion() {

    const response = await fetch(
      `/api?action=question&id=${id}`,
      { credentials: 'include' }
    )

    const data = await response.json()

    if (data.success) {
      setQuestion(data.question)
      setComments(data.comments)
    }
  }

  useEffect(() => {
    loadQuestion()
  }, [id])

  async function addComment(e) {

    e.preventDefault()

    const response = await fetch('/api?action=create_comment', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        question_id: id,
        content
      })
    })

    const data = await response.json()

    if (data.success) {
      alert(data.message)
      setContent('')
      loadQuestion()
    } else {
      alert(data.message)
    }
  }

  async function handleVote(commentId, value) {

    const comment = comments.find(
      c => Number(c.id) === Number(commentId)
    )

    if (!comment) return

    const currentVote = Number(comment.my_vote)

    const newVote = currentVote === value ? 0 : value

    const response = await fetch('/api?action=vote', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        comment_id: commentId,
        vote_value: newVote
      })
    })

    const data = await response.json()

    if (data.success) {
      loadQuestion()
    } else {
      alert(data.message)
    }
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
        </div>

        <h1>{question.title}</h1>

        <p className="discussion-description">
          {question.description}
        </p>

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
