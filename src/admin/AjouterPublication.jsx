import { useEffect, useRef, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { addPublication } from '../data/store.js'

export default function AjouterPublication() {
  const navigate = useNavigate()
  const editorRef = useRef(null)
  const quillRef = useRef(null)

  const [titre, setTitre] = useState('')
  const [contenu, setContenu] = useState('')
  const [videoUrl, setVideoUrl] = useState('')
  const [imageData, setImageData] = useState(null)
  const [pdfName, setPdfName] = useState(null)
  const [showPreview, setShowPreview] = useState(false)
  const [previewTitle, setPreviewTitle] = useState('')
  const [previewBody, setPreviewBody] = useState('')
  const [submitting, setSubmitting] = useState(false)

  useEffect(() => {
    const container = editorRef.current
    if (!container || !window.Quill || quillRef.current) return

    const quill = new window.Quill(container, {
      theme: 'snow',
      placeholder: 'Racontez votre histoire...',
      modules: {
        toolbar: [
          ['bold', 'italic'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['link', 'clean'],
        ],
      },
    })

    quillRef.current = quill
    quill.on('text-change', () => {
      setContenu(quill.root.innerHTML)
    })
    setContenu(quill.root.innerHTML)
  }, [])

  // Verrouille le scroll de la page lorsque l'aperçu est ouvert
  useEffect(() => {
    document.body.style.overflow = showPreview ? 'hidden' : 'auto'
    return () => {
      document.body.style.overflow = 'auto'
    }
  }, [showPreview])

  const handleImageChange = (event) => {
    const file = event.target.files && event.target.files[0]
    if (!file) {
      setImageData(null)
      return
    }
    const reader = new FileReader()
    reader.onload = () => {
      setImageData(typeof reader.result === 'string' ? reader.result : null)
    }
    reader.readAsDataURL(file)
  }

  const handlePdfChange = (event) => {
    const file = event.target.files && event.target.files[0]
    setPdfName(file ? file.name : null)
  }

  const openPreview = () => {
    const quill = quillRef.current
    if (!titre.trim() || !quill || quill.getText().trim().length === 0) {
      window.alert('Le titre et le contenu sont obligatoires.')
      return
    }
    setPreviewTitle(titre)
    setPreviewBody(quill.root.innerHTML)
    setShowPreview(true)
  }

  const closePreview = () => {
    setShowPreview(false)
  }

  const handleSubmit = (event) => {
    if (event) event.preventDefault()
    if (submitting) return

    const quill = quillRef.current
    if (!titre.trim() || !quill || quill.getText().trim().length === 0) {
      window.alert('Le titre et le contenu sont obligatoires.')
      return
    }

    const trimmedVideo = videoUrl.trim()
    let type = 'actualite'
    if (trimmedVideo) type = 'video'
    if (pdfName) type = 'document'

    setSubmitting(true)
    addPublication({
      titre: titre.trim(),
      contenu: quill.root.innerHTML,
      image_couverture: imageData,
      type_contenu: type,
      fichier_pdf: pdfName,
      video_url: trimmedVideo || null,
    })
    navigate('/admin/publications?success=1')
  }

  return (
    <main className="flex-grow p-8">
      <style>{`
        .ql-container { border-bottom-left-radius: 1.5rem; border-bottom-right-radius: 1.5rem; font-size: 1rem; height: 350px; }
        .ql-toolbar { border-top-left-radius: 1.5rem; border-top-right-radius: 1.5rem; background: #f8fafc; border-color: #f1f5f9!important; }
        .ql-editor.ql-blank::before { color: #94a3b8; font-style: normal; }
      `}</style>

      <div className="max-w-6xl mx-auto">
        <form id="pub-form" onSubmit={handleSubmit} className="flex flex-col lg:flex-row gap-8">
          <div className="lg:w-2/3 space-y-6">
            <div className="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
              <label className="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Titre de l'actualité</label>
              <input
                type="text"
                name="titre"
                id="titre_field"
                required
                value={titre}
                onChange={(event) => setTitre(event.target.value)}
                className="w-full text-2xl font-bold border-b-2 border-gray-100 focus:border-[#b54d03] outline-none pb-2 mb-8 transition-colors"
                placeholder="Entrez le titre ici..."
              />

              <label className="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Corps de l'article</label>
              <div id="editor" ref={editorRef} className="bg-gray-50 border-none"></div>
              <input type="hidden" name="contenu" id="contenu_html" value={contenu} readOnly />
            </div>
          </div>

          <div className="lg:w-1/3 space-y-6">
            <div className="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-8">
              <button
                type="button"
                onClick={openPreview}
                className="w-full py-4 bg-[#b54d03] text-white font-black rounded-2xl shadow-lg hover:bg-black transition-all duration-300 mb-4"
              >
                <i className="fas fa-eye mr-2"></i> PRÉVISUALISER
              </button>

              <div className="mt-8 space-y-5">
                <h3 className="text-xs font-black uppercase text-gray-400 border-b pb-2 tracking-widest">Médias & Documents</h3>
                <div>
                  <label className="text-[10px] font-black text-gray-400 uppercase">Image de couverture</label>
                  <input
                    type="file"
                    name="image"
                    id="image_input"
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
                    placeholder="https://youtube.com/..."
                  />
                </div>
                <div>
                  <label className="text-[10px] font-black text-gray-400 uppercase">Fichier PDF</label>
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
        <div className="max-w-4xl mx-auto bg-white rounded-3xl overflow-hidden my-10 shadow-2xl animate-in fade-in zoom-in duration-300">
          <div className="p-6 border-b flex justify-between items-center bg-gray-50">
            <h3 className="font-black uppercase text-gray-400 text-xs tracking-widest">Aperçu du rendu final</h3>
            <button type="button" onClick={closePreview} className="text-gray-400 hover:text-red-500 transition-colors">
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
              className="flex-1 py-4 bg-gray-200 text-gray-600 font-black rounded-2xl hover:bg-gray-300 transition-all uppercase text-sm"
            >
              Modifier
            </button>
            <button
              type="button"
              onClick={handleSubmit}
              id="finalSubmitBtn"
              disabled={submitting}
              className="flex-1 py-4 bg-[#62b647] text-white font-black rounded-2xl hover:bg-[#b54d03] transition-all uppercase text-sm shadow-xl shadow-green-900/20"
            >
              {submitting ? (
                <>
                  <i className="fas fa-circle-notch fa-spin"></i> ENVOI...
                </>
              ) : (
                <>
                  Confirmer et Publier <i className="fas fa-check-circle ml-2"></i>
                </>
              )}
            </button>
          </div>
        </div>
      </div>
    </main>
  )
}
