
import { useEffect, useState } from 'react'
import { Routes, Route, Navigate } from 'react-router-dom'

import Navbar from './components/Navbar'

import Home from './pages/Home'
import Login from './pages/Login'
import Register from './pages/Register'
import Question from './pages/Question'
import Profile from './pages/Profile'

function App() {

  const [user, setUser] = useState(null)
  const [loading, setLoading] = useState(true)

  async function checkSession() {
    try {
      const response = await fetch('/api?action=me', {
        credentials: 'include'
      })

      const data = await response.json()

      setUser(data.success ? data.user : null)

    } catch (error) {
      console.error(error)
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    checkSession()
  }, [])

  if (loading) {
    return <div className="loading">Loading PangutanaBai...</div>
  }

  return (
    <>
      <Navbar user={user} setUser={setUser} />

      <Routes>

        <Route
          path="/"
          element={<Home user={user} />}
        />

        <Route
          path="/login"
          element={
            user
              ? <Navigate to="/" />
              : <Login setUser={setUser} />
          }
        />

        <Route
          path="/register"
          element={
            user
              ? <Navigate to="/" />
              : <Register />
          }
        />

        <Route
          path="/question/:id"
          element={<Question user={user} />}
        />

        <Route
          path="/profile/:id"
          element={<Profile user={user} setUser={setUser} />}
        />

        <Route
          path="*"
          element={<Navigate to="/" />}
        />

      </Routes>
    </>
  )
}

export default App
