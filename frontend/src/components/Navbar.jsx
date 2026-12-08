import { useEffect, useState } from 'react'
import { Link, NavLink, useLocation, useNavigate } from 'react-router-dom'
import { getAssetUrl, getNotifications, logoutUser } from '../../api.js'

const navigationItems = [
  { to: '/#explore', label: 'Explore', icon: 'search' },
  { to: '/saved', label: 'Saved', icon: 'bookmark' },
  { to: '/notifications', label: 'Notifications', icon: 'bell' }
]

function Icon({ name }) {
  const attributes = {
    viewBox: '0 0 24 24',
    fill: 'none',
    stroke: 'currentColor',
    strokeWidth: 1.7,
    strokeLinecap: 'round',
    strokeLinejoin: 'round',
    'aria-hidden': true,
    focusable: false
  }

  if (name === 'home') {
    return <svg {...attributes}><path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-6h6v6" /></svg>
  }
  if (name === 'search') {
    return <svg {...attributes}><circle cx="10.8" cy="10.8" r="6.8" /><path d="m16 16 5 5" /></svg>
  }
  if (name === 'bookmark') {
    return <svg {...attributes}><path d="M6 3.5h12v17l-6-4-6 4z" /></svg>
  }
  if (name === 'bell') {
    return <svg {...attributes}><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" /></svg>
  }
  if (name === 'profile') {
    return <svg {...attributes}><circle cx="12" cy="8" r="3.5" /><path d="M4.5 21a7.5 7.5 0 0 1 15 0" /></svg>
  }
  if (name === 'sun') {
    return <svg {...attributes}><circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" /></svg>
  }
  return <svg {...attributes}><path d="M20.5 15.3A8.8 8.8 0 0 1 8.7 3.5 8.9 8.9 0 1 0 20.5 15.3Z" /></svg>
}

function Navbar({ user, setUser, csrfToken, setCsrfToken }) {
  const navigate = useNavigate()
  const location = useLocation()
  const [search, setSearch] = useState('')
  const [darkMode, setDarkMode] = useState(false)
  const [hasUnreadNotifications, setHasUnreadNotifications] = useState(false)

  useEffect(() => {
    setSearch(new URLSearchParams(location.search).get('search') || '')
  }, [location.search])

  useEffect(() => {
    document.body.classList.toggle('dark-theme', darkMode)
    return () => document.body.classList.remove('dark-theme')
  }, [darkMode])

  useEffect(() => {
    if (!user) {
      setHasUnreadNotifications(false)
      return
    }

    let active = true
    async function refreshUnreadNotifications() {
      try {
        const result = await getNotifications()
        if (!result.success) {
          throw new Error(result.message || 'Unable to load notifications.')
        }
        if (active) {
          setHasUnreadNotifications(
            result.data.some(notification => !Number(notification.is_read))
          )
        }
      } catch (error) {
        console.error('Notification indicator error:', error)
      }
    }

    refreshUnreadNotifications()
    const intervalId = window.setInterval(refreshUnreadNotifications, 30000)
    window.addEventListener('notifications:changed', refreshUnreadNotifications)

    return () => {
      active = false
      window.clearInterval(intervalId)
      window.removeEventListener('notifications:changed', refreshUnreadNotifications)
    }
  }, [user?.id, location.pathname])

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

  function submitSearch(event) {
    event.preventDefault()
    const query = search.trim()
    navigate(query ? `/?search=${encodeURIComponent(query)}` : '/')
  }

  function createPost() {
    navigate(user ? '/?create=1' : '/login')
  }

  return (
    <>
      <aside className="sidebar-nav">
        <Link to="/" className="sidebar-brand" aria-label="PangutanaBai home">
          <img src="/logo-circle.png" alt="PangutanaBai" />
        </Link>

        <nav className="sidebar-links" aria-label="Main navigation">
          {navigationItems.map(item => (
            <NavLink
              key={item.label}
              to={item.to}
              end={item.end}
              className={({ isActive }) => `sidebar-link${isActive ? ' active' : ''}`}
              onClick={item.label === 'Explore' ? event => {
                if (location.pathname === '/') {
                  event.preventDefault()
                  document.getElementById('explore')?.scrollIntoView({ behavior: 'smooth' })
                }
              } : undefined}
            >
              <span className="sidebar-icon">
                <Icon name={item.icon} />
                {item.label === 'Notifications' && hasUnreadNotifications && (
                  <span className="notification-dot" aria-hidden="true" />
                )}
              </span>
              <span>{item.label}</span>
            </NavLink>
          ))}

          {user ? (
            <NavLink
              to={`/profile/${user.id}`}
              className={({ isActive }) => `sidebar-link${isActive ? ' active' : ''}`}
            >
              <span className="sidebar-icon"><Icon name="profile" /></span>
              <span>Profile</span>
            </NavLink>
          ) : (
            <NavLink
              to="/login"
              className={({ isActive }) => `sidebar-link${isActive ? ' active' : ''}`}
            >
              <span className="sidebar-icon"><Icon name="profile" /></span>
              <span>Profile</span>
            </NavLink>
          )}

          {user?.role === 'admin' && (
            <NavLink
              to="/admin"
              className={({ isActive }) => `sidebar-link${isActive ? ' active' : ''}`}
            >
              <span className="sidebar-icon"><Icon name="profile" /></span>
              <span>Admin</span>
            </NavLink>
          )}
        </nav>

        <button className="create-post-btn" onClick={createPost}>
          <span aria-hidden="true">+</span>
          <span>Create Post</span>
        </button>
      </aside>

      <header className="topbar">
        <form className="topbar-search" onSubmit={submitSearch} role="search">
          <span><Icon name="search" /></span>
          <input
            type="search"
            aria-label="Search questions and discussions"
            placeholder="Search Questions, Discussions..."
            value={search}
            onChange={event => setSearch(event.target.value)}
          />
        </form>

        <div className="topbar-actions">
          <button
            className="topbar-icon theme-toggle"
            type="button"
            aria-label={darkMode ? 'Switch to light mode' : 'Switch to dark mode'}
            onClick={() => setDarkMode(!darkMode)}
          >
            <Icon name={darkMode ? 'sun' : 'moon'} />
          </button>
          <Link
            className="topbar-icon notification-bell"
            to="/notifications"
            aria-label={hasUnreadNotifications ? 'Notifications (unread)' : 'Notifications'}
          >
            <Icon name="bell" />
            {hasUnreadNotifications && <span className="notification-dot" aria-hidden="true" />}
          </Link>
          {user ? (
            <Link
              className="topbar-profile"
              to={`/profile/${user.id}`}
              aria-label="Your profile"
            >
              {user.profile_picture ? (
                <img src={getAssetUrl(user.profile_picture)} alt="" />
              ) : (
                <span>{user.username?.[0]?.toUpperCase() || 'U'}</span>
              )}
            </Link>
          ) : (
            <Link className="topbar-profile" to="/login" aria-label="Log in">
              <Icon name="profile" />
            </Link>
          )}
          {user && (
            <button className="topbar-logout" type="button" onClick={logout}>
              Logout
            </button>
          )}
        </div>
      </header>
    </>
  )
}

export default Navbar
