export default defineNuxtRouteMiddleware(async () => {
    const { user } = await useSanctumAuth()
    if(user.value?.email !== 'elmoujayaramarouane05@gmail.com') {
        throw createError({
      statusCode: 404,
      statusMessage: 'Page not found'
    })
    }
})