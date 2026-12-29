import { useState } from 'react'
import { Link } from 'react-router-dom'

export default function Navbar() {
  const [open, setOpen] = useState(false)

  return (
    <>
      <style>{`
        /* --- DROPDOWN DESKTOP --- */
        @media (min-width: 1024px) {
          .dropdown-menu { display: block; visibility: hidden; opacity: 0; transform: translateY(10px) scale(0.98); transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); pointer-events: none; }
          .dropdown-container::after { content: ""; position: absolute; top: 100%; left: 0; width: 100%; height: 10px; }
          .dropdown-container:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translateY(0) scale(1); pointer-events: auto; }
        }
        .nav-link { position: relative; transition: color 0.3s ease; }
        .nav-link::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 0; height: 2px; background: var(--primary-color); transition: width 0.3s ease; }
        .nav-link:hover::after { width: 100%; }
        #mobile-menu { display: none; transform: translateY(-5px); opacity: 0; transition: all 0.3s ease-out; }
        #mobile-menu.active { display: block; opacity: 1; transform: translateY(0); }
        .glass-mobile { background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); }
      `}</style>

      <nav className="bg-white p-2 lg:p-3 shadow-lg sticky top-0 z-[100] font-cooper">
        <div className="container mx-auto flex justify-between items-center">
          <Link to="/home" className="flex items-center transition-transform duration-500 hover:scale-105">
            <img src="/assets/img/logoo.png" alt="Logo Wapandaji" className="h-10 lg:h-14 w-auto object-contain" />
          </Link>

          <div className="hidden lg:flex space-x-6 items-center text-gray-800">
            <Link to="/home" className="nav-link font-bold text-sm">Accueil</Link>
            <Link to="/a_propos" className="nav-link font-bold text-sm">À Propos</Link>

            <div className="relative dropdown-container group py-1">
              <button className="flex items-center hover:text-[--primary-color] transition-colors duration-300 focus:outline-none font-bold text-sm">
                Réalisations
                <svg className="w-3.5 h-3.5 ml-1 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2.5" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>

              <div className="absolute left-0 mt-2 w-64 bg-white border border-gray-100 shadow-xl rounded-xl dropdown-menu overflow-hidden">
                <div className="p-1.5 space-y-0.5">
                  <Link to="/actions" className="group flex items-center p-2 rounded-lg hover:bg-orange-50 transition-all duration-300">
                    <div className="w-8 h-8 bg-orange-100 rounded flex items-center justify-center mr-3 text-[--primary-color] group-hover:bg-[--primary-color] group-hover:text-white transition-colors">
                      <i className="fas fa-hand-holding-heart text-xs"></i>
                    </div>
                    <div>
                      <span className="block text-xs font-black">Lutte contre les violences</span>
                      <span className="block text-[9px] text-gray-500">Protection & Soutien</span>
                    </div>
                  </Link>
                  <Link to="/actions" className="group flex items-center p-2 rounded-lg hover:bg-green-50 transition-all duration-300">
                    <div className="w-8 h-8 bg-green-100 rounded flex items-center justify-center mr-3 text-[--secondary-color] group-hover:bg-[--secondary-color] group-hover:text-white transition-colors">
                      <i className="fas fa-briefcase text-xs"></i>
                    </div>
                    <div>
                      <span className="block text-xs font-black">Entrepreneuriat Féminin</span>
                      <span className="block text-[9px] text-gray-500">Autonomie financière</span>
                    </div>
                  </Link>
                </div>
              </div>
            </div>

            <Link to="/publications" className="nav-link font-bold text-sm">Publications</Link>
            <Link to="/contact" className="nav-link font-bold text-sm">Contact</Link>

            <Link to="/faire_un_don" className="relative overflow-hidden bg-[--primary-color] text-white px-5 py-2 rounded-full group transition-all duration-300 hover:shadow-lg">
              <span className="relative z-10 font-black text-xs tracking-wide">FAIRE UN DON</span>
              <div className="absolute inset-0 bg-[--secondary-color] translate-y-full transition-transform duration-300 group-hover:translate-y-0"></div>
            </Link>
          </div>

          <div className="lg:hidden">
            <button onClick={() => setOpen(!open)} className="p-2 text-gray-800 focus:outline-none hover:bg-gray-100 rounded-xl transition-colors" aria-label="Menu">
              <svg className="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path className={open ? 'hidden' : ''} strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 8h16M4 16h16"></path>
                <path className={open ? '' : 'hidden'} strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
        </div>

        <div id="mobile-menu" className={`lg:hidden glass-mobile border-t border-gray-100 absolute left-0 right-0 top-full shadow-xl rounded-b-2xl ${open ? 'active' : ''}`}>
          <div className="flex flex-col p-5 space-y-4">
            <Link to="/home" className="text-lg font-black text-gray-800 flex items-center">
              <span className="w-2 h-2 bg-[--primary-color] rounded-full mr-2"></span>Accueil
            </Link>
            <Link to="/a_propos" className="text-lg font-black text-gray-800 flex items-center">
              <span className="w-2 h-2 bg-[--primary-color] rounded-full mr-2"></span>À Propos
            </Link>

            <div className="space-y-2">
              <p className="text-[9px] uppercase tracking-wider text-gray-400 font-black mb-1">Nos Réalisations</p>
              <Link to="/actions" className="block pl-4 py-1 text-sm text-gray-600 border-l-2 border-gray-100 hover:border-[--primary-color] font-bold">Violences Basées sur le Genre</Link>
              <Link to="/actions" className="block pl-4 py-1 text-sm text-gray-600 border-l-2 border-gray-100 hover:border-[--primary-color] font-bold">Autonomisation Économique</Link>
            </div>

            <Link to="/publications" className="text-lg font-black text-gray-800">Publications</Link>
            <Link to="/contact" className="text-lg font-black text-gray-800">Contact</Link>

            <Link to="/contact" className="bg-[--secondary-color] text-white text-center py-3 rounded-xl font-black text-sm shadow-md active:scale-95 transition-transform">
              FAIRE UN DON
            </Link>
          </div>
        </div>
      </nav>
    </>
  )
}
