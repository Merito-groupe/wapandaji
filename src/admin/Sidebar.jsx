import { useState } from 'react'
import { Link } from 'react-router-dom'
import { getSession } from '../data/store.js'

export default function Sidebar() {
  const [open, setOpen] = useState(true)
  const session = getSession() || {}

  const nom = session.noms_complet || session.agent_nom || 'Agent'
  const code = session.codeagent || session.agent_code || '000'
  const initial = (session.noms_complet || session.agent_nom || 'A').charAt(0).toUpperCase()

  return (
    <aside
      className={`flex flex-col bg-[#0f172a] h-screen transition-all duration-300 ease-in-out sticky top-0 border-r border-white/10 z-50 ${open ? 'w-64' : 'w-20'}`}
    >
      <div className="flex items-center justify-between h-20 px-4 border-b border-white/5">
        {open && (
          <div className="flex items-center">
            <img src="/assets/img/logoo.png" className="h-8 brightness-0 invert" alt="Wapandaji" />
            <span className="ml-3 text-white font-black uppercase tracking-tighter text-sm">Wapandaji Admin</span>
          </div>
        )}
        <button
          type="button"
          onClick={() => setOpen(!open)}
          className="p-2 rounded-xl bg-white/5 text-gray-400 hover:text-white hover:bg-[#b54d03] transition-colors mx-auto"
        >
          <i className={`fas ${open ? 'fa-angle-double-left' : 'fa-bars'}`}></i>
        </button>
      </div>

      <nav className="flex-grow mt-6 px-3 space-y-2 overflow-y-auto scrollbar-hide">
        <Link
          to="/admin/dashboard"
          className="flex items-center p-3 rounded-xl text-white bg-[#b54d03]/20 border border-[#b54d03]/30 group transition-all"
        >
          <div className="w-10 flex justify-center text-[#b54d03]">
            <i className="fas fa-th-large text-xl"></i>
          </div>
          {open && <span className="ml-3 font-bold text-sm">Dashboard</span>}
        </Link>

        {open && (
          <div className="pt-4 pb-2 px-3">
            <span className="text-[10px] font-black text-gray-500 uppercase tracking-widest">Gestion Contenu</span>
          </div>
        )}

        <Link
          to="/admin/publications"
          className="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all"
        >
          <div className="w-10 flex justify-center">
            <i className="fas fa-layer-group text-xl group-hover:text-[#62b647]"></i>
          </div>
          {open && <span className="ml-3 font-bold text-sm">Toutes les publications</span>}
        </Link>

        <Link
          to="/admin/ajouter_publication"
          className="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all"
        >
          <div className="w-10 flex justify-center">
            <i className="fas fa-plus-circle text-xl group-hover:text-[#62b647]"></i>
          </div>
          {open && <span className="ml-3 font-bold text-sm">Nouvelle Publication</span>}
        </Link>

        {open && (
          <div className="pt-4 pb-2 px-3">
            <span className="text-[10px] font-black text-gray-500 uppercase tracking-widest">Système</span>
          </div>
        )}

        <Link
          to="/admin/agents"
          className="flex items-center p-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-white group transition-all"
        >
          <div className="w-10 flex justify-center">
            <i className="fas fa-users-cog text-xl group-hover:text-[#62b647]"></i>
          </div>
          {open && <span className="ml-3 font-bold text-sm">Gestion Agents</span>}
        </Link>
      </nav>

      <div className="p-4 border-t border-white/5">
        <div className="flex items-center bg-white/5 p-2 rounded-2xl overflow-hidden">
          <div className="h-10 w-10 min-w-[40px] bg-[#62b647] rounded-xl flex items-center justify-center text-white font-black">
            {initial}
          </div>
          {open && (
            <div className="ml-3 truncate">
              <p className="text-xs text-white font-bold truncate">{nom}</p>
              <p className="text-[10px] text-gray-500 font-bold tracking-widest">{code}</p>
            </div>
          )}
        </div>

        <Link
          to="/admin/logout"
          className="mt-4 flex items-center p-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all"
        >
          <div className="w-10 flex justify-center">
            <i className="fas fa-power-off"></i>
          </div>
          {open && <span className="ml-3 text-xs font-black uppercase">Déconnexion</span>}
        </Link>
      </div>
    </aside>
  )
}
