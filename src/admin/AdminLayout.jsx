import { Navigate, Outlet } from 'react-router-dom'
import { getSession } from '../data/store.js'
import Sidebar from './Sidebar.jsx'

export default function AdminLayout() {
  const session = getSession()

  if (!session) {
    return <Navigate to="/connexion" replace />
  }

  return (
    <div className="bg-[#f8fafc] flex min-h-screen font-sans">
      <Sidebar />
      <Outlet />
    </div>
  )
}
