const KEYS = {
  publications: 'wapandaji_publications',
  projets: 'wapandaji_projets',
  messages: 'wapandaji_messages',
  session: 'wapandaji_admin_session',
}

function read(key, fallback) {
  try {
    const raw = localStorage.getItem(key)
    return raw ? JSON.parse(raw) : fallback
  } catch {
    return fallback
  }
}

function write(key, value) {
  localStorage.setItem(key, JSON.stringify(value))
}

const daysAgo = (n) => new Date(Date.now() - n * 86400000).toISOString()

export const demoPublications = [
  {
    id: 1,
    titre: "Autonomisation economique des femmes de Kalemie",
    contenu:
      "<h2>Un pas vers l'autonomie</h2><p>Grace a nos ateliers de couture et de gestion, les femmes de Kalemie developpent leurs activites generatrices de revenus et renforcent leur autonomie financiere.</p><p>Ce projet accompagne plus de 120 femmes dans la creation de petites entreprises solidaires.</p>",
    image_couverture: '/assets/img/projet-femme.png',
    type_contenu: 'actualite',
    fichier_pdf: null,
    video_url: null,
    auteur_id: 'ADMIN',
    date_publication: daysAgo(2),
  },
  {
    id: 2,
    titre: "Lutte contre les violences basees sur le genre",
    contenu:
      "<h2>Proteger et accompagner</h2><p>Nos equipes animent des sessions de sensibilisation communautaire et offrent un accompagnement psychologique et juridique aux survivantes de violences.</p><p>Un reseau de relais communautaires assure la prevention dans les villages environnants.</p>",
    image_couverture: '/assets/img/hero1.jpg',
    type_contenu: 'actualite',
    fichier_pdf: null,
    video_url: null,
    auteur_id: 'ADMIN',
    date_publication: daysAgo(5),
  },
  {
    id: 3,
    titre: "Securite alimentaire et resilience des menages",
    contenu:
      "<h2>Cultiver l'avenir</h2><p>Distribution de semences ameliorees, formation aux techniques agroecologiques et creation de champs-ecoles accompagnent les productrices de la province du Tanganyika.</p>",
    image_couverture: '/assets/img/hero2.jpg',
    type_contenu: 'actualite',
    fichier_pdf: null,
    video_url: null,
    auteur_id: 'ADMIN',
    date_publication: daysAgo(9),
  },
]

export const demoProjets = [
  { id: 1, titre: 'Autonomisation economique des femmes', bailleur: 'FAO', categorie: 'Autonomisation', periode: '2023 - 2025', description: "Appui aux activites generatrices de revenus des femmes.", image: '/assets/img/projet-couture.png' },
  { id: 2, titre: 'Lutte contre les violences basees sur le genre', bailleur: 'GIZ', categorie: 'Protection', periode: '2024 - 2026', description: "Sensibilisation, prevention et prise en charge des survivantes.", image: '/assets/img/impact-image1.jpg' },
  { id: 3, titre: 'Securite alimentaire et resilience', bailleur: 'PAM', categorie: 'Agriculture', periode: '2022 - 2024', description: "Champs-ecoles et appui aux productrices agricoles.", image: '/assets/img/impact-image2.jpg' },
  { id: 4, titre: "Education et leadership des jeunes filles", bailleur: 'UNICEF', categorie: 'Education', periode: '2025 - 2027', description: "Maintien des filles a l'ecole et clubs de leadership.", image: '/assets/img/impact-image3.jpg' },
]

export const demoMessages = [
  { id: 1, nom: 'Visiteur de test', email: 'visiteur@example.com', sujet: "Demande d information", message: "Ce message a ete insere par le script d initialisation local.", date: daysAgo(1) },
]

export const getPublications = () => read(KEYS.publications, demoPublications)
export const savePublications = (list) => write(KEYS.publications, list)
export const getPublication = (id) => getPublications().find((p) => String(p.id) === String(id))

export function addPublication(data) {
  const list = getPublications()
  const id = list.reduce((max, p) => Math.max(max, Number(p.id) || 0), 0) + 1
  const item = { id, date_publication: new Date().toISOString(), auteur_id: 'ADMIN', ...data }
  savePublications([item, ...list])
  return item
}

export function updatePublication(id, patch) {
  const list = getPublications().map((p) => (String(p.id) === String(id) ? { ...p, ...patch, id: p.id } : p))
  savePublications(list)
}

export function deletePublication(id) {
  savePublications(getPublications().filter((p) => String(p.id) !== String(id)))
}

export const getProjets = () => read(KEYS.projets, demoProjets)
export const getMessages = () => read(KEYS.messages, demoMessages)
export function addMessage(message) {
  const list = getMessages()
  const id = list.reduce((max, m) => Math.max(max, Number(m.id) || 0), 0) + 1
  write(KEYS.messages, [{ id, date: new Date().toISOString(), ...message }, ...list])
}

export function getSession() {
  try {
    return JSON.parse(sessionStorage.getItem(KEYS.session) || 'null')
  } catch {
    return null
  }
}

export function login(identifier, password) {
  const id = (identifier || '').trim()
  const ok = (id === 'ADMIN' || id === 'admin@wapandaji.org') && password === 'admin123'
  if (!ok) return false
  sessionStorage.setItem(KEYS.session, JSON.stringify({ codeagent: 'ADMIN', noms_complet: 'Administrateur Wapandaji', mail: 'admin@wapandaji.org' }))
  return true
}

export function logout() {
  sessionStorage.removeItem(KEYS.session)
}
