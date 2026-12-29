import { useEffect, useRef, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import { login } from '../data/store.js'
import loginBg from '../../login-bg.mp4'

const ERROR_MESSAGES = {
  auth: 'Identifiants incorrects.',
  empty: 'Champs obligatoires manquants.',
  server: 'Erreur de connexion serveur.',
}

function getErrorMessage(code) {
  return ERROR_MESSAGES[code] || 'Une erreur est survenue.'
}

export default function Connexion() {
  const navigate = useNavigate()
  const [searchParams] = useSearchParams()
  const errorParam = searchParams.get('error')
  const hasErrorParam = searchParams.has('error')

  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState(() => (hasErrorParam ? getErrorMessage(errorParam) : ''))
  const [fading, setFading] = useState(false)
  const cardRef = useRef(null)

  // Synchronise le message lorsque l'URL contient ?error=...
  useEffect(() => {
    if (hasErrorParam) {
      setError(getErrorMessage(errorParam))
      setFading(false)
    }
  }, [hasErrorParam, errorParam])

  // Suppression de l'erreur après 2 secondes (comportement du script PHP d'origine)
  useEffect(() => {
    if (!error) return
    setFading(false)
    const fadeTimer = setTimeout(() => setFading(true), 2000)
    const removeTimer = setTimeout(() => {
      setError('')
      setFading(false)
    }, 2500)
    return () => {
      clearTimeout(fadeTimer)
      clearTimeout(removeTimer)
    }
  }, [error])

  // Animation 3D de la carte
  useEffect(() => {
    const handleMouseMove = (e) => {
      if (window.innerWidth > 1024 && cardRef.current) {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 30
        const yAxis = (window.innerHeight / 2 - e.pageY) / 30
        cardRef.current.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`
      }
    }
    document.addEventListener('mousemove', handleMouseMove)
    return () => document.removeEventListener('mousemove', handleMouseMove)
  }, [])

  const handleSubmit = (e) => {
    e.preventDefault()

    if (!username.trim() || !password) {
      setError('Champs obligatoires manquants.')
      return
    }

    if (login(username, password)) {
      navigate('/admin/dashboard')
    } else {
      setError('Identifiants incorrects.')
    }
  }

  return (
    <div className="flex items-center justify-center min-h-screen">
      <style>{`
        :root {
            --glass-bg: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.25);
            --font-main: 'Cooper BT', sans-serif;
        }

        body {
            font-family: var(--font-main);
            margin: 0;
            overflow: hidden;
            background: #000;
        }

        /* Vidéo Background */
        .video-bg {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1;
            object-fit: cover;
            filter: brightness(0.4) contrast(1.1);
        }

        /* Effet de Verre */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 30px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .input-group input {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: #62b647;
            box-shadow: 0 0 15px rgba(98, 182, 71, 0.3);
            outline: none;
        }

        .btn-glow {
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .btn-glow::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
            transform: rotate(45deg);
            transition: 0.6s;
        }

        .btn-glow:hover::after { left: 100%; }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        .float-anim { animation: floating 4s ease-in-out infinite; }

        /* Animation de sortie pour l'erreur */
        .fade-out {
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.5s ease;
        }
      `}</style>

      <video autoPlay muted loop playsInline className="video-bg">
        <source src={loginBg} type="video/mp4" />
        Your browser does not support the video tag.
      </video>

      <div className="fixed inset-0 bg-gradient-to-tr from-black/60 via-transparent to-[#b54d03]/20 z-0"></div>

      <div className="container relative z-10 px-6 max-w-md">
        {error && (
          <div
            id="error-alert"
            className={`bg-red-500/20 border border-red-500/50 backdrop-blur-md text-red-200 p-4 rounded-2xl text-sm mb-6 text-center shadow-2xl transition-all duration-500${fading ? ' fade-out' : ''}`}
          >
            <i className="fas fa-exclamation-triangle mr-2 text-red-500"></i>
            {error}
          </div>
        )}

        <div className="text-center mb-8 float-anim">
          <img src="/assets/img/logoo.png" alt="Logo Wapandaji" className="h-20 mx-auto shadow-2xl" />
          {/* <h1 className="text-white text-2xl font-black mt-4 tracking-widest uppercase">Espace Admin</h1> */}
        </div>

        <div ref={cardRef} className="glass-card p-10">
          <form onSubmit={handleSubmit} className="space-y-6">
            <div className="input-group">
              <label className="text-gray-300 text-xs uppercase font-black mb-2 block tracking-widest">Utilisateur</label>
              <div className="relative">
                <span className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                  <i className="fas fa-user-shield"></i>
                </span>
                <input
                  type="text"
                  name="username"
                  required
                  value={username}
                  onChange={(e) => setUsername(e.target.value)}
                  className="w-full pl-12 pr-4 py-4 rounded-2xl text-white placeholder-gray-500"
                  placeholder="Identifiant ou Email"
                />
              </div>
            </div>

            <div className="input-group">
              <label className="text-gray-300 text-xs uppercase font-black mb-2 block tracking-widest">Mot de passe</label>
              <div className="relative">
                <span className="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                  <i className="fas fa-lock"></i>
                </span>
                <input
                  type="password"
                  name="password"
                  required
                  value={password}
                  onChange={(e) => setPassword(e.target.value)}
                  className="w-full pl-12 pr-4 py-4 rounded-2xl text-white placeholder-gray-500"
                  placeholder="••••••••••••"
                />
              </div>
            </div>

            <div className="flex items-center justify-between text-[11px] text-gray-400 font-bold">
              <label className="flex items-center cursor-pointer hover:text-white transition">
                <input type="checkbox" className="mr-2 accent-[#62b647]" /> Se souvenir
              </label>
              <a href="#" className="hover:text-[#b54d03] transition font-black uppercase">Accès perdu ?</a>
            </div>

            <button
              type="submit"
              className="btn-glow w-full py-4 bg-[#b54d03] hover:bg-[#62b647] text-white rounded-2xl font-black text-lg shadow-xl shadow-orange-900/40 transition-all active:scale-95"
            >
              SE CONNECTER
            </button>
          </form>
        </div>

        <div className="mt-8 text-center">
          <Link to="/home" className="text-white/40 hover:text-white text-xs transition-all uppercase tracking-widest font-black">
            <i className="fas fa-arrow-left mr-2"></i> Portail Public
          </Link>
        </div>
      </div>
    </div>
  )
}
