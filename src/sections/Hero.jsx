import { useEffect, useState } from 'react'

const slides = [
  {
    image: '/assets/img/hero1.jpg',
    alt: 'Wapandaji Engagement',
    title: (
      <>
        "Wapandaji : Plus de <span className="text-primary">20 ans d'engagement</span> au cœur du Tanganyika."
      </>
    ),
    text: "Depuis 2001, nous semons les graines du développement et de la dignité humaine. Membre actif de la société civile, nous transformons la vulnérabilité en autonomie.",
    cta: { href: '/contact', className: 'btn-hero bg-primary px-10 py-4 rounded-full font-bold shadow-lg', label: 'Nous soutenir' },
  },
  {
    image: '/assets/img/hero2.jpg',
    alt: 'Autonomisation',
    title: (
      <>
        "Bâtir l'avenir par l'<span className="text-secondary">autonomisation</span> des femmes."
      </>
    ),
    text: "Nous agissons pour que chaque femme devienne actrice de son propre changement et de celui de sa communauté.",
    cta: { href: '/actions', className: 'btn-hero bg-secondary px-10 py-4 rounded-full font-bold shadow-lg', label: 'Voir nos actions' },
  },
  {
    image: '/assets/img/hero3.jpg',
    alt: 'Paix',
    title: (
      <>
        "Actions concrètes pour une <span className="text-primary">paix durable</span>."
      </>
    ),
    text: "Intervention sur le front de la santé, de l'éducation et de la résolution des conflits dans les 6 territoires.",
    cta: { href: '/contact', className: 'btn-hero btn-outline-custom border-2 border-white px-10 py-4 rounded-full font-bold shadow-lg', label: 'Nous contacter' },
  },
]

export default function Hero() {
  const [current, setCurrent] = useState(0)

  useEffect(() => {
    const id = setInterval(() => setCurrent((c) => (c + 1) % slides.length), 8500)
    return () => clearInterval(id)
  }, [current])

  const go = (index) => {
    const next = index < 0 ? slides.length - 1 : index >= slides.length ? 0 : index
    setCurrent(next)
  }

  return (
    <>
      <style>{`
        :root { --primary: #62b647; --secondary: #b54d03; }
        @keyframes heroFadeUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        .reveal-text { opacity: 0; }
        .active .reveal-text { animation: heroFadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
        .delay-1 { animation-delay: 0.2s !important; }
        .delay-2 { animation-delay: 0.4s !important; }
        .delay-3 { animation-delay: 0.6s !important; }
        .btn-hero { position: relative; overflow: hidden; transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); text-transform: uppercase; letter-spacing: 1.5px; z-index: 1; }
        .btn-hero::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.3), transparent); transition: all 0.6s; z-index: -1; }
        .btn-hero:hover { transform: translateY(-5px) scale(1.05); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4); filter: brightness(1.1); }
        .btn-hero:hover::before { left: 100%; }
        .btn-outline-custom:hover { background-color: white; color: black !important; }
        .nav-arrow { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); color: white; width: 54px; height: 54px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; z-index: 40; border: 1px solid rgba(255, 255, 255, 0.2); }
        .nav-arrow:hover { background: var(--primary); border-color: transparent; box-shadow: 0 0 20px rgba(98, 182, 71, 0.4); }
        .nav-prev { left: 25px; }
        .nav-next { right: 25px; }
        @media (max-width: 768px) { .nav-arrow { display: none; } }
      `}</style>

      <header className="relative h-[85vh] flex items-center justify-center text-white overflow-hidden bg-black">
        {slides.map((slide, i) => (
          <div
            key={i}
            className={`slide-item ${i === current ? 'active' : ''} absolute inset-0 w-full h-full ${i === current ? 'opacity-100' : 'opacity-0'} transition-opacity duration-2000 ${i === current ? 'z-10' : 'z-0'}`}
          >
            <img src={slide.image} className="absolute inset-0 w-full h-full object-cover brightness-[0.2]" alt={slide.alt} />
            <div className="relative z-20 h-full flex flex-col items-center justify-center text-center px-4 max-w-5xl mx-auto">
              <h2 className="reveal-text delay-1 text-3xl md:text-6xl font-bold mb-6 italic leading-tight">{slide.title}</h2>
              <p className="reveal-text delay-2 text-lg md:text-xl mb-10 font-light max-w-3xl leading-relaxed opacity-90">{slide.text}</p>
              <div className="reveal-text delay-3 flex gap-4">
                <a href={slide.cta.href} className={slide.cta.className}>{slide.cta.label}</a>
              </div>
            </div>
          </div>
        ))}

        <button id="prevBtn" className="nav-arrow nav-prev" onClick={() => go(current - 1)} aria-label="Précédent">
          <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button id="nextBtn" className="nav-arrow nav-next" onClick={() => go(current + 1)} aria-label="Suivant">
          <svg className="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7"></path></svg>
        </button>

        <div className="absolute bottom-8 flex space-x-3 z-30">
          {slides.map((_, i) => (
            <button
              key={i}
              className={`dot h-1.5 rounded-full transition-all duration-500 ${i === current ? 'bg-primary' : 'bg-white bg-opacity-30'}`}
              style={{ width: i === current ? '40px' : '24px' }}
              onClick={() => go(i)}
              aria-label={`Slide ${i + 1}`}
            ></button>
          ))}
        </div>
      </header>
    </>
  )
}
