<script setup>
import { onMounted, ref } from 'vue'
import api from '../../api/resources'
import { dateRange, yearRange } from '../../utils/format'
import { availabilityLabels, joinLabels, workModeLabels } from '../../utils/labels'
import SiteNav from '../../components/SiteNav.vue'
import SiteFooter from '../../components/SiteFooter.vue'
import ContactForm from '../../components/ContactForm.vue'

const loading = ref(true)
const profile = ref(null)
const categories = ref([])
const projects = ref([])
const experiences = ref([])
const education = ref([])
const services = ref([])
const contactLinks = ref([])

function locationText(loc) {
    if (!loc) return null
    return [loc.city, loc.state, loc.country].filter(Boolean).join(', ')
}

onMounted(async () => {
    const [p, c, pr, ex, ed, sv, cl] = await Promise.allSettled([
        api.profile(), api.skillCategories(), api.projects(),
        api.experiences(), api.education(), api.services(), api.contactLinks(),
    ])
    if (p.status === 'fulfilled') profile.value = p.value
    if (c.status === 'fulfilled') categories.value = c.value
    if (pr.status === 'fulfilled') projects.value = pr.value
    if (ex.status === 'fulfilled') experiences.value = ex.value
    if (ed.status === 'fulfilled') education.value = ed.value
    if (sv.status === 'fulfilled') services.value = sv.value
    if (cl.status === 'fulfilled') contactLinks.value = cl.value
    loading.value = false
})
</script>

