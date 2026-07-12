const MONTHS = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez']

/** "2023-06-01" -> "jun/2023" */
export function monthYear(dateStr) {
    if (!dateStr) return null
    const [year, month] = dateStr.split('-')
    return `${MONTHS[Number(month) - 1]}/${year}`
}

/** A "start — end" range with an "atual" fallback for the open end. */
export function dateRange(start, end, formatter = monthYear) {
    const from = formatter(start)
    const to = end ? formatter(end) : 'atual'
    return `${from} — ${to}`
}

export function yearRange(start, end) {
    return `${start} — ${end || 'atual'}`
}
