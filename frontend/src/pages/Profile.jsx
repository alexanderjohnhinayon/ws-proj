
import { useEffect, useState } from 'react'
import { useParams, Link } from 'react-router-dom'
import { getAssetUrl, getProfile, isQuestionEdited, updateProfile as saveProfile } from '../../api.js'

function Profile({ user, setUser, csrfToken }) {
  const { id } = useParams()

  const [profile, setProfile] = useState(null)
  const [questions, setQuestions] = useState([])
  const [editing, setEditing] = useState(false)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  const [bio, setBio] = useState('')
  const [credentials, setCredentials] = useState('')
  const [picture, setPicture] = useState(null)

  async function loadProfile() {
    setLoading(true)
    setError('')

    try {
      const data = await getProfile(id)
      if (!data.success) throw new Error(data.message || 'Unable to load profile.')

      setProfile(data.data.user)
      setQuestions(data.data.questions || [])

      setBio(data.data.user.bio || '')
      setCredentials(data.data.user.credentials || '')

    } catch (err) {
      console.error('Profile loading error:', err)
      setError(err.message || 'Unable to load profile.')
      setProfile(null)

    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    if (id) loadProfile()
  }, [id])

  async function updateProfile(e) {
    e.preventDefault()

    const formData = new FormData()

    formData.append('bio', bio)
    formData.append('credentials', credentials)

    if (picture) {
      formData.append('profile_picture', picture)
    }

    try {
      const data = await saveProfile(formData, csrfToken)
      if (!data.success) throw new Error(data.message || 'Profile update failed.')

      setProfile(data.data.user)

      if (user && Number(user.id) === Number(id)) {
        setUser(data.data.user)
      }

      setPicture(null)
      setEditing(false)

      alert('Profile updated successfully!')

      await loadProfile()

    } catch (err) {
      console.error('Profile update error:', err)
      alert(err.message || 'Unable to update profile.')
    }
  }

  if (loading) {
    return <div className="loading">Loading profile...</div>
  }

  if (error || !profile) {
    return (
      <div className="empty-state">
        <p>{error || 'Profile not found.'}</p>
        <button className="primary-btn" onClick={loadProfile}>
          Try Again
        </button>
      </div>
    )
  }

  const isOwner = user && Number(user.id) === Number(id)

  return (
    <main className="profile-container">

      <div className="profile-card">

        <div className="profile-header">

          {profile.profile_picture ? (
            <img
              src={getAssetUrl(profile.profile_picture)}
              alt="Profile"
              className="profile-avatar"
            />
          ) : (
            <div className="profile-avatar-placeholder">
              {profile.username?.[0]?.toUpperCase() || '?'}
            </div>
          )}

          <div className="profile-info">
            <h1>{profile.username}</h1>

            <p className="credentials">
              {profile.credentials || 'Community Member'}
            </p>

            <p>
              Member since {
                profile.created_at
                  ? new Date(profile.created_at).toLocaleDateString()
                  : 'Unknown'
              }
            </p>
          </div>

          {isOwner && (
            <button
              className="primary-btn"
              onClick={() => setEditing(!editing)}
            >
              {editing ? 'Cancel' : 'Edit Profile'}
            </button>
          )}

        </div>

        <div className="profile-bio">
          <h3>About Me</h3>
          <p>{profile.bio || 'This user has not added a bio yet.'}</p>
        </div>

        {editing && isOwner && (
          <form className="profile-edit-form" onSubmit={updateProfile}>

            <h3>Edit Your Profile</h3>

            <label>Profile Picture</label>

            <input
              type="file"
              accept="image/jpeg,image/png,image/webp"
              onChange={e => setPicture(e.target.files[0] || null)}
            />

            <small>
              Accepted formats: JPG, PNG, WEBP. Maximum 2MB.
            </small>

            <label>Credentials / Background</label>

            <input
              type="text"
              placeholder="Example: BSIT Student, Web Developer"
              value={credentials}
              onChange={e => setCredentials(e.target.value)}
              maxLength={255}
            />

            <label>Biography</label>

            <textarea
              placeholder="Tell the community about yourself..."
              value={bio}
              onChange={e => setBio(e.target.value)}
              maxLength={1000}
            />

            <button className="primary-btn" type="submit">
              Save Changes
            </button>

          </form>
        )}

      </div>

      <section className="profile-questions">

        <h2>Questions by {profile.username}</h2>

        {questions.length > 0 ? (
          questions.map(q => (
            <div className="question-card" key={q.id}>

              <Link
                to={`/question/${q.id}`}
                className="question-title"
              >
                {q.title}
              </Link>
              {isQuestionEdited(q) && <span className="edited-badge">Edited post</span>}

              <p className="question-description">
                {q.description}
              </p>

              <span>💬 {q.comment_count || 0} Answers</span>

            </div>
          ))
        ) : (
          <div className="empty-state">
            <p>No questions posted yet.</p>
          </div>
        )}

      </section>

    </main>
  )
}

export default Profile
