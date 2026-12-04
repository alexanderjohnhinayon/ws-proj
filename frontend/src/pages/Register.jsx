
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { registerUser } from '../../api.js'

function Register({ setUser, setCsrfToken }) {

  const navigate = useNavigate()

  const [form, setForm] = useState({
    username: '',
    email: '',
    password: '',
    confirmPassword: ''
  })
  const [error, setError] = useState('')
  const [submitting, setSubmitting] = useState(false)

  function handleChange(e) {
    setForm({
      ...form,
      [e.target.name]: e.target.value
    })
    setError('')
  }

  async function handleRegister(e) {

    e.preventDefault()
    setError('')

    const username = form.username.trim()
    const email = form.email.trim()

    if (form.password !== form.confirmPassword) {
      setError('Passwords do not match.')
      return
    }

    if (!/^[a-zA-Z0-9_]{3,30}$/.test(username)) {
      setError('Username must be 3-30 characters and contain only letters, numbers, and underscores.')
      return
    }

    if (form.password.length < 8 || form.password.length > 72) {
      setError('Password must be between 8 and 72 characters.')
      return
    }

    setSubmitting(true)

    try {
      const data = await registerUser({
        username,
        email,
        password: form.password
      })

      if (data.success) {
        if (setUser && data.data?.user) {
          setUser(data.data.user)
        }
        if (setCsrfToken && data.data?.csrf_token) {
          setCsrfToken(data.data.csrf_token)
        }
        navigate('/')
      } else {
        setError(data.message || 'Registration failed.')
      }

    } catch (error) {
      console.error('Registration error:', error)
      setError(error.message || 'Unable to connect to the server. Please try again.')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="auth-container">

      <form className="auth-card" onSubmit={handleRegister}>

        <div className="auth-logo">
          Pangutana<span>Bai</span>
        </div>

        <h2>Join the Community!</h2>

        <p>Create an account and start asking questions.</p>

        {error && (
          <div className="auth-error" role="alert">
            {error}
          </div>
        )}

        <label>Username</label>

        <input
          name="username"
          type="text"
          placeholder="Choose a username"
          value={form.username}
          onChange={handleChange}
          minLength={3}
          maxLength={30}
          pattern="[a-zA-Z0-9_]+"
          required
        />

        <label>Email Address</label>

        <input
          name="email"
          type="email"
          placeholder="Enter your email"
          value={form.email}
          onChange={handleChange}
          required
        />

        <label>Password</label>

        <input
          name="password"
          type="password"
          placeholder="At least 8 characters"
          value={form.password}
          onChange={handleChange}
          minLength={8}
          maxLength={72}
          required
        />

        <label>Confirm Password</label>

        <input
          name="confirmPassword"
          type="password"
          placeholder="Confirm your password"
          value={form.confirmPassword}
          onChange={handleChange}
          required
        />

        <button type="submit" className="primary-btn full-btn" disabled={submitting}>
          {submitting ? 'Creating Account...' : 'Create Account'}
        </button>

        <div className="auth-footer">
          Already have an account? <Link to="/login">Login</Link>
        </div>

      </form>

    </div>
  )
}

export default Register
