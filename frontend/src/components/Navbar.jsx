
import { Link, useNavigate } from 'react-router-dom'

function Navbar({ user, setUser }) {

  const navigate = useNavigate()

  async function logout() {

    await fetch('/api?action=logout', {
      method: 'POST',
      credentials: 'include'
    })

    setUser(null)
    navigate('/login')
  }

  return (
    <nav className="navbar">

      <Link to="/" className="logo">
        Pangutana<span>Bai</span>
      </Link>

      <div className="nav-links">

        <Link to="/">Home</Link>

        {user ? (
          <>
            <Link to={`/profile/${user.id}`} className="nav-profile">
              {user.profile_picture ? (
                <img
                  src={'/' + user.profile_picture}
                  alt="Profile"
                  className="nav-avatar"
                />
              ) : (
                <span className="nav-avatar-placeholder">
                  {user.username[0].toUpperCase()}
                </span>
              )}

              {user.username}
            </Link>

            <button className="logout-btn" onClick={logout}>
              Logout
            </button>
          </>
        ) : (
          <>
            <Link to="/login">Login</Link>
            <Link to="/register" className="nav-register">
              Join Now
            </Link>
          </>
        )}

      </div>

    </nav>
  )
}

export default Navbar
