
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'

function Login({ setUser }) {

  const navigate = useNavigate()

  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')

  async function handleLogin(e) {

    e.preventDefault()

    try {

      const response = await fetch('/api?action=login', {
        method: 'POST',
        credentials: 'include',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email, password })
      })

      const data = await response.json()

      if (data.success) {

        setUser(data.user)

        alert('Welcome to PangutanaBai!')

        navigate('/')

      } else {

        alert(data.message)

      }

    } catch (error) {
      alert('Unable to connect to the server.')
    }
  }

  return (
    <div className="auth-container">

      <form className="auth-card" onSubmit={handleLogin}>

        <div className="auth-logo">
          Pangutana<span>Bai</span>
        </div>

        <h2>Welcome Back!</h2>

        <p>Log in to continue the conversation.</p>

        <label>Email Address</label>

        <input
          type="email"
          placeholder="Enter your email"
          value={email}
          onChange={e => setEmail(e.target.value)}
          required
        />

        <label>Password</label>

        <input
          type="password"
          placeholder="Enter your password"
          value={password}
          onChange={e => setPassword(e.target.value)}
          required
        />

        <button type="submit" className="primary-btn full-btn">
          Login
        </button>

        <div className="auth-footer">
          Don't have an account? <Link to="/register">Register</Link>
        </div>

      </form>

    </div>
  )
}

export default Login
