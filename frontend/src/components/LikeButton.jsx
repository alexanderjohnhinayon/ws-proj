import { useEffect, useState } from 'react'
import { toggleLike } from '../../api.js'

function LikeButton({ targetType, targetId, initialLikeCount, initialLiked, user, csrfToken }) {
  const [liked, setLiked] = useState(Boolean(Number(initialLiked)))
  const [likeCount, setLikeCount] = useState(Number(initialLikeCount) || 0)
  const [pending, setPending] = useState(false)

  useEffect(() => {
    setLiked(Boolean(Number(initialLiked)))
    setLikeCount(Number(initialLikeCount) || 0)
  }, [initialLiked, initialLikeCount])

  async function handleToggle() {
    if (!user || pending) return

    setPending(true)
    try {
      const result = await toggleLike(targetType, targetId, !liked, csrfToken)
      if (!result.success) {
        throw new Error(result.message || 'Unable to update like.')
      }

      setLiked(Boolean(result.data.liked))
      setLikeCount(Number(result.data.like_count) || 0)
    } catch (error) {
      alert(error.message || 'Unable to update like.')
    } finally {
      setPending(false)
    }
  }

  return (
    <button
      type="button"
      className={`like-btn ${liked ? 'liked' : ''}`}
      onClick={handleToggle}
      disabled={!user || pending}
      aria-pressed={liked}
      title={user ? (liked ? 'Unlike' : 'Like') : 'Log in to like'}
    >
      <span aria-hidden="true">♥</span>
      <span>{liked ? 'Liked' : 'Like'}</span>
      <span className="like-count">{likeCount}</span>
    </button>
  )
}

export default LikeButton
