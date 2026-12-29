import { getPublications } from '../data/store.js'

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']

function formatDate(date) {
  const day = String(date.getDate()).padStart(2, '0')
  return `${day} ${MONTHS[date.getMonth()]} ${date.getFullYear()}`
}

export default function Dashboard() {
  const totalArticles = getPublications().length
  const today = formatDate(new Date())

  return (
    <main className="flex-grow p-8">
      <style>{`
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card { animation: slideUp 0.5s ease-out forwards; }
      `}</style>

      <header className="mb-10 flex justify-between items-center">
        <div>
          <h1 className="text-2xl font-black text-gray-800 uppercase tracking-tighter">Tableau de bord</h1>
          <p className="text-gray-500 text-sm">Vue d'ensemble de vos activités.</p>
        </div>
        <div className="text-xs font-black text-gray-400 uppercase tracking-widest bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
          {today}
        </div>
      </header>

      <div className="sticky top-8 z-30 grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div className="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style={{ animationDelay: '0.1s' }}>
          <div className="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600">
            <i className="fas fa-newspaper text-xl"></i>
          </div>
          <div>
            <span className="block text-3xl font-black text-gray-800 tracking-tighter">{totalArticles}</span>
            <span className="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Articles publiés</span>
          </div>
        </div>

        <div className="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style={{ animationDelay: '0.2s' }}>
          <div className="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-[#62b647]">
            <i className="fas fa-tasks text-xl"></i>
          </div>
          <div>
            <span className="block text-3xl font-black text-gray-800 tracking-tighter">24</span>
            <span className="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Projets réalisés</span>
          </div>
        </div>

        <div className="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style={{ animationDelay: '0.3s' }}>
          <div className="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
            <i className="fas fa-layer-group text-xl"></i>
          </div>
          <div>
            <span className="block text-3xl font-black text-gray-800 tracking-tighter">10</span>
            <span className="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Domaines d'action</span>
          </div>
        </div>
      </div>

      <div className="relative z-10 bg-white rounded-[3rem] shadow-sm border border-gray-100 p-10 min-h-[1200px] mt-20">
        <div className="flex items-center justify-between mb-10">
          <div>
            <h2 className="text-xl font-black text-gray-800 uppercase tracking-tighter">Gestion du contenu</h2>
            <div className="h-1.5 w-10 bg-[#62b647] rounded-full mt-1"></div>
          </div>
          <button className="bg-gray-50 hover:bg-gray-100 text-gray-400 px-4 py-2 rounded-xl text-xs font-black transition-all">
            VOIR TOUT <i className="fas fa-arrow-right ml-2"></i>
          </button>
        </div>

        <div className="space-y-4">
          {Array.from({ length: 15 }, (_, i) => (
            <div
              key={i}
              className="p-4 border border-gray-50 rounded-2xl hover:bg-gray-50 transition-colors flex items-center justify-between group"
            >
              <div className="flex items-center gap-4">
                <div className="w-12 h-12 bg-gray-100 rounded-xl"></div>
                <div>
                  <div className="h-4 w-48 bg-gray-100 rounded mb-2 group-hover:bg-gray-200"></div>
                  <div className="h-3 w-32 bg-gray-50 rounded"></div>
                </div>
              </div>
              <div className="h-8 w-8 bg-gray-50 rounded-full"></div>
            </div>
          ))}
        </div>
      </div>
    </main>
  )
}
