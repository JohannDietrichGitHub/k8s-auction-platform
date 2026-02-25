import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    console.error('API Error:', error.message, error.response?.status, error.response?.data)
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
