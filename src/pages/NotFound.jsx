import { useEffect } from 'react'
import { Link } from 'react-router-dom'

export default function NotFound() {
  useEffect(() => {
    const timer = setTimeout(() => {
      // window.location.href = "home";
    }, 10000)
    return () => clearTimeout(timer)
  }, [])

  return (
    <>
      <style>{`
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }

        .bg-gradient-mesh {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(98, 182, 71, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(181, 77, 3, 0.05) 0px, transparent 50%);
        }
      `}</style>

      <div className="bg-gradient-mesh min-h-screen flex items-center justify-center p-6">
        <div className="max-w-3xl w-full text-center">
          <div className="relative mb-12 animate-float">
            <span className="text-[12rem] md:text-[18rem] font-black text-gray-100 leading-none select-none">404</span>
            <div className="absolute inset-0 flex items-center justify-center">
              <div className="bg-white/40 backdrop-blur-xl p-8 rounded-[3rem] border border-white shadow-2xl">
                <i className="fas fa-map-signs text-6xl text-[#62b647]"></i>
              </div>
            </div>
          </div>

          <div className="space-y-6 relative z-10">
            <h1 className="text-3xl md:text-5xl font-black text-gray-900 uppercase tracking-tighter">
              Oups ! Vous semblez <span className="text-[#b54d03]">perdu</span>.
            </h1>
            <p className="text-gray-500 text-lg md:text-xl max-w-lg mx-auto leading-relaxed">
              La page que vous recherchez n'existe pas ou a été déplacée. Pas d'inquiétude, l'équipe de <strong>Wapandaji</strong> vous aide à retrouver votre chemin.
            </p>

            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 mt-10">
              <Link to="/home" className="group flex items-center gap-3 bg-[#62b647] text-white px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-[#4d9138] transition-all shadow-lg shadow-green-200">
                <i className="fas fa-home transition-transform group-hover:-translate-y-1"></i>
                Retour à l'accueil
              </Link>

              <Link to="/contact" className="flex items-center gap-3 bg-white text-gray-400 px-8 py-4 rounded-2xl font-black uppercase text-xs tracking-widest border border-gray-100 hover:text-gray-900 transition-all shadow-sm">
                Nous contacter
              </Link>
            </div>
          </div>

          <div className="mt-16 pt-8 border-t border-gray-100 flex flex-wrap justify-center gap-8">
            <Link to="/actualites" className="text-[10px] font-black uppercase text-gray-400 hover:text-[#62b647] tracking-widest">Réalisations</Link>
            <Link to="/actions" className="text-[10px] font-black uppercase text-gray-400 hover:text-[#62b647] tracking-widest">Nos Actions</Link>
            <Link to="/publications" className="text-[10px] font-black uppercase text-gray-400 hover:text-[#62b647] tracking-widest">Publications</Link>
          </div>
        </div>
      </div>
    </>
  )
}