<template>
    <div id="topo">
        <div v-if="loading" class="page-loader"><span class="spinner" /></div>

        <template v-else>
            <SiteNav :brand="profile?.name || 'Portfólio'" />

            <!-- HERO -->
            <header v-if="profile" class="hero page-x">
                <div class="kicker">Desenvolvedor(a)</div>
                <h1>{{ profile.name }}</h1>
                <p v-if="profile.description" class="lede">{{ profile.description }}</p>
                <div class="hero-actions">
                    <a href="#projetos" class="btn btn-primary">Ver projetos</a>
                    <a href="#contato" class="btn btn-secondary">Falar comigo</a>
                </div>
                <div v-if="contactLinks.length" class="hero-links">
                    <a v-for="link in contactLinks" :key="link.id" :href="link.value" target="_blank" rel="noopener">{{ link.label }}</a>
                </div>
            </header>

            <hr class="hr">

            <!-- SOBRE -->
            <section v-if="profile" id="sobre" class="section about">
                <div class="about-photo">
                    <img v-if="profile.profile_image" :src="profile.profile_image" alt="Foto de perfil">
                    <div v-else class="photo-placeholder">foto</div>
                </div>
                <div class="about-body">
                    <h2>Sobre mim</h2>
                    <p v-if="profile.description" class="about-text">{{ profile.description }}</p>
                    <div class="about-meta">
                        <div v-if="locationText(profile.location)">
                            <div class="eyebrow">Localização</div>
                            <div>{{ locationText(profile.location) }}</div>
                        </div>
                        <div v-if="profile.availability?.length">
                            <div class="eyebrow">Disponibilidade</div>
                            <div>{{ joinLabels(profile.availability, availabilityLabels) }}</div>
                        </div>
                        <div v-if="profile.work_modes?.length">
                            <div class="eyebrow">Modalidade</div>
                            <div>{{ joinLabels(profile.work_modes, workModeLabels) }}</div>
                        </div>
                        <div v-if="profile.languages?.length">
                            <div class="eyebrow">Idiomas</div>
                            <div>{{ profile.languages.map((l) => l.language).join(', ') }}</div>
                        </div>
                    </div>
                </div>
            </section>

            <template v-if="categories.length">
                <hr class="hr">
                <!-- HABILIDADES -->
                <section id="habilidades" class="section">
                    <h2>Habilidades</h2>
                    <div class="skills-grid">
                        <div v-for="cat in categories" :key="cat.id">
                            <div class="kicker skill-kicker">{{ cat.name }}</div>
                            <div class="tag-row">
                                <span v-for="skill in cat.skills" :key="skill.id" class="tag tag-surface">{{ skill.name }}</span>
                            </div>
                        </div>
                    </div>
                </section>
            </template>

            <template v-if="projects.length">
                <hr class="hr">
                <!-- PROJETOS -->
                <section id="projetos" class="section">
                    <h2>Projetos</h2>
                    <div class="projects-grid">
                        <RouterLink
                            v-for="project in projects"
                            :key="project.id"
                            :to="{ name: 'project', params: { slug: project.slug } }"
                            class="project-card"
                        >
                            <div class="project-thumb">
                                <img v-if="project.images?.length" :src="project.images[0].url" :alt="project.name">
                                <div v-else class="thumb-placeholder">screenshot</div>
                            </div>
                            <div class="project-body">
                                <div class="project-title">{{ project.name }}</div>
                                <p class="project-desc">{{ project.short_description }}</p>
                                <div v-if="project.technologies?.length" class="tag-row">
                                    <span v-for="tech in project.technologies.slice(0, 4)" :key="tech" class="tag tag-accent">{{ tech }}</span>
                                </div>
                            </div>
                        </RouterLink>
                    </div>
                </section>
            </template>

            <template v-if="experiences.length">
                <hr class="hr">
                <!-- EXPERIÊNCIA -->
                <section id="experiencia" class="section">
                    <h2>Experiência profissional</h2>
                    <div class="timeline">
                        <div v-for="exp in experiences" :key="exp.id" class="timeline-row">
                            <div class="timeline-date">{{ dateRange(exp.start_date, exp.end_date) }}</div>
                            <div>
                                <div class="timeline-title">{{ exp.role }}</div>
                                <div class="timeline-org">{{ exp.company_name }}</div>
                                <p class="timeline-activities">{{ exp.activities }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </template>

            <template v-if="education.length">
                <hr class="hr">
                <!-- FORMAÇÃO -->
                <section id="formacao" class="section">
                    <h2>Formação</h2>
                    <div class="timeline">
                        <div v-for="item in education" :key="item.id" class="timeline-row">
                            <div class="timeline-date">{{ yearRange(item.start_year, item.end_year) }}</div>
                            <div>
                                <div class="timeline-title">{{ item.course_name }}</div>
                                <div class="timeline-org">{{ item.institution }}</div>
                            </div>
                        </div>
                    </div>
                </section>
            </template>

            <template v-if="services.length">
                <hr class="hr">
                <!-- SERVIÇOS -->
                <section id="servicos" class="section">
                    <h2>Serviços</h2>
                    <div class="services-grid">
                        <div v-for="service in services" :key="service.id" class="card">
                            <div class="service-title">{{ service.title }}</div>
                            <div class="service-desc">{{ service.description }}</div>
                        </div>
                    </div>
                </section>
            </template>

            <hr class="hr">

            <!-- CONTATO -->
            <section id="contato" class="section contact">
                <div>
                    <h2>Contato</h2>
                    <p class="text-muted contact-lede">
                        Aberto a novas oportunidades e projetos. Envie uma mensagem ou use os canais abaixo.
                    </p>
                    <div class="contact-links">
                        <div v-for="link in contactLinks" :key="link.id">
                            <span class="text-muted">{{ link.label }}</span> —
                            <a :href="link.value" target="_blank" rel="noopener">{{ link.value }}</a>
                        </div>
                    </div>
                </div>
                <ContactForm />
            </section>

            <SiteFooter :name="profile?.name || ''" />
        </template>
    </div>
</template>

<style scoped>
.page-loader { min-height: 100vh; display: grid; place-items: center; }

.hero { padding: 100px var(--page-x) 80px; max-width: 820px; }
.hero h1 { font-size: 56px; line-height: 1.08; letter-spacing: -0.02em; margin: 12px 0 24px; }
.lede { font-size: 17px; line-height: 1.6; color: var(--color-neutral-300); max-width: 580px; margin-bottom: 32px; }
.hero-actions { display: flex; gap: 12px; margin-bottom: 28px; flex-wrap: wrap; }
.hero-links { display: flex; gap: 20px; font-size: 13px; flex-wrap: wrap; }

.about { display: grid; grid-template-columns: 200px 1fr; gap: 56px; }
.about-photo img, .photo-placeholder {
    width: 180px; height: 180px; border-radius: 12px; object-fit: cover;
}
.photo-placeholder {
    display: grid; place-items: center; font-family: ui-monospace, monospace;
    font-size: 11px; color: var(--color-neutral-500);
    background: repeating-linear-gradient(45deg, var(--color-surface), var(--color-surface) 10px, var(--color-neutral-800) 10px, var(--color-neutral-800) 20px);
}
.about-body { max-width: 620px; }
.about-text { font-size: 15px; line-height: 1.7; color: var(--color-neutral-300); margin-bottom: 28px; }
.about-meta { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; max-width: 440px; font-size: 14px; }
.eyebrow { margin-bottom: 4px; }

.skills-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; }
.skill-kicker { margin-bottom: 12px; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; }

