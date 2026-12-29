const partnerLogos = ['cimic.png', 'pnmls.png', 'caritas.png', 'fao.png', 'giz.png', 'acted.png', 'ffc.png', 'ue.png', 'ciat.png']
const count = partnerLogos.length
const displayLogos = [...partnerLogos, ...partnerLogos]

export default function PartnerSlider() {
  return (
    <>
      <style>{`
        .partner-section { padding: 20px 0; background: #FFFFFFFF; }
        .partner-section .section-title-container { text-align: center; margin-bottom: 1.5rem; }
        .partner-section .section-title { font-size: 1.8rem; font-weight: 800; color: #b54d03; position: relative; display: inline-block; padding-bottom: 8px; background: #FFFFFFFF; }
        .partner-section .section-title::after { content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 50px; height: 3px; background-color: #62b647; }
        .partner-slider-container { overflow: hidden; padding: 10px 0; position: relative; display: flex; align-items: center; background: #FFFFFFFF; }
        @keyframes scrollPartners { 0% { transform: translateX(0); } 100% { transform: translateX(calc(-180px * ${count})); } }
        .partner-track { display: flex; width: calc(180px * ${count * 2}); animation: scrollPartners 20s linear infinite; }
        .partner-logo-box { width: 180px; height: 80px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; padding: 0 20px; filter: grayscale(100%); opacity: 0.6; transition: 0.3s; }
        .partner-logo-box:hover { filter: grayscale(0%); opacity: 1; }
        .partner-logo-box img { max-width: 100%; max-height: 60px; object-fit: contain; }
        .partner-slider-container::before, .partner-slider-container::after { content: ""; height: 100%; position: absolute; width: 50px; z-index: 10; pointer-events: none; }
        .partner-slider-container::before { left: 0; background: linear-gradient(to right, white, transparent); }
        .partner-slider-container::after { right: 0; background: linear-gradient(to left, white, transparent); }
      `}</style>

      <section className="partner-section">
        <div className="section-title-container">
          <h2 className="section-title">Nos Partenaires</h2>
        </div>
        <div className="partner-slider-container">
          <div className="partner-track">
            {displayLogos.map((logo, i) => (
              <div className="partner-logo-box" key={`${logo}-${i}`}>
                <img
                  src={`/assets/img/partener/${logo}`}
                  alt={`Logo ${logo}`}
                  onError={(e) => { e.currentTarget.parentElement.style.display = 'none' }}
                />
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  )
}
