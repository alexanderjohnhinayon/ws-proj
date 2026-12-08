
import { useState } from 'react'
import { Link } from 'react-router-dom'
import { getAssetUrl, isQuestionEdited, toggleBookmark } from '../../api.js'
import LikeButton from './LikeButton'

function QuestionCard({ question, user, csrfToken, onUnsave }) {
  const [bookmarked, setBookmarked] = useState(Boolean(Number(question.bookmarked)))

  async function handleBookmark() {
    try {
      const result = await toggleBookmark(question.id, csrfToken)
      if (!result.success) {
        throw new Error(result.message || 'Unable to update saved posts.')
      }

      const isBookmarked = Boolean(result.data.bookmarked)
      setBookmarked(isBookmarked)
      if (!isBookmarked && onUnsave) onUnsave(question.id)
    } catch (error) {
      alert(error.message || 'Unable to update saved posts.')
    }
  }

  return (
    <div className="question-card">

      <div className="question-author">

        {question.profile_picture ? (
          <img
            src={getAssetUrl(question.profile_picture)}
            alt=""
            className="small-avatar"
          />
        ) : (
          <div className="small-avatar-placeholder">
            {question.username[0].toUpperCase()}
          </div>
        )}

        <span>{question.username}</span>

        <span className="question-date">
          {new Date(question.created_at).toLocaleDateString()}
        </span>
        {isQuestionEdited(question) && (
          <span className="edited-badge">Edited post</span>
        )}

      </div>

      {question.category && (
        <span className="question-category">{question.category}</span>
      )}

      <Link
        to={`/question/${question.id}`}
        className="question-title"
      >
        {question.title}
      </Link>

      <p className="question-description">
        {question.description}
      </p>

      <LikeButton
        targetType="post"
        targetId={question.id}
        initialLikeCount={question.like_count}
        initialLiked={question.liked}
        user={user}
        csrfToken={csrfToken}
      />
      {user && (
        <button
          type="button"
          className="save-btn"
          onClick={handleBookmark}
          aria-pressed={bookmarked}
        >
          {bookmarked ? 'Saved' : 'Save'}
        </button>
      )}

      <div className="question-footer">
        <Link to={`/question/${question.id}`}>
          <span>💬 {question.comment_count} Answers</span>
        </Link>

        <Link
          to={`/question/${question.id}`}
          className="answer-link"
        >
          View Discussion →
        </Link>
      </div>

    </div>
  )
}

export default QuestionCard
