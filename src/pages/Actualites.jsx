export default function Actualites() {
  return (
    <section className="py-20">
      <div className="container mx-auto px-6 text-center">
        <h1 className="text-5xl font-bold text-primary mb-6">Actualités</h1>
        <p className="text-xl text-gray-600 mb-12">
          Suivez les dernières nouvelles de nos activités dans la province du Tanganyika.
        </p>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-10 text-left">
          <div className="border-l-4 border-secondary p-6 bg-gray-50">
            <h3 className="font-bold text-xl">Titre de l'article 1</h3>
            <p className="text-gray-500">Contenu à venir après la connexion à PostgreSQL...</p>
          </div>
          <div className="border-l-4 border-secondary p-6 bg-gray-50">
            <h3 className="font-bold text-xl">Titre de l'article 2</h3>
            <p className="text-gray-500">Contenu à venir après la connexion à PostgreSQL...</p>
          </div>
        </div>
      </div>
    </section>
  )
}
