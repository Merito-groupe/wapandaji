import { useState } from 'react'
import { useSearchParams } from 'react-router-dom'
import { getProjets } from '../data/store.js'

const LIMIT = 9

export default function Actions() {
  const [searchParams] = useSearchParams()
  const [openIds, setOpenIds] = useState(() => new Set())

  const allProjets = [...getProjets()].sort((a, b) => Number(b.id) - Number(a.id))
  const totalPages = Math.ceil(allProjets.length / LIMIT)

  const rawPage = parseInt(searchParams.get('p') ?? '1', 10)
  const page = Number.isNaN(rawPage) || rawPage < 1 ? 1 : rawPage

  const start = (page - 1) * LIMIT
  const projets = allProjets.slice(start, start + LIMIT)

  const toggleAccordion = (id) => {
    setOpenIds((prev) => {
      const next = new Set(prev)
      if (next.has(id)) {
        next.delete(id)
      } else {
        next.add(id)
      }
      return next
    })
  }

  return (
    <>
      <style>{`
        .actions-hero {
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)),
                url('/assets/img/bgactions.png') no-repeat center center fixed;
            background-size: cover;
            overflow: hidden;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .accordion-content {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }

        .accordion-content.open {
            max-height: 600px;
            opacity: 1;
            margin-top: 1.5rem;
            padding-bottom: 0.5rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.4s ease-out forwards;
        }
      `}</style>

      <section className="actions-hero py-12 min-h-screen">
        <div className="container mx-auto px-6">

          <div className="text-center mb-10">
            <h1 className="text-4xl md:text-5xl font-black text-white mb-3 uppercase tracking-tighter italic">
              Nos <span className="text-[#62b647]">Impacts</span>
            </h1>
            <div className="w-16 h-1.5 bg-[#b54d03] mx-auto mb-4 rounded-full"></div>
            <p className="text-lg text-gray-200 max-w-2xl mx-auto font-light leading-snug">
              Depuis 2002, chaque projet est une pierre posée pour l'avenir des femmes et des enfants à Kalemie.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {projets.map((row) => {
              const isOpen = openIds.has(row.id)
              return (
                <div key={row.id} className="glass-card group rounded-[2.5rem] shadow-xl transition-all duration-500 hover:-translate-y-1 border border-gray-100">
                  <div className="p-6">
                    <div className="flex items-center justify-between mb-4">
                      <div className="w-12 h-12 bg-[#62b647] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-900/20 transition-transform group-hover:rotate-12">
                        <i className="fas fa-hand-holding-heart text-lg"></i>
                      </div>
                      <span className="px-4 py-1 bg-gray-100 rounded-full text-[10px] font-black text-gray-500 uppercase tracking-widest border border-gray-200">
                        {row.periode}
                      </span>
                    </div>

                    <h3 className="text-md font-black text-gray-600   mb-29 pb-233 min-h-[3rem]   uppercase">
                      {row.titre}
                    </h3>


                    <div className="mt-2 border-t border-gray-100 pt-4">
                      <button type="button" onClick={() => toggleAccordion(row.id)}
                        className="w-full flex items-center justify-between group/btn focus:outline-none">
                        <span className="text-[9px] font-black uppercase tracking-[0.2em] text-[#b54d03]">Afficher les détails</span>
                        <div className="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover/btn:bg-[#b54d03] group-hover/btn:text-white transition-all shadow-sm">
                          <i id={`icon-${row.id}`} className="fas fa-chevron-down text-[10px] transition-transform duration-300" style={{ transform: isOpen ? 'rotate(180deg)' : 'rotate(0deg)' }}></i>
                        </div>
                      </button>

                      <div id={`content-${row.id}`} className={`accordion-content space-y-6 ${isOpen ? 'open' : ''}`}>

                        <div className="w-full p-5 bg-orange-50/80 rounded-2xl border border-orange-100 shadow-inner mb-5">
                          <p className="text-[9px] uppercase font-black text-[#b54d03] mb-3 tracking-widest flex items-center gap-2">
                            <span className="w-4 h-px bg-[#b54d03]"></span> Désignation complète
                          </p>
                          <p className="text-sm font-bold text-gray-800 leading-relaxed italic">
                            "{row.titre}"
                          </p>
                        </div>

                        <div className="grid grid-cols-1 gap-4 px-1">
                          <div className="flex items-center gap-4">
                            <div className="w-10 h-10 shrink-0 bg-white rounded-xl flex items-center justify-center text-[#62b647] shadow-sm border border-gray-100">
                              <i className="fas fa-university text-xs"></i>
                            </div>
                            <div>
                              <p className="text-[8px] uppercase font-black text-gray-400 leading-none mb-1.5">Partenaire / Bailleur</p>
                              <p className="text-xs font-black text-gray-800">{row.bailleur}</p>
                            </div>
                          </div>

                          <div className="flex items-center gap-4">
                            <div className="w-10 h-10 shrink-0 bg-white rounded-xl flex items-center justify-center text-[#62b647] shadow-sm border border-gray-100">
                              <i className="fas fa-layer-group text-xs"></i>
                            </div>
                            <div>
                              <p className="text-[8px] uppercase font-black text-gray-400 leading-none mb-1.5">Domaine d'intervention</p>
                              <p className="text-xs font-black text-gray-800">{row.categorie}</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              )
            })}
          </div>

          {totalPages > 1 && (
            <div className="mt-12 flex justify-center items-center gap-3">
              {Array.from({ length: totalPages }, (_, index) => index + 1).map((i) => (
                <a key={i} href={`/actions?p=${i}`}
                  className={`px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-widest transition-all ${i === page ? 'bg-[#62b647] text-white shadow-lg scale-110' : 'bg-white/10 backdrop-blur-md text-white border border-white/20 hover:bg-[#62b647]/50'}`}>
                  {i}
                </a>
              ))}
            </div>
          )}

        </div>
      </section>
    </>
  )
}
