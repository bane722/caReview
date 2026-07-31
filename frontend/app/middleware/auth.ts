export default defineNuxtRouteMiddleware(async () => {
    const { user } = await useSanctumAuth()
    if (!user.value) {
        return navigateTo('/login')
    }
})