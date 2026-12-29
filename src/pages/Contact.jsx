import { useState } from 'react'
import { addMessage } from '../data/store.js'

export default function Contact() {
  const [form, setForm] = useState({ name: '', email: '', subject: '', message: '' })
  const [success, setSuccess] = useState(false)

  const handleChange = (event) => {
    const { name, value } = event.target
    setForm((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (event) => {
    event.preventDefault()

    const nom = form.name.trim()
    const email = form.email.trim()
    const sujet = form.subject.trim()
    const message = form.message.trim()

    if (!nom || !email || !message) return

    addMessage({ nom, email, sujet, message })
    setForm({ name: '', email: '', subject: '', message: '' })
    setSuccess(true)
  }

  const closeModal = () => {
    setSuccess(false)
  }

  return (
    <>
      <style>{`
        .contact-hero {
            position: relative;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('/assets/img/bgactions.png') no-repeat center center;
            background-size: cover;
        }
        .contact-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .modal-confirm {
            display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,0.8); backdrop-filter: blur(5px);
            align-items: center; justify-content: center;
        }
        .modal-confirm.active { display: flex; }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .scale-in { animation: scaleIn 0.3s ease-out forwards; }
      `}</style>

      <div id="successModal" className={`modal-confirm ${success ? 'active' : ''}`}>
        <div className="bg-white p-10 rounded-[2.5rem] text-center max-w-sm w-[90%] shadow-2xl scale-in">
          <div className="w-16 h-16 bg-[#62b647] text-white rounded-full flex items-center justify-center mx-auto mb-4 text-2xl shadow-lg shadow-green-200">
            <i className="fas fa-check"></i>
          </div>
          <h3 className="text-2xl font-black text-gray-800 uppercase italic mb-2">Message Reçu</h3>
          <p className="text-gray-500 text-sm mb-6">Vos informations ont été bien enregistrées dans notre base de données.</p>
          <button onClick={closeModal} className="w-full py-4 bg-gray-900 text-white font-black uppercase text-xs rounded-xl hover:bg-black transition-colors">Fermer</button>
        </div>
      </div>

      <section className="contact-hero py-16">
        <div className="container mx-auto px-6 text-center">
          <h1 className="text-4xl md:text-5xl font-black text-white mb-4 uppercase tracking-tighter">
            Contactez-<span className="text-[#62b647]">Nous</span>
          </h1>
          <p className="text-gray-200 max-w-xl mx-auto font-light leading-relaxed">
            Une question sur nos projets ou une envie de soutenir nos actions à Kalemie ? Notre équipe vous répond.
          </p>
        </div>
      </section>

      <section className="py-12 -mt-10">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div className="space-y-6">
              <div className="contact-glass p-8 rounded-[2.5rem] shadow-xl">
                <h2 className="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Nos Coordonnées</h2>

                <div className="space-y-8">
                  <div className="flex items-start gap-4">
                    <div className="w-12 h-12 bg-[#62b647] rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-green-900/20">
                      <i className="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                      <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest">Bureau</p>
                      <p className="text-gray-700 font-bold leading-snug">Av. Kalemie, Quartier Industriel,<br />Kalemie, Prov. du Tanganyika</p>
                    </div>
                  </div>

                  <div className="flex items-start gap-4">
                    <div className="w-12 h-12 bg-[#b54d03] rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-orange-900/20">
                      <i className="fas fa-phone-alt"></i>
                    </div>
                    <div>
                      <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest">Téléphone</p>
                      <p className="text-gray-700 font-bold">+243 (0) 81 000 000 00</p>
                    </div>
                  </div>

                  <div className="flex items-start gap-4">
                    <div className="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white shrink-0 shadow-lg shadow-blue-900/20">
                      <i className="fas fa-envelope"></i>
                    </div>
                    <div>
                      <p className="text-[10px] font-black uppercase text-gray-400 tracking-widest">Email</p>
                      <p className="text-gray-700 font-bold">contact@votre-ong.org</p>
                    </div>
                  </div>
                </div>

                <div className="mt-10 pt-8 border-t border-gray-100 flex gap-4">
                  <a href="#" className="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i className="fab fa-facebook-f"></i></a>
                  <a href="#" className="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i className="fab fa-twitter"></i></a>
                  <a href="#" className="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-[#62b647] hover:text-white transition-all"><i className="fab fa-linkedin-in"></i></a>
                </div>
              </div>
            </div>

            <div className="lg:col-span-2">
              <div className="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-xl border border-gray-100">
                <h2 className="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Laissez un message</h2>
                <form onSubmit={handleSubmit} className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div className="space-y-2">
                    <label className="text-[10px] font-black uppercase text-gray-500 ml-2">Nom Complet</label>
                    <input type="text" name="name" required placeholder="Jean Mukendi" value={form.name} onChange={handleChange} className="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all" />
                  </div>
                  <div className="space-y-2">
                    <label className="text-[10px] font-black uppercase text-gray-500 ml-2">Email</label>
                    <input type="email" name="email" required placeholder="votre@email.com" value={form.email} onChange={handleChange} className="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all" />
                  </div>
                  <div className="md:col-span-2 space-y-2">
                    <label className="text-[10px] font-black uppercase text-gray-500 ml-2">Sujet</label>
                    <input type="text" name="subject" placeholder="Objet de votre message" value={form.subject} onChange={handleChange} className="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all" />
                  </div>
                  <div className="md:col-span-2 space-y-2">
                    <label className="text-[10px] font-black uppercase text-gray-500 ml-2">Message</label>
                    <textarea name="message" rows="5" required placeholder="Écrivez ici votre message..." value={form.message} onChange={handleChange} className="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 outline-none focus:border-[#62b647] transition-all resize-none"></textarea>
                  </div>
                  <div className="md:col-span-2 pt-4">
                    <button type="submit" className="w-full md:w-auto px-10 py-4 bg-[#62b647] text-white font-black uppercase text-xs tracking-widest rounded-2xl shadow-lg hover:scale-105 transition-all">
                      Envoyer le Message <i className="fas fa-paper-plane ml-2"></i>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="h-[400px] w-full bg-gray-200 mt-12 grayscale">
        <iframe className="w-full h-full border-0"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15886.666666666666!2d29.183333!3d-5.916667!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1976000000000001%3A0x0000000000000000!2sKalemie%2C%20Congo-Kinshasa!5e0!3m2!1sfr!2sfr!4v1625000000000"
          allowFullScreen loading="lazy"></iframe>
      </section>
    </>
  )
}
