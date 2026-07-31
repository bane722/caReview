/**
 * Uses the Docker service name while Nuxt renders on the server, and the host
 * address once the same code runs in the visitor's browser.
 */
export const useApiBase = () => {
  const config = useRuntimeConfig()

  return import.meta.server ? config.apiBase : config.public.apiBase
}
