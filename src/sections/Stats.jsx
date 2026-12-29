import { useEffect, useRef } from 'react'

export default function Stats() {
  const rootRef = useRef(null)

  useEffect(() => {
    const root = rootRef.current
    if (!root) return

    let swiper
    if (window.Swiper) {
      swiper = new window.Swiper(root.querySelector('.impactSwiper'), {
        loop: true,
        effect: 'fade',
        autoplay: { delay: 4000 },
        pagination: { el: root.querySelector('.swiper-pagination'), clickable: true },
        navigation: { nextEl: root.querySelector('.swiper-button-next'), prevEl: root.querySelector('.swiper-button-prev') },
      })
    }

    const counters = root.querySelectorAll('.counter')
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return
          const target = +entry.target.getAttribute('data-target')
          let count = 0
          const update = () => {
            count += target / 60
            if (count < target) {
              entry.target.innerText = Math.ceil(count)
              requestAnimationFrame(update)
            } else {
              entry.target.innerText = target
            }
          }
          update()
          observer.unobserve(entry.target)
        })
      },
      { threshold: 0.5 }
    )
    counters.forEach((c) => observer.observe(c))

    return () => {
      observer.disconnect()
      if (swiper) swiper.destroy(true, true)
    }
  }, [])

  return (
    <div ref={rootRef}>
      <style>{`
        .impactSwiper { width: 100%; height: 100%; min-height: 450px; border-radius: 24px; }
        .swiper-slide img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .glass-caption { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.3); }
        .swiper-pagination-bullet-active { background: #b54d03 !important; }
      `}</style>

      <section className="py-12 bg-gray-50">
        <div className="container mx-auto px-6">
          <div className="flex flex-col lg:flex-row items-stretch gap-8">
            <div className="w-full lg:w-1/2 flex flex-col">
              <div className="mb-4">
                <h2 className="text-3xl font-black text-gray-800 leading-tight">
                  Notre Impact en <span className="text-[#b54d03]">Chiffres</span>
                </h2>
                <p className="text-gray-500 italic text-sm">L'engagement de Wapandaji sur le terrain.</p>
              </div>

              <div className="flex-grow relative shadow-2xl rounded-3xl overflow-hidden">
                <div className="swiper impactSwiper">
                  <div className="swiper-wrapper">
                    <div className="swiper-slide"><img src="/assets/img/impact-image.png" alt="Impact 1" /></div>
                    <div className="swiper-slide"><img src="/assets/img/impact-image1.jpg" alt="Impact 2" /></div>
                    <div className="swiper-slide"><img src="/assets/img/impact-image2.jpg" alt="Impact 3" /></div>
                    <div className="swiper-slide"><img src="/assets/img/impact-image3.jpg" alt="Impact 4" /></div>
                  </div>

                  <div className="absolute bottom-6 left-6 right-6 p-6 z-20 glass-caption rounded-2xl shadow-lg">
                    <p className="font-medium text-lg text-[#b54d03]">Wapandaji : Au cœur du développement communautaire depuis 2001.</p>
                  </div>

                  <div className="swiper-button-next !text-white hover:scale-110 transition-transform"></div>
                  <div className="swiper-button-prev !text-white hover:scale-110 transition-transform"></div>
                  <div className="swiper-pagination"></div>
                </div>
              </div>
            </div>

            <div className="w-full lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div className="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                <div className="w-14 h-14 rounded-full bg-[#fdf8f4] flex items-center justify-center mb-4">
                  <i className="fas fa-history text-[#b54d03] text-xl"></i>
                </div>
                <div className="text-4xl font-black text-gray-800 counter" data-target="24">0</div>
                <div className="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Ans d'expérience</div>
              </div>

              <div className="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                <div className="w-14 h-14 rounded-full bg-[#f4f9f2] flex items-center justify-center mb-4">
                  <i className="fas fa-briefcase text-[#62b647] text-xl"></i>
                </div>
                <div className="text-4xl font-black text-gray-800 counter" data-target="24">0</div>
                <div className="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Projets réalisés</div>
              </div>

              <div className="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                <div className="w-14 h-14 rounded-full bg-[#f4f9f2] flex items-center justify-center mb-4">
                  <i className="fas fa-map-marker-alt text-[#62b647] text-xl"></i>
                </div>
                <div className="text-4xl font-black text-gray-800 counter" data-target="6">0</div>
                <div className="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Bureaux</div>
              </div>

              <div className="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                <div className="w-14 h-14 rounded-full bg-[#fdf8f4] flex items-center justify-center mb-4">
                  <i className="fas fa-bullseye text-[#b54d03] text-xl"></i>
                </div>
                <div className="text-4xl font-black text-gray-800 counter" data-target="10">0</div>
                <div className="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Domaines d'action</div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  )
}
