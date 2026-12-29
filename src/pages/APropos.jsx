import { useEffect, useRef } from 'react'

export default function APropos() {
  const rootRef = useRef(null)

  useEffect(() => {
    const root = rootRef.current
    if (!root) return

    const observerOptions = {
      threshold: 0.1,
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active')
        }
      })
    }, observerOptions)

    root.querySelectorAll('.reveal-text').forEach((el) => {
      observer.observe(el)
    })

    return () => observer.disconnect()
  }, [])

  return (
    <>
      <style>{`
        :root {
            --brand-green: #62b647;
            --brand-dark: #111827;
            --soft-bg: #f8fafc;
        }

        .font-cooper { font-family: 'Cooper BT', serif; }

        /* Animation de révélation de texte au scroll */
        .reveal-text {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-text.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Effet de flottement pour les éléments décoratifs */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }

        /* Ligne de vie (Timeline) */
        .timeline-line {
            background: linear-gradient(to bottom, var(--brand-green), transparent);
        }

        /* Effet de texte brillant dynamique */
        .text-gradient-animate {
            background: linear-gradient(to right, #62b647, #3b82f6, #62b647);
            background-size: 200% auto;
            -webkit-background-clip: text;
            text-fill-color: transparent;
            animation: shine 4s linear infinite;
        }
        @keyframes shine { to { background-position: 200% center; } }
      `}</style>

      <main ref={rootRef} className="font-cooper bg-white overflow-x-hidden">

        <section className="relative min-h-screen flex items-center bg-gray-900 pt-32 pb-20 overflow-hidden">
          <div className="absolute inset-0 bg-dots-dark opacity-20"></div>

          <div className="absolute top-1/4 -left-20 w-96 h-96 bg-[--brand-green] rounded-full blur-[150px] opacity-10 animate-pulse"></div>
          <div className="absolute bottom-1/4 -right-20 w-96 h-96 bg-blue-600 rounded-full blur-[150px] opacity-10"></div>

          <div className="container mx-auto px-6 relative z-10">
            <div className="max-w-4xl">
              <span className="inline-block px-5 py-2 rounded-full bg-white/5 border border-white/10 text-[--brand-green] text-xs font-bold uppercase tracking-[0.3em] mb-8 reveal-text">
                L'héritage Wapandaji
              </span>
              <h1 className="text-6xl md:text-8xl font-black text-white leading-[0.9] mb-10 reveal-text">
                Semer le <span className="text-gradient-animate italic">Changement</span> durable.
              </h1>
              <p className="text-xl md:text-2xl text-gray-400 font-light leading-relaxed max-w-2xl reveal-text" style={{ transitionDelay: '200ms' }}>
                Depuis 2001, nous transformons la solidarité en actions concrètes au cœur du Tanganyika.
              </p>
            </div>
          </div>
        </section>

        <section className="py-24 bg-slate-50 relative">
          <div className="container mx-auto px-6">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-16">

              <div className="lg:col-span-5 relative">
                <div className="sticky top-24">
                  <div className="relative rounded-[4rem] overflow-hidden shadow-2xl animate-float">
                    <img src="/assets/img/bgresponsable.png" alt="Kalemie" className="w-full h-[500px] object-cover" />
                    <div className="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
                    <div className="absolute bottom-10 left-10 text-white">
                      <p className="text-5xl font-black">20+ Ans</p>
                      <p className="uppercase tracking-widest text-xs opacity-70">D'engagement terrain</p>
                    </div>
                  </div>
                </div>
              </div>

              <div className="lg:col-span-7 space-y-12">
                <div className="flex gap-8 reveal-text">
                  <div className="flex flex-col items-center">
                    <div className="w-12 h-12 rounded-full bg-[--brand-green] text-white flex items-center justify-center font-bold shadow-lg shadow-green-500/30">1</div>
                    <div className="w-px h-full timeline-line my-4"></div>
                  </div>
                  <div>
                    <h3 className="text-3xl font-black text-gray-900 mb-4 uppercase italic">L'Origine (2001)</h3>
                    <p className="text-gray-600 leading-relaxed text-justify">
                      Fondée le <strong>18 octobre 2001</strong> par un collège de neuf visionnaires, l'association est née de la volonté d'offrir une réponse structurée aux défis humanitaires de la province du Tanganyika. Son nom, <span className="text-[--brand-green] font-bold">Wapandaji</span>, symbolise notre identité profonde : être des semeurs de bien.
                    </p>
                  </div>
                </div>

                <div className="flex gap-8 reveal-text" style={{ transitionDelay: '150ms' }}>
                  <div className="flex flex-col items-center">
                    <div className="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow-lg shadow-blue-500/30">2</div>
                    <div className="w-px h-full timeline-line my-4"></div>
                  </div>
                  <div>
                    <h3 className="text-3xl font-black text-gray-900 mb-4 uppercase italic">Forces Actuelles</h3>
                    <p className="text-gray-600 leading-relaxed">
                      Aujourd'hui dirigée par <strong>Madame KUNGWA ASSA Albertine</strong>, Wapandaji s'appuie sur un noyau solide de 15 membres effectifs, dont <span className="bg-blue-100 text-blue-700 px-2 py-1 rounded font-bold italic">10 femmes</span> et 5 hommes, prônant ainsi l'égalité dès sa structure interne.
                    </p>
                  </div>
                </div>

                <div className="flex gap-8 reveal-text" style={{ transitionDelay: '300ms' }}>
                  <div className="flex flex-col items-center">
                    <div className="w-12 h-12 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold shadow-lg">3</div>
                  </div>
                  <div>
                    <h3 className="text-3xl font-black text-gray-900 mb-4 uppercase italic">Maillage Territorial</h3>
                    <p className="text-gray-600 leading-relaxed">
                      Outre notre siège administratif à Kalemie (Commune de la Lukuga), nous opérons à travers <strong>5 bureaux de terrain</strong> stratégiques couvrant Moba, Nyunzu, Kabalo, Manono et Kongolo.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section className="py-24 bg-white relative overflow-hidden">
          <div className="container mx-auto px-6">
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-4">

              <div className="group p-12 rounded-[3rem] bg-gray-900 text-white shadow-2xl hover:-rotate-1 transition-all duration-700 reveal-text">
                <div className="flex justify-between items-start mb-10">
                  <div className="w-16 h-16 rounded-3xl bg-[--brand-green]/20 border border-[--brand-green]/30 flex items-center justify-center text-3xl text-[--brand-green]">
                    <i className="fas fa-fingerprint"></i>
                  </div>
                  <span className="text-xs font-bold tracking-widest text-gray-500 uppercase">A.W / ASBL</span>
                </div>
                <h2 className="text-4xl font-black mb-6 uppercase tracking-tighter">Sa Mission</h2>
                <p className="text-xl text-gray-400 font-light leading-relaxed italic">
                  "Assurer un accompagnement socio-économique aux populations vulnérables en vue de leur permettre de <span className="text-white underline decoration-[--brand-green] decoration-4 underline-offset-8">voler de leurs propres ailes</span>."
                </p>
              </div>

              <div className="p-12 rounded-[3rem] bg-slate-100 text-gray-900 shadow-xl lg:mt-20 hover:rotate-1 transition-all duration-700 reveal-text">
                <div className="w-16 h-16 rounded-3xl bg-white flex items-center justify-center text-3xl shadow-lg mb-10 text-blue-600">
                  <i className="fas fa-eye"></i>
                </div>
                <h2 className="text-4xl font-black mb-6 uppercase tracking-tighter">Sa Vision</h2>
                <p className="text-gray-600 text-sm leading-relaxed mb-6">
                  Contribuer à l’amélioration des conditions de vie des femmes et des populations du Tanganyika via des activités axées sur :
                </p>
                <div className="flex flex-wrap gap-2 text-[10px] font-bold uppercase">
                  <span className="px-3 py-1 bg-white border border-gray-200 rounded-full">Droit des femmes</span>
                  <span className="px-3 py-1 bg-white border border-gray-200 rounded-full">Sécurité Alimentaire</span>
                  <span className="px-3 py-1 bg-white border border-gray-200 rounded-full">Santé & VIH</span>
                  <span className="px-3 py-1 bg-white border border-gray-200 rounded-full">Éducation</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section className="py-24 bg-gray-50">
          <div className="container mx-auto px-6">
            <div className="mb-16 text-center">
              <h2 className="text-5xl font-black uppercase italic mb-4 reveal-text">L'ADN de <span className="text-[--brand-green]">Wapandaji</span></h2>
              <p className="text-gray-500 reveal-text">Les principes qui guident chacune de nos interventions.</p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
              <div className="bg-white p-8 rounded-3xl border border-gray-100 hover:scale-105 transition-transform duration-500 reveal-text shadow-sm hover:shadow-xl group">
                <div className="flex items-center gap-4 mb-4">
                  <div className="w-10 h-10 rounded-xl bg-green-50 text-[--brand-green] flex items-center justify-center group-hover:bg-[--brand-green] group-hover:text-white transition-colors">
                    <i className="fas fa-balance-scale"></i>
                  </div>
                  <h4 className="font-black uppercase tracking-tight">Bonne Gouvernance</h4>
                </div>
                <p className="text-gray-500 text-xs leading-relaxed">Rigoureuse et transparente dans la gestion des ressources allouées.</p>
              </div>

              <div className="bg-white p-8 rounded-3xl border border-gray-100 hover:scale-105 transition-transform duration-500 reveal-text shadow-sm hover:shadow-xl group">
                <div className="flex items-center gap-4 mb-4">
                  <div className="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-colors">
                    <i className="fas fa-equals"></i>
                  </div>
                  <h4 className="font-black uppercase tracking-tight">Égalité des Sexes</h4>
                </div>
                <p className="text-gray-500 text-xs leading-relaxed">Promotion active de l'équilibre homme-femme et lutte contre les discriminations.</p>
              </div>

              <div className="bg-white p-8 rounded-3xl border border-gray-100 hover:scale-105 transition-transform duration-500 reveal-text shadow-sm hover:shadow-xl group">
                <div className="flex items-center gap-4 mb-4">
                  <div className="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <i className="fas fa-hand-holding-heart"></i>
                  </div>
                  <h4 className="font-black uppercase tracking-tight">Dignité Humaine</h4>
                </div>
                <p className="text-gray-500 text-xs leading-relaxed">Respect des mœurs, traditions et coutumes non rétrogrades des bénéficiaires.</p>
              </div>
            </div>
          </div>
        </section>

      </main>
    </>
  )
}