.projects-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
.project-card {
    background: var(--color-surface); border-radius: 10px; overflow: hidden;
    display: flex; flex-direction: column; color: inherit;
}
.project-card:hover { color: inherit; box-shadow: var(--shadow-md); }
.project-thumb { height: 160px; }
.project-thumb img { width: 100%; height: 100%; object-fit: cover; }
.thumb-placeholder {
    height: 100%; display: grid; place-items: center; font-family: ui-monospace, monospace;
    font-size: 11px; color: var(--color-neutral-500);
    background: repeating-linear-gradient(45deg, var(--color-surface-2), var(--color-surface-2) 10px, var(--color-neutral-800) 10px, var(--color-neutral-800) 20px);
}
.project-body { padding: 20px; display: flex; flex-direction: column; gap: 10px; flex: 1; }
.project-title { font-family: var(--font-heading); font-weight: 500; font-size: 16px; }
.project-desc { font-size: 13px; color: var(--color-neutral-400); margin: 0; flex: 1; }

.timeline { display: flex; flex-direction: column; gap: 28px; max-width: 780px; }
.timeline-row { display: grid; grid-template-columns: 160px 1fr; gap: 24px; }
.timeline-date { font-size: 13px; color: var(--color-neutral-500); }
.timeline-title { font-family: var(--font-heading); font-weight: 500; font-size: 16px; margin-bottom: 2px; }
.timeline-org { font-size: 13px; color: var(--color-accent-300); margin-bottom: 8px; }
.timeline-activities { font-size: 14px; color: var(--color-neutral-300); line-height: 1.7; white-space: pre-line; margin: 0; }

.services-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
.service-title { font-family: var(--font-heading); font-weight: 500; font-size: 15px; margin-bottom: 8px; }
.service-desc { font-size: 13px; color: var(--color-neutral-400); line-height: 1.6; }

.contact { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; padding-bottom: 88px; }
.contact-lede { font-size: 15px; line-height: 1.7; margin-bottom: 24px; max-width: 460px; }
.contact-links { display: flex; flex-direction: column; gap: 10px; font-size: 14px; }

@media (max-width: 900px) {
    .skills-grid, .services-grid { grid-template-columns: repeat(2, 1fr); }
    .projects-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 820px) {
    .hero h1 { font-size: 40px; }
    .about, .contact { grid-template-columns: 1fr; gap: 32px; }
    .skills-grid, .services-grid, .projects-grid { grid-template-columns: 1fr; }
    .timeline-row { grid-template-columns: 1fr; gap: 6px; }
    .about-meta { grid-template-columns: 1fr 1fr; }
}
</style>
