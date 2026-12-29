import { useEffect, useMemo } from 'react'
import { useSearchParams, Navigate, Link } from 'react-router-dom'
import { getPublication, getPublications } from '../data/store.js'

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']

function formatDate(value) {
  if (!value) return ''
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return ''
  const day = String(date.getDate()).padStart(2, '0')
  return `${day} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`
}

function resolveImage(src) {
  if (!src) return '/assets/img/default.png'
  return src.replace(/^\/?public\//, '/')
}

export default function Article() {
  const [searchParams] = useSearchParams()
  const id = searchParams.get('id')

  const article = useMemo(() => (id ? getPublication(id) : null), [id])

  const suggestions = useMemo(() => {
    if (!article) return []
    return getPublications()
      .filter((p) => String(p.id) !== String(article.id))
      .slice()
      .sort((a, b) => new Date(b.date_publication) - new Date(a.date_publication))
      .slice(0, 5)
  }, [article])

  useEffect(() => {
    if (!article) return undefined
    document.title = `${article.titre} | Wapandaji`
    return () => {
      document.title = 'Wapandaji - Pour la dignité des femmes'
    }
  }, [article])

  if (!id || !article) {
    return <Navigate to="/" replace />
  }

  const videoId = article.video_url ? article.video_url.split('?v=')[1] || '' : ''

  return (
    <>
      <style>{`
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }

        .article-content img { border-radius: 1.5rem; margin: 2rem 0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .article-content p { margin-bottom: 1.5rem; line-height: 1.8; color: #374151; font-size: 1.1rem; }
        .article-content h2 { font-size: 1.8rem; font-weight: 800; margin-top: 2rem; margin-bottom: 1rem; color: #111827; }
      `}</style>

      <div className="bg-gray-50 font-sans">
        <main className="container mx-auto px-4 py-12 lg:py-20">

          <nav className="flex mb-8 animate-fade-in" aria-label="Breadcrumb">
            <ol className="inline-flex items-center space-x-1 md:space-x-3">
              <li className="inline-flex items-center">
                <Link to="/" className="text-sm font-medium text-gray-500 hover:text-[#62b647] transition-colors">
                  <i className="fas fa-home mr-2"></i> Accueil
                </Link>
              </li>
              <li>
                <div className="flex items-center">
                  <i className="fas fa-chevron-right text-gray-300 text-xs mx-2"></i>
                  <span className="text-sm font-medium text-gray-400 truncate max-w-[200px]">
                    {article.titre}
                  </span>
                </div>
              </li>
            </ol>
          </nav>

          <div className="flex flex-col lg:flex-row gap-16">

            <article className="lg:w-2/3 animate-fade-in" style={{ animationDelay: '0.2s' }}>

              <div className="flex items-center gap-4 mb-6">
                <span className="px-4 py-1.5 bg-[#62b647]/10 text-[#62b647] rounded-full text-xs font-black uppercase tracking-widest">
                  {article.type_contenu}
                </span>
                <span className="text-gray-400 text-sm font-medium">
                  <i className="far fa-calendar-alt mr-2"></i> {formatDate(article.date_publication)}
                </span>
              </div>

              <h1 className="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-[1.1] tracking-tight">
                {article.titre}
              </h1>

              {article.image_couverture && (
                <div className="rounded-[2.5rem] overflow-hidden shadow-2xl mb-12">
                  <img src={resolveImage(article.image_couverture)} className="w-full h-auto object-cover max-h-[500px]" alt={article.titre} />
                </div>
              )}

              <div
                className="article-content prose prose-lg max-w-none"
                dangerouslySetInnerHTML={{ __html: article.contenu || '' }}
              />

              {article.video_url && (
                <div className="mt-12 p-8 bg-black rounded-[2.5rem] overflow-hidden relative group">
                  <h3 className="text-white font-bold mb-4 flex items-center gap-2 text-sm uppercase tracking-widest">
                    <i className="fab fa-youtube text-red-500"></i> Reportage Vidéo
                  </h3>
                  <div className="aspect-video">
                    <iframe
                      className="w-full h-full rounded-xl"
                      src={`https://www.youtube.com/embed/${videoId}`}
                      frameBorder="0"
                      allowFullScreen
                    ></iframe>
                  </div>
                </div>
              )}

              <div className="mt-16 pt-8 border-t border-gray-100 flex justify-between items-center">
                <Link to="/" className="text-gray-400 hover:text-black font-black uppercase text-xs tracking-[0.2em] transition-all">
                  <i className="fas fa-long-arrow-alt-left mr-2"></i> Retour aux réalisations
                </Link>
              </div>
            </article>

            <aside className="lg:w-1/3 space-y-12">
              <div className="sticky top-12">
                <h3 className="text-xl font-black text-gray-900 mb-8 uppercase tracking-tighter">
                  Ça pourra vous <span className="text-[#b54d03]">intéresser</span> !
                </h3>

                <div className="space-y-8">
                  {suggestions.map((suggest) => (
                    <Link key={suggest.id} to={`/article?id=${suggest.id}`} className="group flex gap-4 items-start border-b border-gray-50 pb-6 transition-all hover:translate-x-2">
                      <div className="w-24 h-24 shrink-0 rounded-2xl overflow-hidden shadow-sm">
                        <img
                          src={resolveImage(suggest.image_couverture)}
                          className="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
                          alt=""
                        />
                      </div>
                      <div className="flex flex-col">
                        <span className="text-[10px] font-black text-[#62b647] uppercase tracking-widest mb-1">
                          {formatDate(suggest.date_publication)}
                        </span>
                        <h4 className="font-bold text-gray-800 leading-snug group-hover:text-[#b54d03] transition-colors line-clamp-2 uppercase text-sm">
                          {suggest.titre}
                        </h4>
                      </div>
                    </Link>
                  ))}
                </div>

                <div className="mt-12 p-8 bg-[#62b647] rounded-[2rem] text-white shadow-xl shadow-green-200/50">
                  <h4 className="text-xl font-black mb-4 leading-tight">Suivez nos impacts au quotidien.</h4>
                  <p className="text-white/80 text-sm mb-6">Wapandaji travaille pour la résilience sociale et le leadership.</p>
                  <div className="w-12 h-1 bg-white/30 rounded-full"></div>
                </div>
              </div>
            </aside>

          </div>
        </main>
      </div>
    </>
  )
}
