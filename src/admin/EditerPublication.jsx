import { useEffect, useRef, useState } from 'react'
import { Link, Navigate, useNavigate, useSearchParams } from 'react-router-dom'
import { getPublication, updatePublication } from '../data/store.js'

function resolveMediaPath(path) {
  if (!path) return ''
  if (path.startsWith('/') || path.startsWith('data:') || path.startsWith('http')) return path
  if (path.startsWith('public/')) return `/${path.slice('public/'.length)}`
  if (path.startsWith('../')) return path.replace(/^\.\.\//, '/')
  return `/${path}`
}

function EditerPublicationForm({ id, publication }) {
  const navigate = useNavigate()
  const editorRef = useRef(null)
  const quillRef = useRef(null)

  const [titre, setTitre] = useState(publication.titre || '')
  const [contenu, setContenu] = useState(publication.contenu || '')
  const [videoUrl, setVideoUrl] = useState(publication.video_url || '')
  const [imagePreview, setImagePreview] = useState(publication.image_couverture || null)
  const [newImage, setNewImage] = useState(null)
  const [newPdf, setNewPdf] = useState(null)
  const [showPreview, setShowPreview] = useState(false)
  const [previewTitle, setPreviewTitle] = useState('')
  const [previewBody, setPreviewBody] = useState('')

  useEffect(() => {
    const container = editorRef.current
    if (!container || !window.Quill || quillRef.current) return

    const quill = new window.Quill(container, {
      theme: 'snow',
      modules: {
        toolbar: [
          ['bold', 'italic'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['link', 'clean'],
        ],
      },
    })

    quillRef.current = quill
    quill.root.innerHTML = publication.contenu || ''
    setContenu(quill.root.innerHTML)
    quill.on('text-change', () => {
      setContenu(quill.root.innerHTML)
    })
  }, [publication])

  const handleImageChange = (event) => {
    const file = event.target.files && event.target.files[0]
    if (!file) {
      setNewImage(null)
      setImagePreview(publication.image_couverture || null)
      return
    }
    const reader = new FileReader()
    reader.onload = () => {
      const result = typeof reader.result === 'string' ? reader.result : null
      setNewImage(result)
      if (result) setImagePreview(result)
    }
    reader.readAsDataURL(file)
  }

  const handlePdfChange = (event) => {
    const file = event.target.files && event.target.files[0]
    setNewPdf(file ? file.name : null)
  }

  const openPreview = () => {
    const quill = quillRef.current
    if (!quill) return
    setPreviewTitle(titre)
    setPreviewBody(quill.root.innerHTML)
    setShowPreview(true)
  }

  const closePreview = () => {
    setShowPreview(false)
  }

  const handleSubmit = (event) => {
    if (event) event.preventDefault()
    const quill = quillRef.current
    if (!quill) return

    updatePublication(id, {
      titre: titre.trim(),
      contenu: quill.root.innerHTML,
      image_couverture: newImage || publication.image_couverture || null,
      fichier_pdf: newPdf || publication.fichier_pdf || null,
      video_url: videoUrl.trim(),
    })
    navigate('/admin/publications?updated=1')
  }

  return (
    <main className="flex-grow p-8">
      <style>{`
        .ql-container { border-bottom-left-radius: 1.5rem; border-bottom-right-radius: 1.5rem; font-size: 1rem; height: 350px; }
        .ql-toolbar { border-top-left-radius: 1.5rem; border-top-right-radius: 1.5rem; background: #f8fafc; }
      `}</style>

      <div className="max-w-6xl mx-auto">
        <div className="flex items-center justify-between mb-8">
          <h1 className="text-2xl font-black text-gray-800 uppercase tracking-tighter">Modifier l'article</h1>
          <Link to="/admin/publications" className="text-gray-400 hover:text-black font-bold text-sm transition-colors">
            ANNULER
          </Link>
        </div>

        <form id="pub-form" onSubmit={handleSubmit} className="flex flex-col lg:flex-row gap-8">
          <div className="lg:w-2/3 space-y-6">
            <div className="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
              <label className="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Titre</label>
              <input
                type="text"
                name="titre"
                id="titre_field"
                required
                value={titre}
                onChange={(event) => setTitre(event.target.value)}
                className="w-full text-2xl font-bold border-b-2 border-gray-100 focus:border-[#b54d03] outline-none pb-2 mb-8"
              />

              <label className="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Contenu</label>
              <div id="editor" ref={editorRef} className="bg-gray-50"></div>
              <input type="hidden" name="contenu" id="contenu_html" value={contenu} readOnly />
            </div>
          </div>

          <div className="lg:w-1/3 space-y-6">
            <div className="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-8">
              <button
                type="button"
                onClick={openPreview}
                className="w-full py-4 bg-[#b54d03] text-white font-black rounded-2xl shadow-lg hover:bg-black transition-all duration-300 mb-4 uppercase text-sm"
              >
                Prévisualiser les changements
              </button>

              <div className="mt-8 space-y-5">
                <h3 className="text-xs font-black uppercase text-gray-400 border-b pb-2 tracking-widest">Médias actuels</h3>

                {imagePreview && (
                  <div className="relative group rounded-xl overflow-hidden mb-2">
                    <img src={resolveMediaPath(imagePreview)} className="w-full h-32 object-cover opacity-80" alt="" />
                    <div className="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[10px] font-bold uppercase">
                      Image Actuelle
                    </div>
                  </div>
                )}

                <div>
                  <label className="text-[10px] font-black text-gray-400 uppercase">Remplacer l'image</label>
                  <input
                    type="file"
                    name="image"
                    accept="image/*"
                    className="w-full mt-1 text-xs"
                    onChange={handleImageChange}
                  />
                </div>

                <div>
                  <label className="text-[10px] font-black text-gray-400 uppercase">Lien YouTube</label>
                  <input
                    type="url"
                    name="video_url"
                    id="video_field"
                    value={videoUrl}
                    onChange={(event) => setVideoUrl(event.target.value)}
                    className="w-full mt-1 p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm"
                  />
                </div>

                <div>
                  <label className="text-[10px] font-black text-gray-400 uppercase">
                    Remplacer le PDF ({publication.fichier_pdf ? 'Présent' : 'Aucun'})
                  </label>
                  <input
                    type="file"
                    name="pdf_file"
                    accept=".pdf"
                    className="w-full mt-1 text-xs"
                    onChange={handlePdfChange}
                  />
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div
        id="previewModal"
        className={`fixed inset-0 z-[100] ${showPreview ? '' : 'hidden'} overflow-y-auto bg-black/80 backdrop-blur-sm p-4`}
      >
        <div className="max-w-4xl mx-auto bg-white rounded-3xl overflow-hidden my-10 shadow-2xl">
          <div className="p-6 border-b flex justify-between items-center bg-gray-50">
            <h3 className="font-black uppercase text-gray-400 text-xs tracking-widest">Aperçu avant mise à jour</h3>
            <button type="button" onClick={closePreview} className="text-gray-400 hover:text-red-500">
              <i className="fas fa-times fa-lg"></i>
            </button>
          </div>
          <div className="p-10">
            <h1 id="previewTitle" className="text-4xl font-black text-gray-900 mb-6 leading-tight">{previewTitle}</h1>
            <div
              id="previewBody"
              className="prose prose-slate max-w-none text-gray-700 leading-relaxed"
              dangerouslySetInnerHTML={{ __html: previewBody }}
            ></div>
          </div>
          <div className="p-6 bg-gray-50 border-t flex flex-col sm:flex-row gap-4">
            <button
              type="button"
              onClick={closePreview}
              className="flex-1 py-4 bg-gray-200 text-gray-600 font-black rounded-2xl uppercase text-sm"
            >
              Retour
            </button>
            <button
              type="button"
              onClick={handleSubmit}
              id="finalSubmitBtn"
              className="flex-1 py-4 bg-[#62b647] text-white font-black rounded-2xl hover:bg-[#b54d03] transition-all uppercase text-sm"
            >
              Sauvegarder les modifications <i className="fas fa-save ml-2"></i>
            </button>
          </div>
        </div>
      </div>
    </main>
  )
}

export default function EditerPublication() {
  const [searchParams] = useSearchParams()
  const id = searchParams.get('id')

  if (!id) {
    return <Navigate to="/admin/publications" replace />
  }

  const publication = getPublication(id)

  if (!publication) {
    return (
      <main className="flex-grow p-8">
        <p>Publication introuvable.</p>
      </main>
    )
  }

  return <EditerPublicationForm key={id} id={id} publication={publication} />
}
