import { useEffect, useRef, useState } from 'react'

const COMPTE_USD = '00017-25300-07210810001-71'

export default function FaireUnDon() {
  const [copied, setCopied] = useState(false)
  const timerRef = useRef(null)

  useEffect(() => {
    return () => {
      if (timerRef.current) clearTimeout(timerRef.current)
    }
  }, [])

  const copyToClipboard = (text) => {
    if (!navigator.clipboard) return
    navigator.clipboard.writeText(text).then(() => {
      setCopied(true)
      if (timerRef.current) clearTimeout(timerRef.current)
      timerRef.current = setTimeout(() => setCopied(false), 2000)
    })
  }

  return (
    <>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
      <style>{`
        :root {
            --brand-green: #62b647;
            --brand-dark: #111827;
            --glass-bg: rgba(255, 255, 255, 0.95);
        }

        .section-decorated {
            position: relative;
            background-color: #f8fafc;
            padding-bottom: 100px;
        }

        .donation-hero {
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.7)), 
                        url('/assets/img/bgresponsable.png') no-repeat center center;
            background-size: cover;
            padding: 140px 0 220px 0;
            z-index: 1;
        }

        .overlap-container {
            margin-top: -150px; /* Chevauchement accentué */
            position: relative;
            z-index: 20;
        }

        .card-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 1);
            box-shadow: 0 50px 100px -20px rgba(0, 0, 0, 0.12);
            transition: transform 0.3s ease;
        }

        .bg-dots {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.3;
            z-index: 0;
        }

        @keyframes shine { 100% { left: 125%; } }
        .animate-shine { animation: shine 1.8s infinite; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
      `}</style>

      <section className="donation-hero text-center text-white">
        <div className="container mx-auto px-6">
          <h1 className="text-5xl md:text-7xl font-black uppercase tracking-tighter mb-6 animate-in">
            Soutenir <span className="text-[--brand-green]">Wapandaji</span>
          </h1>
          <p className="text-xl text-gray-300 max-w-2xl mx-auto font-light animate-in" style={{ animationDelay: '0.1s' }}>
            Votre don finance des solutions concrètes pour le développement durable à Kalemie.
          </p>
        </div>
      </section>

      <section className="section-decorated">
        <div className="bg-dots"></div>

        <div className="container mx-auto px-6 max-w-6xl overlap-container">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">

            <div className="animate-in" style={{ animationDelay: '0.2s' }}>
              <div className="bg-gray-900 h-full p-10 md:p-12 rounded-[3.5rem] text-white shadow-2xl relative overflow-hidden group">
                <div className="absolute -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent to-white/5 opacity-40 group-hover:animate-shine"></div>

                <h2 className="text-3xl font-black mb-10 uppercase italic leading-tight border-l-4 border-[--brand-green] pl-6">
                  Notre <span className="text-[--brand-green]">Impact</span>
                </h2>

                <div className="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-10">
                  <div className="space-y-3">
                    <div className="w-10 h-10 rounded-xl bg-[--brand-green] text-white flex items-center justify-center shadow-lg">
                      <i className="fas fa-seedling"></i>
                    </div>
                    <h4 className="font-bold text-base uppercase tracking-wide">Autonomie Agricole</h4>
                    <p className="text-gray-400 text-xs leading-relaxed">Soutien aux agriculteurs locaux pour une sécurité alimentaire durable à Kalemie.</p>
                  </div>

                  <div className="space-y-3">
                    <div className="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow-lg">
                      <i className="fas fa-graduation-cap"></i>
                    </div>
                    <h4 className="font-bold text-base uppercase tracking-wide">Éducation</h4>
                    <p className="text-gray-400 text-xs leading-relaxed">Financement de kits scolaires et bourses pour les enfants les plus vulnérables.</p>
                  </div>

                  <div className="space-y-3">
                    <div className="w-10 h-10 rounded-xl bg-orange-500 text-white flex items-center justify-center shadow-lg">
                      <i className="fas fa-hand-holding-medical"></i>
                    </div>
                    <h4 className="font-bold text-base uppercase tracking-wide">Santé Communale</h4>
                    <p className="text-gray-400 text-xs leading-relaxed">Accès facilité aux soins primaires et sensibilisation hygiénique en zone rurale.</p>
                  </div>

                  <div className="space-y-3">
                    <div className="w-10 h-10 rounded-xl bg-purple-500 text-white flex items-center justify-center shadow-lg">
                      <i className="fas fa-users-cog"></i>
                    </div>
                    <h4 className="font-bold text-base uppercase tracking-wide">Entreprenariat</h4>
                    <p className="text-gray-400 text-xs leading-relaxed">Accompagnement technique et micro-crédits pour les projets de jeunes locaux.</p>
                  </div>
                </div>

                <div className="mt-12 pt-8 border-t border-white/10 flex items-center gap-4">
                  <div className="flex -space-x-3">
                    <div className="w-10 h-10 rounded-full border-2 border-gray-900 bg-gray-700"></div>
                    <div className="w-10 h-10 rounded-full border-2 border-gray-900 bg-gray-600"></div>
                    <div className="w-10 h-10 rounded-full border-2 border-gray-900 bg-[--brand-green] flex items-center justify-center text-[10px] font-bold">+50</div>
                  </div>
                  <p className="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Donateurs actifs ce mois-ci</p>
                </div>
              </div>
            </div>

            <div className="animate-in" style={{ animationDelay: '0.3s' }}>
              <div className="card-glass h-full p-10 md:p-12 rounded-[3.5rem] flex flex-col justify-between">
                <div>
                  <div className="flex items-center justify-between mb-10">
                    <div>
                      <h2 className="text-3xl font-black text-gray-900 uppercase leading-none mb-2">Virement</h2>
                      <span className="px-4 py-1.5 bg-green-100 text-green-700 text-[10px] font-black uppercase rounded-full tracking-widest border border-green-200">Compte TMB</span>
                    </div>
                    <i className="fas fa-university text-3xl text-gray-200"></i>
                  </div>

                  <div className="space-y-4">
                    <div className="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm">
                      <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Bénéficiaire</p>
                      <p className="text-xl font-black text-gray-800 uppercase leading-tight">ASSOCIATION WAPANDAJI</p>
                    </div>

                    <div className="p-6 bg-white rounded-3xl border border-gray-100 shadow-sm relative group">
                      <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Compte USD</p>
                      <p id="acc-num" className="text-sm md:text-lg font-mono font-bold text-blue-800 tracking-tighter">00017-25300-07210810001-71</p>
                      <button type="button" onClick={() => copyToClipboard(COMPTE_USD)} style={copied ? { backgroundColor: 'var(--brand-green)' } : undefined} className="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-gray-900 text-white rounded-xl flex items-center justify-center hover:bg-[--brand-green] transition-all">
                        <i className={copied ? 'fas fa-check text-white' : 'far fa-copy'}></i>
                      </button>
                    </div>

                    <div className="grid grid-cols-2 gap-4">
                      <div className="p-5 bg-white rounded-2xl border border-gray-100">
                        <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">SWIFT</p>
                        <p className="font-bold text-gray-900">TRMSCD3L</p>
                      </div>
                      <div className="p-5 bg-white rounded-2xl border border-gray-100">
                        <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Ville</p>
                        <p className="font-bold text-gray-900 text-sm">KALEMIE</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div className="mt-8 p-6 bg-blue-600 rounded-[2rem] text-white shadow-xl shadow-blue-900/20 relative overflow-hidden">
                  <div className="relative z-10 flex gap-4 items-center">
                    <div className="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center shrink-0">
                      <i className="fas fa-check-circle"></i>
                    </div>
                    <p className="text-[11px] font-medium leading-relaxed">
                      Merci de notifier votre don à <span className="font-black underline text-blue-100">tmb@tmb.cd</span> pour votre reçu.
                    </p>
                  </div>
                  <i className="fas fa-shield-alt absolute -right-4 -bottom-4 text-8xl opacity-10"></i>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>
    </>
  )
}
