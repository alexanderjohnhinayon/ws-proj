
import { useEffect, useState } from 'react'
import { Routes, Route, Navigate, useLocation } from 'react-router-dom'

import Navbar from './components/Navbar'

import Home from './pages/Home'
import Login from './pages/Login'
import Register from './pages/Register'
import Question from './pages/Question'
import Profile from './pages/Profile'
import Saved from './pages/Saved'
import Notifications from './pages/Notifications'
import Admin from './pages/Admin'

import { getCurrentUser } from '../api.js'

function App() {
  const location = useLocation()

  const [user, setUser] = useState(null)
  const [csrfToken, setCsrfToken] = useState(null)
  const [loading, setLoading] = useState(true)

  async function checkSession() {
    try {

      const data = await getCurrentUser()

      if (data.success) {
        setUser(data.data?.user || null)
        setCsrfToken(data.data?.csrf_token || null)
      } else {
        setUser(null)
        setCsrfToken(null)
      }

    } catch (error) {
      console.error('Session error:', error)
      setUser(null)
      setCsrfToken(null)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    checkSession()
  }, [])

  const needsSession = ['/saved', '/notifications', '/admin'].includes(location.pathname)
  const isAuthRoute = ['/login', '/register'].includes(location.pathname)
  if (loading && needsSession) {
    return <div className="loading">Loading PangutanaBai...</div>
  }

  return (
    <div className="app-shell">
      {!isAuthRoute && (
        <Navbar
          user={user}
          setUser={setUser}
          csrfToken={csrfToken}
          setCsrfToken={setCsrfToken}
        />
      )}

      <div className={`app-content${isAuthRoute ? ' auth-only' : ''}`}>
        <Routes>

          <Route
            path="/"
            element={<Home user={user} csrfToken={csrfToken} />}
          />

          <Route
            path="/login"
            element={
              user
                ? <Navigate to="/" />
                : <Login
                    setUser={setUser}
                    setCsrfToken={setCsrfToken}
                  />
            }
          />

          <Route
            path="/register"
            element={
              user
                ? <Navigate to="/" />
                : <Register
                    setUser={setUser}
                    setCsrfToken={setCsrfToken}
                  />
            }
          />

          <Route
            path="/question/:id"
            element={<Question user={user} csrfToken={csrfToken} />}
          />

          <Route
            path="/profile/:id"
            element={
              <Profile
                user={user}
                setUser={setUser}
                csrfToken={csrfToken}
              />
            }
          />

          <Route
            path="/saved"
            element={<Saved user={user} csrfToken={csrfToken} />}
          />

          <Route
            path="/notifications"
            element={<Notifications csrfToken={csrfToken} />}
          />

          <Route
            path="/admin"
            element={<Admin user={user} csrfToken={csrfToken} />}
          />

          <Route
            path="*"
            element={<Navigate to="/" />}
          />
        </Routes>
      </div>
    </div>
  )
}

export default App
