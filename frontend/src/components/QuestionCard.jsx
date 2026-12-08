
import { Link } from 'react-router-dom'
import { getAssetUrl } from '../../api.js'

function QuestionCard({ question }) {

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

      </div>

      <Link
        to={`/question/${question.id}`}
        className="question-title"
      >
        {question.title}
      </Link>

      <p className="question-description">
        {question.description}
      </p>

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
