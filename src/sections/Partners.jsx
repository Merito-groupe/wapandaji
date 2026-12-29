const partnerLogos = ['cimic.png', 'pnmls.png', 'caritas.png', 'fao.png', 'giz.png', 'acted.png', 'ffc.png', 'ue.png', 'ciat.png']
const count = partnerLogos.length
const displayLogos = [...partnerLogos, ...partnerLogos]

export default function Partners() {
  return (
    <>
      <style>{`
        .partner-section { font-family: 'Cooper BT', 'Cooper Black', serif; }
        .partner-section .section-title-container { text-align: center; margin-bottom: 1.5rem; margin-top: 1rem; }
        .partner-section .section-title { font-size: 2rem; font-weight: 800; color: #b54d03; position: relative; display: inline-block; padding-bottom: 8px; }
        .partner-section .section-title::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 60px; height: 3px; background-color: #62b647; border-radius: 2px; }
        @keyframes scrollPartners { 0% { transform: translateX(0); } 100% { transform: translateX(calc(-180px * ${count})); } }
        .partner-slider-container { overflow: hidden; padding: 15px 0; background: #ffffff; position: relative; display: flex; align-items: center; }
        .partner-slider-container::before, .partner-slider-container::after { content: ""; height: 100%; position: absolute; width: 80px; z-index: 10; pointer-events: none; }
        .partner-slider-container::before { left: 0; top: 0; background: linear-gradient(to right, white 10%, transparent 100%); }
        .partner-slider-container::after { right: 0; top: 0; background: linear-gradient(to left, white 10%, transparent 100%); }
        .partner-track { display: flex; width: calc(180px * ${count * 2}); animation: scrollPartners 20s linear infinite; }
        .partner-track:hover { animation-play-state: paused; }
        .partner-logo-box { width: 180px; height: 80px; flex-shrink: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 0 20px; filter: grayscale(100%); opacity: 0.6; transition: all 0.4s ease; }
        .partner-logo-box:hover { filter: grayscale(0%); opacity: 1; transform: scale(1.05); }
        .partner-logo-box img { max-width: 100%; max-height: 55px; object-fit: contain; }
        .hidden-text { display: none; color: #9ca3af; font-weight: bold; font-size: 0.65rem; text-transform: uppercase; margin-top: 3px; }
      `}</style>

      <section className="py-8 bg-white partner-section">
        <div className="container mx-auto px-4">
          <div className="section-title-container">
            <h2 className="section-title">Nos Partenaires</h2>
            <p style={{ color: '#6b7280', fontStyle: 'italic', marginTop: '0.2rem', fontSize: '0.9rem' }}>Ils nous soutiennent dans nos missions</p>
          </div>
        </div>

        <div className="partner-slider-container">
          <div className="partner-track">
            {displayLogos.map((logo, i) => (
              <div className="partner-logo-box" key={`${logo}-${i}`}>
                <img
                  src={`/assets/img/partener/${logo}`}
                  alt={`Logo ${logo}`}
                  onError={(e) => {
                    e.currentTarget.style.display = 'none'
                    if (e.currentTarget.nextElementSibling) e.currentTarget.nextElementSibling.style.display = 'block'
                  }}
                />
                <span className="hidden-text">{logo.replace('.png', '')}</span>
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  )
}
