import { Navigate, Route, Routes } from 'react-router-dom'
import PublicLayout from './components/PublicLayout.jsx'
import Home from './pages/Home.jsx'
import APropos from './pages/APropos.jsx'
import Actions from './pages/Actions.jsx'
import Actualites from './pages/Actualites.jsx'
import Contact from './pages/Contact.jsx'
import FaireUnDon from './pages/FaireUnDon.jsx'
import Publications from './pages/Publications.jsx'
import Article from './pages/Article.jsx'
import Connexion from './pages/Connexion.jsx'
import NotFound from './pages/NotFound.jsx'
import AdminLayout from './admin/AdminLayout.jsx'
import Dashboard from './admin/Dashboard.jsx'
import AdminPublications from './admin/Publications.jsx'
import AjouterPublication from './admin/AjouterPublication.jsx'
import EditerPublication from './admin/EditerPublication.jsx'
import Logout from './admin/Logout.jsx'

export default function App() {
  return (
    <Routes>
      <Route element={<PublicLayout />}>
        <Route path="/" element={<Home />} />
        <Route path="/home" element={<Home />} />
        <Route path="/a_propos" element={<APropos />} />
        <Route path="/actions" element={<Actions />} />
        <Route path="/actualites" element={<Actualites />} />
        <Route path="/contact" element={<Contact />} />
        <Route path="/faire_un_don" element={<FaireUnDon />} />
        <Route path="/publications" element={<Publications />} />
      </Route>

      <Route path="/article" element={<Article />} />
      <Route path="/connexion" element={<Connexion />} />

      <Route path="/admin" element={<AdminLayout />}>
        <Route index element={<Navigate to="/admin/dashboard" replace />} />
        <Route path="dashboard" element={<Dashboard />} />
        <Route path="publications" element={<AdminPublications />} />
        <Route path="ajouter_publication" element={<AjouterPublication />} />
        <Route path="editer_publication" element={<EditerPublication />} />
        <Route path="logout" element={<Logout />} />
      </Route>

      <Route path="*" element={<NotFound />} />
    </Routes>
  )
}
