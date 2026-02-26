import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '@/pages/HomePage.vue'
import ArticleDetailPage from '@/pages/ArticleDetailPage.vue'
import CreateArticlePage from '@/pages/CreateArticlePage.vue'
import RegisterPage from '@/pages/RegisterPage.vue'
import LoginPage from '@/pages/LoginPage.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomePage },
    { path: '/articles/:id', name: 'article-detail', component: ArticleDetailPage },
    { path: '/sell', name: 'create-article', component: CreateArticlePage },
    { path: '/register', name: 'register', component: RegisterPage },
    { path: '/login', name: 'login', component: LoginPage },
  ],
})

export default router
