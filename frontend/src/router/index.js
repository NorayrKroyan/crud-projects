import { createRouter, createWebHistory } from 'vue-router'
import ProjectsPage from '../pages/ProjectsPage.vue'

const routes = [
    { path: '/', redirect: '/projects' },
    { path: '/projects', component: ProjectsPage },
]

export default createRouter({
    history: createWebHistory(),
    routes,
})
