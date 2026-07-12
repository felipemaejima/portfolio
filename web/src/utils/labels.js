// PT labels for the API's English enum values (presentation is the front's job).

export const availabilityLabels = {
    CLT: 'CLT',
    PJ: 'PJ',
    FREELANCE: 'Freelance',
    CONTRACT: 'Contrato',
}

export const workModeLabels = {
    REMOTE: 'Remoto',
    HYBRID: 'Híbrido',
    ON_SITE: 'Presencial',
}

export const languageLevelLabels = {
    BASIC: 'Básico',
    INTERMEDIATE: 'Intermediário',
    ADVANCED: 'Avançado',
    FLUENT: 'Fluente',
    NATIVE: 'Nativo',
}

export const availabilityOptions = Object.entries(availabilityLabels).map(([value, label]) => ({ value, label }))
export const workModeOptions = Object.entries(workModeLabels).map(([value, label]) => ({ value, label }))
export const languageLevelOptions = Object.entries(languageLevelLabels).map(([value, label]) => ({ value, label }))

export function joinLabels(values, map) {
    return (values || []).map((v) => map[v] || v).join(' · ')
}
