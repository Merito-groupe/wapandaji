import { useEffect, useRef } from 'react'

export default function Footer() {
  const footerRef = useRef(null)

  useEffect(() => {
    const el = footerRef.current
    if (!el) return
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) el.classList.add('visible')
        })
      },
      { threshold: 0.1 }
    )
    observer.observe(el)
    return () => observer.disconnect()
  }, [])

  return (
    <>
      <footer ref={footerRef} className="relative bg-[#0a0f18] text-white pt-20 pb-10 overflow-hidden footer-reveal" id="main-footer">
        <div className="absolute top-0 left-1/4 w-64 h-64 bg-[#62b647]/10 rounded-full blur-[100px]"></div>
        <div className="absolute bottom-0 right-1/4 w-64 h-64 bg-[#b54d03]/10 rounded-full blur-[100px]"></div>

        <div className="container mx-auto px-6 relative z-10">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            <div className="space-y-6">
              <img src="/assets/img/logoo.png" alt="Logo Wapandaji" className="h-14 mb-6" />
              <p className="text-gray-400 text-sm leading-relaxed">
                Association Wapandaji : Semer les bonnes actions humanitaires et de développement dans la province du Tanganyika depuis 2001.
              </p>
              <div className="inline-block p-3 bg-white/5 border border-white/10 rounded-xl backdrop-blur-sm">
                <p className="text-[10px] text-gray-300 uppercase tracking-widest font-bold">Personnalité Juridique</p>
                <p className="text-xs text-[#62b647]">N°011/CAB/ME/MIN/J&amp;GS/2025</p>
              </div>
            </div>

            <div>
              <h4 className="text-lg font-bold mb-8 flex items-center gap-2">
                <span className="w-8 h-1 bg-[#b54d03]"></span> Contact &amp; Siège
              </h4>
              <ul className="space-y-5">
                <li className="flex items-start gap-4 group">
                  <div className="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-[#b54d03] transition-all">
                    <i className="fas fa-map-marker-alt text-[#b54d03] group-hover:text-white"></i>
                  </div>
                  <span className="text-gray-400 text-sm">N°78, Av. Joseph / Kahinda, <br />Lukuga, Kalemie, RDC</span>
                </li>
                <li className="flex items-center gap-4 group">
                  <div className="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-[#62b647] transition-all">
                    <i className="fas fa-phone-alt text-[#62b647] group-hover:text-white"></i>
                  </div>
                  <span className="text-gray-400 text-sm">+243 81X XXX XXX</span>
                </li>
                <li className="flex items-center gap-4 group">
                  <div className="w-10 h-10 rounded-lg bg-white/5 flex items-center justify-center group-hover:bg-[#b54d03] transition-all">
                    <i className="fas fa-envelope text-[#b54d03] group-hover:text-white"></i>
                  </div>
                  <span className="text-gray-400 text-sm">contact@wapandaji.org</span>
                </li>
              </ul>
            </div>

            <div>
              <h4 className="text-lg font-bold mb-8 flex items-center gap-2">
                <span className="w-8 h-1 bg-[#62b647]"></span> Transparence
              </h4>
              <div className="bg-white/5 p-5 rounded-2xl border border-white/10 backdrop-blur-md">
                <p className="text-[10px] text-gray-500 uppercase mb-3 font-bold">Compte TMB (USD)</p>
                <p className="text-sm font-mono text-gray-300 mb-2">00017-25300-07210810001-71</p>
                <div className="flex justify-between items-center text-[10px]">
                  <span className="text-gray-500 italic">SWIFT: TRMSCD3L</span>
                  <span className="text-[#62b647] font-bold">Actif ✅</span>
                </div>
              </div>
              <div className="mt-6">
                <p className="text-xs text-gray-500 mb-2 italic">Zones d'action :</p>
                <p className="text-[11px] text-gray-400">Kalemie, Moba, Nyunzu, Kabalo, Manono et Kongolo.</p>
              </div>
            </div>

            <div className="flex flex-col">
              <h4 className="text-lg font-bold mb-8 flex items-center gap-2">
                <span className="w-8 h-1 bg-[#b54d03]"></span> Localisation
              </h4>
              <div className="rounded-2xl overflow-hidden grayscale hover:grayscale-0 transition-all duration-700 border border-white/10 h-48 shadow-2xl">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15844.7!2d29.19!3d-5.9!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNcKwNTQnMDAuMCJTIDI5wrAxMScwMC4wIkU!5e0!3m2!1sfr!2scd!4v1620000000000!5m2!1sfr!2scd"
                  width="100%" height="100%" style={{ border: 0 }} allowFullScreen="" loading="lazy"
                ></iframe>
              </div>
            </div>
          </div>

          <div className="border-t border-white/10 pt-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div className="text-gray-500 text-xs text-center md:text-left leading-relaxed">
              <p>
                © {new Date().getFullYear()} <span className="text-white font-bold">Association Wapandaji</span>. Tous droits réservés.
                <span className="mx-1">|</span> Membre de la Société Civile du Tanganyika
                <a href="/connexion" className="text-gray-800 hover:text-gray-600 transition-colors ml-1 cursor-default opacity-50">.</a>
                <p className="mt-1">République Démocratique du Congo.</p>
              </p>
            </div>

            <div className="flex gap-4">
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#b54d03] hover:-translate-y-2 transition-all duration-300">
                <i className="fab fa-facebook-f text-sm"></i>
              </a>
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#62b647] hover:-translate-y-2 transition-all duration-300">
                <i className="fab fa-twitter text-sm"></i>
              </a>
              <a href="#" className="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#b54d03] hover:-translate-y-2 transition-all duration-300">
                <i className="fab fa-linkedin-in text-sm"></i>
              </a>
            </div>
          </div>
        </div>
      </footer>

      <style>{`
        .footer-reveal { opacity: 0; transform: translateY(40px); transition: opacity 1s cubic-bezier(0.2, 0.8, 0.2, 1), transform 1s cubic-bezier(0.2, 0.8, 0.2, 1); }
        .footer-reveal.visible { opacity: 1; transform: translateY(0); }
        iframe { filter: invert(90%) hue-rotate(180deg) brightness(95%) contrast(90%); }
      `}</style>
    </>
  )
}
