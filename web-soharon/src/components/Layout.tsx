import { Link, Outlet } from 'react-router-dom'

export default function Layout() {
  return (
    <div className="site">
      <header className="site-header">
        <div className="container">
          <Link to="/" className="logo">Soharon</Link>
          <nav aria-label="Main">{/* nav links go here as pages are added */}</nav>
        </div>
      </header>
      <main className="site-main">
        <Outlet />
      </main>
      <footer className="site-footer">
        <div className="container">© {new Date().getFullYear()} Soharon Infotech</div>
      </footer>
    </div>
  )
}
