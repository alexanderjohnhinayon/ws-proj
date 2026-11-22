
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'

function Register() {

  const navigate = useNavigate()

  const [form, setForm] = useState({
    username: '',
    email: '',
    password: '',
    confirmPassword: ''
  })

  function handleChange(e) {

    setForm({
      ...form,
      [e.target.name]: e.target.value
    })

  }

  async function handleRegister(e) {

    e.preventDefault()

    if (form.password !== form.confirmPassword) {
      alert('Passwords do not match!')
      return
    }

    if (form.password.length < 8) {
      alert('Password must be at least 8 characters.')
      return
    }

    try {

      const response = await fetch('/api?action=register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          username: form.username,
          email: form.email,
          password: form.password
        })
      })

      const data = await response.json()

      if (data.success) {

        alert('Account created successfully! You can now log in.')

        navigate('/login')

      } else {

        alert(data.message)

      }

    } catch (error) {
      alert('Unable to connect to the server.')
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

        <label>Username</label>

        <input
          name="username"
          type="text"
          placeholder="Choose a username"
          value={form.username}
          onChange={handleChange}
          maxLength="50"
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

        <button type="submit" className="primary-btn full-btn">
          Create Account
        </button>

        <div className="auth-footer">
          Already have an account? <Link to="/login">Login</Link>
        </div>

      </form>

    </div>
  )
}

export default Register
