
import { getAssetUrl } from '../../api.js'

function CommentCard({ comment, user, onVote }) {

  return (
    <div className="comment-card">

      <div className="comment-user">

        {comment.profile_picture ? (
          <img
            src={getAssetUrl(comment.profile_picture)}
            alt=""
            className="small-avatar"
          />
        ) : (
          <div className="small-avatar-placeholder">
            {comment.username[0].toUpperCase()}
          </div>
        )}

        <div>
          <strong>{comment.username}</strong>
          <p className="comment-date">
            {new Date(comment.created_at).toLocaleString()}
          </p>
        </div>

      </div>

      <p className="comment-content">
        {comment.content}
      </p>

      <div className="vote-container">

        <button
          className={Number(comment.my_vote) === 1 ? 'voted' : ''}
          disabled={!user}
          onClick={() => onVote(comment.id, 1)}
          title="Upvote this answer"
        >
          ▲
        </button>

        <strong className="vote-score">
          {comment.score}
        </strong>

        <button
          className={Number(comment.my_vote) === -1 ? 'downvoted' : ''}
          disabled={!user}
          onClick={() => onVote(comment.id, -1)}
          title="Downvote this answer"
        >
          ▼
        </button>

        <span className="helpful-label">Helpful votes</span>

      </div>

    </div>
  )
}

export default CommentCard
