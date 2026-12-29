import { useEffect } from 'react'
import { Navigate } from 'react-router-dom'
import { logout } from '../data/store.js'

export default function Logout() {
  useEffect(() => {
    logout()
  }, [])

  return <Navigate to="/connexion" replace />
}
