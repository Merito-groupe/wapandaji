import { useSearchParams, Link } from 'react-router-dom'
import { getPublications } from '../data/store.js'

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

function stripTags(html) {
  return (html || '').replace(/<[^>]*>/g, '')
}

export default function Publications() {
  const [searchParams] = useSearchParams()
  const parsedPage = parseInt(searchParams.get('p') || '1', 10)
  const page = parsedPage && parsedPage > 0 ? parsedPage : 1
  const limit = 6

  const allArticles = getPublications()
    .slice()
    .sort((a, b) => new Date(b.date_publication) - new Date(a.date_publication))
  const totalPages = Math.ceil(allArticles.length / limit)
  const offset = (page - 1) * limit
  const articles = allArticles.slice(offset, offset + limit)

  return (
    <>
      <style>{`
        /* Animation d'entrée */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-reveal { animation: fadeInUp 0.6s ease-out forwards; }

        /* Effet Carte 3D */
        .card-3d-container { perspective: 1000px; }
        .card-3d {
            transition: transform 0.5s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.5s;
            transform-style: preserve-3d;
        }
        .card-3d:hover {
            transform: rotateX(2deg) rotateY(-2deg) translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        /* Style Pagination */
        .page-link-active {
            background: #62b647;
            color: white;
            box-shadow: 0 10px 20px -5px rgba(98, 182, 71, 0.4);
        }
      `}</style>

      <div className="bg-white min-h-screen">
        <div className="bg-gray-50 py-12 border-b border-gray-100">
          <div className="container mx-auto px-6">
            <nav className="flex mb-4 text-sm font-bold uppercase tracking-widest" aria-label="Breadcrumb">
              <ol className="flex items-center space-x-2">
                <li><Link to="/home" className="text-gray-400 hover:text-[#62b647] transition-colors">Accueil</Link></li>
                <li className="text-gray-300">/</li>
                <li className="text-[#b54d03]">Publications</li>
              </ol>
            </nav>
            <h1 className="text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tighter">
              Toutes nos <span className="text-[#62b647]">Actualités</span>
            </h1>
          </div>
        </div>

        <section className="py-20 container mx-auto px-6">
          {articles.length > 0 ? (
            <>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                {articles.map((article, index) => {
                  const delay = (index % 3) * 0.1
                  const imagePath = resolveImage(article.image_couverture)
                  return (
                    <div key={article.id} className="card-3d-container animate-reveal" style={{ animationDelay: `${delay}s` }}>
                      <Link to={`/article?id=${article.id}`} className="block h-full">
                        <article className="card-3d bg-white rounded-[2.5rem] overflow-hidden border border-gray-50 h-full flex flex-col">
                          <div className="relative aspect-[4/3] overflow-hidden">
                            <img src={imagePath} className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="" />
                            <div className="absolute top-5 left-5">
                              <span className="px-4 py-1.5 bg-white/90 backdrop-blur-md text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm">
                                {article.type_contenu}
                              </span>
                            </div>
                          </div>

                          <div className="p-8 flex-grow flex flex-col">
                            <span className="text-[#62b647] text-[10px] font-black uppercase tracking-[0.2em] mb-3">
                              {formatDate(article.date_publication)}
                            </span>
                            <h3 className="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-[#b54d03] transition-colors">
                              {article.titre}
                            </h3>
                            <p className="text-gray-500 text-sm line-clamp-3 mb-6 leading-relaxed">
                              {stripTags(article.contenu)}
                            </p>
                            <div className="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                              <span className="text-[#b54d03] font-black text-[10px] uppercase tracking-widest">Lire l'article</span>
                              <i className="fas fa-arrow-right text-[#b54d03] text-xs"></i>
                            </div>
                          </div>
                        </article>
                      </Link>
                    </div>
                  )
                })}
              </div>

              {totalPages > 1 && (
                <div className="mt-20 flex justify-center items-center space-x-3">
                  {page > 1 && (
                    <Link to={`/publications?p=${page - 1}`} className="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-gray-100 text-gray-400 hover:border-[#62b647] hover:text-[#62b647] transition-all">
                      <i className="fas fa-chevron-left text-xs"></i>
                    </Link>
                  )}

                  {Array.from({ length: totalPages }, (_, i) => i + 1).map((i) => (
                    <Link
                      key={i}
                      to={`/publications?p=${i}`}
                      className={`w-12 h-12 flex items-center justify-center rounded-2xl font-black text-sm transition-all ${i === page ? 'page-link-active' : 'bg-white border border-gray-100 text-gray-400 hover:bg-gray-50'}`}
                    >
                      {i}
                    </Link>
                  ))}

                  {page < totalPages && (
                    <Link to={`/publications?p=${page + 1}`} className="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-gray-100 text-gray-400 hover:border-[#62b647] hover:text-[#62b647] transition-all">
                      <i className="fas fa-chevron-right text-xs"></i>
                    </Link>
                  )}
                </div>
              )}
            </>
          ) : (
            <div className="py-20 text-center">
              <i className="fas fa-newspaper text-gray-100 text-8xl mb-6"></i>
              <p className="text-gray-400 font-bold uppercase tracking-widest">Aucun article trouvé</p>
            </div>
          )}
        </section>
      </div>
    </>
  )
}
