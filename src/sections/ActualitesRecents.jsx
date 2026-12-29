import { useEffect, useRef } from 'react'
import { getPublications } from '../data/store.js'

const stripTags = (html) => String(html || '').replace(/<[^>]*>/g, '')

export default function ActualitesRecents() {
  const rootRef = useRef(null)
  const articles = [...getPublications()].sort((a, b) => new Date(b.date_publication) - new Date(a.date_publication)).slice(0, 2)

  useEffect(() => {
    const root = rootRef.current
    if (!root) return
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('active')
            observer.unobserve(entry.target)
          }
        })
      },
      { threshold: 0.2 }
    )
    root.querySelectorAll('.reveal-left, .reveal-right').forEach((el) => observer.observe(el))
    return () => observer.disconnect()
  }, [])

  return (
    <div ref={rootRef}>
      <style>{`
        .news-section { background-color: #B8E7B4FF; overflow: hidden; }
        .news-card { display: flex; flex-direction: column; background: white; border-radius: 2rem; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: transform 0.4s ease; }
        @media (min-width: 1024px) { .news-card { flex-direction: row; align-items: stretch; height: 380px; } .news-card.reverse { flex-direction: row-reverse; } .news-content { width: 50%; padding: 3rem; } .news-image { width: 50%; } }
        .news-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
        .news-card:hover .news-image img { transform: scale(1.05); }
        .badge-year { background: #63B64722; color: #63B647; padding: 4px 12px; border-radius: 99px; font-size: 0.75rem; font-weight: bold; display: inline-block; margin-bottom: 1rem; }
        .btn-read-more { display: inline-flex; align-items: center; gap: 8px; color: #b54d03; font-weight: bold; border-bottom: 2px solid transparent; transition: all 0.3s ease; margin-top: 1.5rem; }
        .btn-read-more:hover { gap: 12px; border-color: #b54d03; }
        .reveal-left { opacity: 0; transform: translateX(-50px); transition: all 0.8s ease; }
        .reveal-right { opacity: 0; transform: translateX(50px); transition: all 0.8s ease; }
        .reveal-left.active, .reveal-right.active { opacity: 1; transform: translateX(0); }
      `}</style>

      <section className="news-section py-12">
        <div className="container mx-auto px-6">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-black text-gray-900">Dernières <span className="text-[#b54d03]">Réalisations</span></h2>
            <div className="w-16 h-1 bg-[#62b647] mx-auto mt-2"></div>
          </div>

          <div className="flex flex-col gap-10 max-w-6xl mx-auto">
            {articles.length > 0 ? (
              articles.map((article, index) => {
                const isEven = index % 2 === 0
                const revealClass = isEven ? 'reveal-left' : 'reveal-right'
                const reverseClass = isEven ? '' : 'reverse'
                let excerpt = stripTags(article.contenu)
                if (excerpt.length > 180) excerpt = excerpt.slice(0, 180) + '...'
                const imagePath = article.image_couverture || '/assets/img/default-news.png'

                return (
                  <div key={article.id} className={`news-card ${reverseClass} ${revealClass}`}>
                    <div className="news-content flex flex-col justify-center p-8">
                      <span className="badge-year">
                        {isEven ? 'PROJET ACTUEL' : 'NOUVEAUTÉ'} {new Date(article.date_publication).getFullYear()}
                      </span>
                      <h3 className="text-2xl font-black text-gray-800 mb-3 uppercase leading-tight">{article.titre}</h3>
                      <p className="text-gray-600 leading-relaxed text-sm">{excerpt}</p>
                      {article.video_url ? (
                        <div className="text-xs text-[#b54d03] mt-2 font-bold italic">
                          <i className="fab fa-youtube mr-1"></i> Contenu Vidéo disponible
                        </div>
                      ) : null}
                      <a href={`/article?id=${article.id}`} className="btn-read-more">
                        Découvrir la suite <i className="fas fa-arrow-right"></i>
                      </a>
                    </div>
                    <div className="news-image">
                      <img src={imagePath} alt={article.titre} />
                    </div>
                  </div>
                )
              })
            ) : (
              <p className="text-center text-gray-500 italic">Aucune réalisation publiée pour le moment.</p>
            )}
          </div>
        </div>
      </section>
    </div>
  )
}
