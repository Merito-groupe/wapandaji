import { useState } from 'react'
import { Link, useSearchParams } from 'react-router-dom'
import { deletePublication, getPublications, getSession } from '../data/store.js'

function formatDate(value) {
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return ''
  const day = String(date.getDate()).padStart(2, '0')
  const month = String(date.getMonth() + 1).padStart(2, '0')
  return `${day}/${month}/${date.getFullYear()}`
}

function sortByDateDesc(list) {
  return [...list].sort((a, b) => new Date(b.date_publication) - new Date(a.date_publication))
}

export default function Publications() {
  const [searchParams] = useSearchParams()
  const [publications, setPublications] = useState(() => sortByDateDesc(getPublications()))
  const session = getSession()

  const success = searchParams.get('success')
  const updated = searchParams.get('updated')

  let successMessage = ''
  if (success) successMessage = 'Publication ajoutée avec succès.'
  else if (updated) successMessage = 'Publication mise à jour avec succès.'

  const getAuteur = (pub) => {
    if (pub.auteur) return pub.auteur
    if (pub.auteur_id && session && String(pub.auteur_id) === String(session.codeagent)) {
      return session.noms_complet
    }
    return pub.auteur_id || ''
  }

  const handleDelete = (pub) => {
    const confirmed = window.confirm(
      'Êtes-vous sûr de vouloir supprimer cette publication ainsi que ses fichiers ?'
    )
    if (!confirmed) return
    deletePublication(pub.id)
    setPublications((prev) => prev.filter((item) => String(item.id) !== String(pub.id)))
  }

  return (
    <main className="flex-grow p-8">
      <header className="flex justify-between items-center mb-10">
        <div>
          <h1 className="text-3xl font-black text-gray-800 uppercase tracking-tighter">Publications</h1>
          <p className="text-gray-500">Gérez vos articles, vidéos et documents PDF.</p>
        </div>
        <Link
          to="/admin/ajouter_publication"
          className="bg-[#b54d03] text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-orange-900/20 hover:bg-[#62b647] transition-all"
        >
          <i className="fas fa-plus mr-2"></i> NOUVELLE PUBLICATION
        </Link>
      </header>

      {successMessage && (
        <div className="bg-[#62b647] text-white p-4 rounded-xl mb-6">
          <i className="fas fa-check-circle mr-2"></i>
          {successMessage}
        </div>
      )}

      <div className="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <table className="w-full text-left">
          <thead className="bg-gray-50 border-b border-gray-100">
            <tr>
              <th className="p-5 text-xs font-black uppercase text-gray-400">Date</th>
              <th className="p-5 text-xs font-black uppercase text-gray-400">Titre</th>
              <th className="p-5 text-xs font-black uppercase text-gray-400">Type</th>
              <th className="p-5 text-xs font-black uppercase text-gray-400">Auteur</th>
              <th className="p-5 text-xs font-black uppercase text-gray-400 text-right">Actions</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-gray-50">
            {publications.map((pub) => (
              <tr key={pub.id} className="hover:bg-gray-50/50 transition">
                <td className="p-5 text-sm text-gray-500">{formatDate(pub.date_publication)}</td>
                <td className="p-5 font-bold text-gray-800">{pub.titre}</td>
                <td className="p-5">
                  <span className="px-3 py-1 bg-orange-50 text-[#b54d03] rounded-full text-[10px] font-black uppercase">
                    {pub.type_contenu}
                  </span>
                </td>
                <td className="p-5 text-sm text-gray-600">{getAuteur(pub)}</td>
                <td className="p-5 text-right space-x-2">
                  <Link
                    to={`/admin/editer_publication?id=${pub.id}`}
                    className="inline-block p-2 text-blue-500 hover:bg-blue-50 rounded-lg"
                  >
                    <i className="fas fa-edit"></i>
                  </Link>
                  <button
                    type="button"
                    onClick={() => handleDelete(pub)}
                    className="text-red-500 hover:text-red-700"
                  >
                    <i className="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </main>
  )
}
