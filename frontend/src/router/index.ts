import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '@/pages/HomePage.vue'
import ArticleDetailPage from '@/pages/ArticleDetailPage.vue'
import CreateArticlePage from '@/pages/CreateArticlePage.vue'
import RegisterPage from '@/pages/RegisterPage.vue'
import LoginPage from '@/pages/LoginPage.vue'
import { useAuth } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomePage },
    { path: '/articles/:id', name: 'article-detail', component: ArticleDetailPage },
    { path: '/sell', name: 'create-article', component: CreateArticlePage, meta: { requiresAuth: true } },
    { path: '/register', name: 'register', component: RegisterPage, meta: { guestOnly: true } },
    { path: '/login', name: 'login', component: LoginPage, meta: { guestOnly: true } },
  ],
})

// Navigation Guard - Protection des routes
router.beforeEach(async (to, from, next) => {
  const { isLoggedIn, checkAuth, isLoading } = useAuth()

  // Vérifier l'authentification si pas encore fait
  if (isLoading.value) {
    await checkAuth()
  }

  // Route protégée : rediriger vers login si non connecté
  if (to.meta.requiresAuth && !isLoggedIn.value) {
    next({ name: 'login', query: { redirect: to.fullPath } })
    return
  }

  // Route guest only : rediriger vers home si déjà connecté
  if (to.meta.guestOnly && isLoggedIn.value) {
    next({ name: 'home' })
    return
  }

  next()
})

export default router
