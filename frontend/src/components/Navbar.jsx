
import { Link, useNavigate } from 'react-router-dom'
import { getAssetUrl, logoutUser } from '../../api.js'

function Navbar({ user, setUser, csrfToken, setCsrfToken }) {

  const navigate = useNavigate()

  async function logout() {

    try {
      const data = await logoutUser(csrfToken)
      if (!data.success) {
        alert(data.message || 'Unable to log out.')
        return
      }
      setUser(null)
      setCsrfToken(null)
      navigate('/login')
    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    }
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
                  src={getAssetUrl(user.profile_picture)}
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
