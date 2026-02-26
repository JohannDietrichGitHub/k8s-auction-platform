import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: true, // Envoie les cookies automatiquement
})

let isRefreshing = false
let refreshPromise: Promise<any> | null = null

api.interceptors.response.use(
  (response) => response,
  async (error) => {
    const originalRequest = error.config

    // Routes à exclure du refresh automatique (routes d'auth + profile qui peut échouer normalement)
    const excludedPaths = ['/users/login', '/users/register', '/users/refresh', '/users/profile', '/users/logout']
    const isExcludedPath = excludedPaths.some(path => originalRequest.url?.includes(path))

    // Si erreur 401 ET ce n'est pas une route exclue ET ce n'est pas déjà une tentative de refresh
    if (error.response?.status === 401 && !isExcludedPath && !originalRequest._retry) {
      originalRequest._retry = true

      // Éviter les appels multiples au refresh - réutiliser la promesse existante
      if (!isRefreshing) {
        isRefreshing = true
        refreshPromise = api.post('/users/refresh')
          .finally(() => {
            isRefreshing = false
            refreshPromise = null
          })
      }

      try {
        await refreshPromise
        // Rejouer la requête originale
        return api(originalRequest)
      } catch (refreshError) {
        // Si le refresh échoue, rejeter l'erreur originale
        return Promise.reject(error)
      }
    }

    // Ne pas logger les erreurs 401 sur les routes exclues (comportement normal)
    if (!(error.response?.status === 401 && isExcludedPath)) {
      console.error('API Error:', error.message)
    }
    return Promise.reject(error)
  },
)

export interface Article {
  _id?: string
  id?: string
  title: string
  description: string
  category: string
  condition: string
  starting_price: number
  current_price: number
  seller_name: string
  status: string
  bids_count: number
  ends_at: string
  created_at: string
  updated_at?: string
}

export interface Bid {
  _id: string
  article_id: string
  bidder_name: string
  amount: number
  created_at: string
}

export interface CreateArticlePayload {
  title: string
  description: string
  category: string
  condition: string
  starting_price: number
  seller_name: string
  ends_at: string
}

export interface CreateBidPayload {
  bidder_name: string
  amount: number
}

export const getArticles = async (params?: { category?: string; status?: string }) => {
  const res = await api.get<{ data: Article[] }>('/articles', { params })
  return res.data.data
}

export const getArticle = async (id: string) => {
  const res = await api.get<{ data: Article }>(`/articles/${id}`)
  return res.data.data
}

export const createArticle = async (payload: CreateArticlePayload) => {
  const res = await api.post<{ data: Article }>('/articles', payload)
  return res.data.data
}

export const getArticleBids = async (articleId: string) => {
  const res = await api.get<{ data: Bid[] }>(`/articles/${articleId}/bids`)
  return res.data.data
}

export const placeBid = async (articleId: string, payload: CreateBidPayload) => {
  const res = await api.post(`/articles/${articleId}/bids`, payload)
  return res.data
}

export const postLogin = async (email: string, password: string) => {
  const res = await api.post('/users/login', { email, password })
  // Token stocké automatiquement dans un cookie HttpOnly par le backend
  return res.data
}

export const postRegister = async (name: string, email: string, password: string, passwordConfirmation: string) => {
  const res = await api.post('/users/register', { 
    name, 
    email, 
    password, 
    password_confirmation: passwordConfirmation 
  })
  return res.data
}

export const getProfile = async () => {
  const res = await api.get('/users/profile')
  return res.data
}

export const postLogout = async () => {
  const res = await api.post('/users/logout')
  return res.data
}

export const getRefreshToken = async () => {
  const res = await api.post('/users/refresh')
  return res.data
}

export const CATEGORIES: Record<string, string> = {
  electronique: 'Électronique',
  mode: 'Mode',
  maison: 'Maison',
  sport: 'Sport',
  art: 'Art',
  vehicules: 'Véhicules',
  livres: 'Livres',
  jeux: 'Jeux',
  musique: 'Musique',
  autre: 'Autre',
}

export const CONDITIONS: Record<string, string> = {
  neuf: 'Neuf',
  comme_neuf: 'Comme neuf',
  bon: 'Bon état',
  correct: 'Correct',
  pour_pieces: 'Pour pièces',
}
